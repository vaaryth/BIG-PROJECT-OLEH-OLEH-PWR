<?php

namespace App\Http\Controllers;

use App\Models\UmkmPartner;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Auth;

class ShopController extends Controller
{
    private function ensureCustomerAccess()
    {
        if (Auth::check()) {
            return redirect()
                ->route('admin.products.index')
                ->with('error', 'Akun Admin tidak bisa mengakses Katalog Pembeli.');
        }

        if (!session()->has('customer_id')) {
            return redirect()
                ->route('customer.login')
                ->with('error', 'Silakan login sebagai pelanggan terlebih dahulu untuk mengakses katalog.');
        }

        $customer = Customer::find(session('customer_id'));

        if (!$customer) {
            session()->forget(['customer_id', 'customer_name', 'cart']);

            return redirect()
                ->route('customer.login')
                ->with('error', 'Sesi pelanggan tidak valid. Silakan login kembali.');
        }

        return null;
    }

    public function index(Request $request)
    {
        if ($redirect = $this->ensureCustomerAccess()) {
            return $redirect;
        }

        $search = $request->input('search');
        $umkmPartnerId = $request->input('umkm_partner_id');

        $umkmPartners = UmkmPartner::orderBy('business_name')->get();

        $products = Product::with('umkmPartner')
            ->when($umkmPartnerId, function ($query, $umkmPartnerId) {
                $query->where('umkm_partner_id', $umkmPartnerId);
            })
            ->when($search, function ($query, $search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('origin_area', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhereHas('umkmPartner', function ($umkm) use ($search) {
                            $umkm->where('business_name', 'like', "%{$search}%");
                        });
                });
            })
            ->latest()
            ->paginate(8)
            ->withQueryString();

        return view('shop.index', compact(
            'products',
            'umkmPartners',
            'search',
            'umkmPartnerId'
        ));
    }

    public function show(Product $product)
    {
        if ($redirect = $this->ensureCustomerAccess()) {
            return $redirect;
        }

        $product->load('umkmPartner');

        $activeCustomer = session('customer_id')
            ? Customer::find(session('customer_id'))
            : null;

        return view('shop.show', compact('product', 'activeCustomer'));
    }

    // Checkout langsung 1 produk dari halaman detail produk
    public function checkout(Request $request, Product $product)
    {
        if ($redirect = $this->ensureCustomerAccess()) {
            return $redirect;
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'city' => ['required', 'string', 'max:100'],
            'address' => ['required', 'string'],
            'quantity' => ['required', 'integer', 'min:1', 'max:' . max(1, $product->stock)],
            'notes' => ['nullable', 'string'],
        ]);

        if ($product->stock < $validated['quantity']) {
            return back()->withErrors([
                'quantity' => 'Stok produk tidak mencukupi.'
            ])->withInput();
        }

        try {
            $order = DB::transaction(function () use ($validated, $product) {
                $lockedProduct = Product::lockForUpdate()->findOrFail($product->id);

                if ($lockedProduct->stock < $validated['quantity']) {
                    throw new \RuntimeException('Stok produk tidak mencukupi.');
                }

                $customer = $this->upsertCustomerFromCheckout($validated);
                $totalPrice = $lockedProduct->price * $validated['quantity'];
                $orderCode = 'PWR-' . now()->format('YmdHis') . '-' . rand(10, 99);

                $createdOrder = Order::create([
                    'order_code' => $orderCode,
                    'customer_id' => $customer->id,
                    'product_id' => $lockedProduct->id,
                    'quantity' => $validated['quantity'],
                    'total_price' => $totalPrice,
                    'status' => 'pending',
                    'notes' => $validated['notes'] ?? null,
                ]);

                $lockedProduct->decrement('stock', $validated['quantity']);

                return $createdOrder;
            });
        } catch (\RuntimeException $e) {
            return back()->withErrors([
                'quantity' => $e->getMessage()
            ])->withInput();
        }

        return redirect()
            ->route('shop.orders')
            ->with('success', 'Pesanan berhasil dibuat! Kode Pesanan: ' . $order->order_code);
    }

    // --- FITUR KERANJANG (SESSION CART) ---

    public function cart()
    {
        if ($redirect = $this->ensureCustomerAccess()) {
            return $redirect;
        }

        [$items, $subtotal] = $this->getCartDetails();

        return view('shop.cart', compact('items', 'subtotal'));
    }

    public function addToCart(Request $request, Product $product)
    {
        if ($redirect = $this->ensureCustomerAccess()) {
            return $redirect;
        }

        $qty = max(1, (int) $request->input('quantity', 1));

        if ($product->stock < 1) {
            return back()->with('error', 'Stok ' . $product->name . ' sedang habis.');
        }

        $cart = session()->get('cart', []);
        $currentQty = (int) ($cart[$product->id]['quantity'] ?? 0);
        $newQty = min($product->stock, $currentQty + $qty);

        $cart[$product->id] = [
            'product_id' => $product->id,
            'quantity' => $newQty,
        ];

        session()->put('cart', $cart);

        return back()->with('success', $product->name . ' berhasil ditambahkan ke keranjang.');
    }

    public function updateCart(Request $request, Product $product)
    {
        if ($redirect = $this->ensureCustomerAccess()) {
            return $redirect;
        }

        $qty = (int) $request->input('quantity', 1);
        $cart = session()->get('cart', []);

        if ($qty <= 0) {
            unset($cart[$product->id]);
        } else {
            $cart[$product->id] = [
                'product_id' => $product->id,
                'quantity' => min(max(1, $product->stock), $qty),
            ];
        }

        session()->put('cart', $cart);

        return back()->with('success', 'Jumlah item di keranjang diperbarui.');
    }

    public function removeFromCart(Product $product)
    {
        if ($redirect = $this->ensureCustomerAccess()) {
            return $redirect;
        }

        $cart = session()->get('cart', []);
        unset($cart[$product->id]);

        session()->put('cart', $cart);

        return back()->with('success', $product->name . ' dihapus dari keranjang.');
    }

    // --- FITUR CHECKOUT DARI KERANJANG ---

    public function checkoutPage()
    {
        if ($redirect = $this->ensureCustomerAccess()) {
            return $redirect;
        }

        [$items, $subtotal] = $this->getCartDetails();

        if (empty($items)) {
            return redirect()
                ->route('shop.index')
                ->with('error', 'Keranjang masih kosong. Pilih produk terlebih dahulu.');
        }

        $activeCustomer = session('customer_id')
            ? Customer::find(session('customer_id'))
            : null;

        return view('shop.checkout', compact('items', 'subtotal', 'activeCustomer'));
    }

    public function processCartCheckout(Request $request)
    {
        if ($redirect = $this->ensureCustomerAccess()) {
            return $redirect;
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'city' => ['required', 'string', 'max:100'],
            'address' => ['required', 'string'],
            'notes' => ['nullable', 'string'],
        ]);

        [$items, ] = $this->getCartDetails();

        if (empty($items)) {
            return redirect()
                ->route('shop.index')
                ->with('error', 'Keranjang kosong.');
        }

        try {
            $createdOrders = DB::transaction(function () use ($validated, $items) {
                $customer = $this->upsertCustomerFromCheckout($validated);
                $orders = [];
                $baseCode = 'PWR-' . now()->format('YmdHis') . '-' . rand(10, 99);

                foreach ($items as $index => $row) {
                    $lockedProduct = Product::lockForUpdate()->findOrFail($row['product']->id);
                    $qty = $row['quantity'];

                    if ($lockedProduct->stock < $qty) {
                        throw new \RuntimeException("Stok {$lockedProduct->name} tidak mencukupi.");
                    }

                    $orders[] = Order::create([
                        'order_code' => $baseCode . ($index > 0 ? '-' . ($index + 1) : ''),
                        'customer_id' => $customer->id,
                        'product_id' => $lockedProduct->id,
                        'quantity' => $qty,
                        'total_price' => $lockedProduct->price * $qty,
                        'status' => 'pending',
                        'notes' => $validated['notes'] ?? null,
                    ]);

                    $lockedProduct->decrement('stock', $qty);
                }

                return $orders;
            });
        } catch (\RuntimeException $e) {
            return redirect()
                ->route('shop.cart')
                ->with('error', $e->getMessage());
        }

        session()->forget('cart');

        return redirect()
            ->route('shop.orders')
            ->with('success', 'Checkout berhasil! ' . count($createdOrders) . ' pesanan telah masuk ke riwayat pesanan.');
    }

    // --- FITUR RIWAYAT PESANAN PELANGGAN ---

    public function orderHistory()
    {
        if ($redirect = $this->ensureCustomerAccess()) {
            return $redirect;
        }

        $customerId = session('customer_id');

        $orders = Order::with('product')
            ->where('customer_id', $customerId)
            ->latest('id')
            ->paginate(10);

        return view('shop.orders', compact('orders'));
    }

    // --- HELPER ---

    private function getCartDetails(): array
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return [[], 0];
        }

        $products = Product::with('umkmPartner')
            ->whereIn('id', array_keys($cart))
            ->get()
            ->keyBy('id');

        $items = [];
        $subtotal = 0;

        foreach ($cart as $productId => $entry) {
            $product = $products->get($productId);

            if (!$product) {
                continue;
            }

            $qty = min($product->stock, (int) ($entry['quantity'] ?? 1));

            if ($qty < 1) {
                continue;
            }

            $lineTotal = $product->price * $qty;
            $subtotal += $lineTotal;

            $items[] = [
                'product' => $product,
                'quantity' => $qty,
                'line_total' => $lineTotal,
            ];
        }

        return [$items, $subtotal];
    }

    private function upsertCustomerFromCheckout(array $validated): Customer
    {
        $rawData = [
            'name' => $validated['name'],
            'full_name' => $validated['name'],
            'phone' => $validated['phone'],
            'whatsapp_number' => $validated['phone'],
            'city' => $validated['city'],
            'address' => $validated['address'],
            'shipping_address' => $validated['address'],
        ];

        $columns = Schema::getColumnListing('customers');
        $payload = array_intersect_key($rawData, array_flip($columns));

        $customer = Customer::updateOrCreate(
            ['email' => $validated['email']],
            $payload
        );

        session([
            'customer_id' => $customer->id,
            'customer_name' => $customer->full_name ?? $customer->name ?? $validated['name'],
        ]);

        return $customer;
    }
}