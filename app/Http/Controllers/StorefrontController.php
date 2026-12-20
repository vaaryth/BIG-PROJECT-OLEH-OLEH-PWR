<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class StorefrontController extends Controller
{
    /**
     * Menampilkan katalog produk etalase dengan pencarian opsional (diblokir untuk admin).
     */
    public function index(Request $request): View|RedirectResponse
    {
        // Admin hanya mengelola data, bukan menggunakan halaman belanja.
        if ($request->user()?->role === 'admin') {
            return redirect()->route('admin.products.index');
        }

        $search = trim((string) $request->query('q', ''));

        $products = Product::with('umkmPartner')
            ->when($search !== '', function ($q) use ($search) {
                // Cari berdasarkan nama produk, asal daerah, mitra UMKM, atau deskripsi.
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('origin', 'like', "%{$search}%")
                        ->orWhere('umkm_name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->latest('id')
            ->get();

        return view('storefront.index', compact('products', 'search'));
    }

    /**
     * Menampilkan halaman keranjang belanja berbasis produk yang tersedia.
     */
    public function cartPage(): View
    {
        $products = Product::orderBy('id')->get();

        return view('storefront.cart', compact('products'));
    }

    /**
     * Menampilkan halaman checkout (mendukung pembelian langsung satu produk via query string).
     */
    public function checkoutPage(Request $request): View|RedirectResponse
    {
        $directProduct = null;

        if ($request->filled('direct_product_id')) {
            $directProduct = Product::find($request->query('direct_product_id'));

            if (! $directProduct) {
                return redirect()->route('storefront')->with('error', 'Produk yang dipilih tidak ditemukan.');
            }
        }

        $products = Product::orderBy('id')->get();
        $user = $request->user();

        // Prefill data penerima dari profil pelanggan yang berasosiasi dengan email akun.
        $customerProfile = Customer::where('email', $user->email)->first();

        return view('storefront.checkout', compact('directProduct', 'products', 'customerProfile'));
    }

    /**
     * Memvalidasi dan memproses checkout multi-item secara atomik (lock stok, ongkir, profil, dan order).
     */
    public function processCheckout(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:120'],
            'whatsapp_number' => ['required', 'string', 'max:40'],
            'city' => ['required', 'string', 'max:100'],
            'shipping_address' => ['required', 'string'],
            'shipping_method' => ['required', 'in:Kurir Lokal Purworejo,Travel Purworejo - Jogja,JNE Reguler,JNE YES Kilat'],
            'payment_method' => ['required', 'in:Transfer Bank,COD'],
            'direct_order' => ['nullable', 'boolean'],
            'account_number' => ['nullable', 'required_if:payment_method,Transfer Bank', 'string', 'max:100'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.id' => ['required', 'integer', 'distinct', 'exists:products,id'],
            'items.*.qty' => ['required', 'integer', 'min:1', 'max:999'],
        ]);

        $order = DB::transaction(function () use ($validated, $request) {
            $subtotal = 0;
            $totalWeight = 0;
            $summaryParts = [];

            // Kunci baris produk untuk mencegah race condition saat validasi dan pengurangan stok.
            foreach ($validated['items'] as $row) {
                $product = Product::query()->lockForUpdate()->findOrFail($row['id']);
                $qty = (int) $row['qty'];

                if ($product->stock < $qty) {
                    throw ValidationException::withMessages([
                        'items' => "Stok {$product->name} tidak mencukupi. Stok tersedia: {$product->stock}.",
                    ]);
                }

                $product->decrement('stock', $qty);
                $subtotal += ((int) $product->price * $qty);
                $totalWeight += ((int) $product->weight * $qty);
                $summaryParts[] = "{$qty}× {$product->name}";
            }

            // Hitung ongkir berdasarkan tarif dasar metode kirim dan kelipatan berat per 1 kg.
            $rates = [
                'Kurir Lokal Purworejo' => 10000,
                'Travel Purworejo - Jogja' => 15000,
                'JNE Reguler' => 18000,
                'JNE YES Kilat' => 28000,
            ];
            $baseRate = $rates[$validated['shipping_method']];
            $extraKg = max(0, (int) floor(max(0, $totalWeight - 1) / 1000));
            $shippingCost = $baseRate + ($extraKg * 8000);
            $totalAmount = $subtotal + $shippingCost;

            // Sinkronkan data penerima ke tabel customers berdasarkan email akun login.
            Customer::updateOrCreate(
                ['email' => $request->user()->email],
                [
                    'full_name' => $validated['full_name'],
                    'whatsapp_number' => $validated['whatsapp_number'],
                    'city' => $validated['city'],
                    'shipping_address' => $validated['shipping_address'],
                ]
            );

            // Nomor invoice dibuat unik dan tidak bergantung pada jumlah pesanan yang masih tersimpan.
            $orderCode = 'INV-PWR26-' . now()->format('ymdHis') . '-' . random_int(100, 999);

            return Order::create([
                'order_code' => $orderCode,
                'order_date' => now()->format('d M Y'),
                'user_email' => $request->user()->email,
                'customer_name' => $validated['full_name'],
                'customer_phone' => $validated['whatsapp_number'],
                'city' => $validated['city'],
                'shipping_address' => $validated['shipping_address'],
                'items_summary' => implode(', ', $summaryParts),
                'shipping_method' => $validated['shipping_method'],
                'payment_method' => $validated['payment_method'],
                // Simpan nomor rekening hanya jika metode pembayaran berupa Transfer Bank.
                'account_number' => $validated['payment_method'] === 'Transfer Bank'
                    ? ($validated['account_number'] ?? '')
                    : null,
                'subtotal' => $subtotal,
                'shipping_cost' => $shippingCost,
                'total_amount' => $totalAmount,
                'status' => 'pending',
            ]);
        });

        // Kirim ID item untuk dibersihkan di sisi klien bila checkout berasal dari keranjang (bukan direct order).
        $clearCartIds = ($validated['direct_order'] ?? false)
            ? []
            : collect($validated['items'])->pluck('id')->map(fn ($id) => (int) $id)->all();

        return redirect()->route('my_orders')
            ->with('success', 'Pesanan ' . $order->order_code . ' berhasil dibuat.')
            ->with('clear_cart_ids', $clearCartIds)
            ->with('clear_direct_checkout', (bool) ($validated['direct_order'] ?? false));
    }

    /**
     * Menampilkan daftar riwayat pesanan milik pengguna yang sedang login.
     */
    public function myOrders(Request $request): View
    {
        $orders = Order::where('user_email', $request->user()->email)
            ->latest('id')
            ->get();

        return view('storefront.my_orders', compact('orders'));
    }
}