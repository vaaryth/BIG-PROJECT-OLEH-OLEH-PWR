<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Menampilkan daftar pesanan admin dengan fitur pencarian dan paginasi.
     */
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $items = Order::query()
            ->when($q !== '', function ($query) use ($q) {
                // Cari berdasarkan kode invoice, nama pelanggan, atau kota tujuan.
                $query->where('order_code', 'like', "%{$q}%")
                    ->orWhere('customer_name', 'like', "%{$q}%")
                    ->orWhere('city', 'like', "%{$q}%");
            })
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.orders.index', compact('items', 'q'));
    }

    /**
     * Menampilkan form tambah pesanan baru untuk admin.
     */
    public function create()
    {
        $customers = Customer::orderBy('full_name')->get();
        $products = Product::orderBy('name')->get();

        return view('admin.orders.create', compact('customers', 'products'));
    }

    /**
     * Menyimpan pesanan baru dan menghitung subtotal serta total tagihan.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_id' => 'required|integer|exists:customers,id',
            'product_id' => 'required|integer|exists:products,id',
            'quantity' => 'required|integer|min:1|max:999',
            'shipping_method' => 'required|string|max:100',
            'payment_method' => 'required|string|max:50',
            'account_number' => 'nullable|string|max:100',
            'shipping_cost' => 'required|integer|min:0',
            'status' => 'required|in:pending,diproses,dikirim,selesai',
        ]);

        // Ambil data referensi pelanggan dan produk untuk snapshot pesanan.
        $customer = Customer::findOrFail($data['customer_id']);
        $product = Product::findOrFail($data['product_id']);
        $quantity = (int) $data['quantity'];
        $subtotal = (int) $product->price * $quantity;

        // Generate kode invoice berurutan (contoh: INV-PWR26-001).
        $orderCode = 'INV-PWR26-' . str_pad((string) (Order::count() + 1), 3, '0', STR_PAD_LEFT);

        Order::create([
            'order_code' => $orderCode,
            'order_date' => now()->format('d M Y'),
            'user_email' => null,
            'customer_name' => $customer->full_name,
            'customer_phone' => $customer->whatsapp_number,
            'city' => $customer->city,
            'shipping_address' => $customer->shipping_address,
            'items_summary' => $quantity . 'x ' . $product->name,
            'shipping_method' => $data['shipping_method'],
            'payment_method' => $data['payment_method'],
            // Simpan nomor rekening hanya jika metode pembayaran berupa Transfer Bank.
            'account_number' => $data['payment_method'] === 'Transfer Bank' ? ($data['account_number'] ?? '') : null,
            'subtotal' => $subtotal,
            'shipping_cost' => $data['shipping_cost'],
            'total_amount' => $subtotal + $data['shipping_cost'],
            'status' => $data['status'],
        ]);

        return redirect()->route('admin.orders.index')->with('success', 'Pesanan berhasil dicatat.');
    }

    /**
     * Menampilkan form edit pesanan beserta nilai awal yang dicocokkan dari data tersimpan.
     */
    public function edit(Order $order)
    {
        $customers = Customer::orderBy('full_name')->get();
        $products = Product::orderBy('name')->get();

        // Cocokkan kembali pelanggan dan produk dari snapshot teks pada order.
        $selectedCustomer = $customers->firstWhere('full_name', $order->customer_name);
        $selectedProduct = $products->first(function (Product $product) use ($order) {
            return str_contains((string) $order->items_summary, $product->name);
        });

        // Ekstrak angka kuantitas di awal items_summary (fallback ke 1 jika tidak ditemukan).
        preg_match('/^(\d+)/', (string) $order->items_summary, $quantityMatch);
        $selectedQuantity = isset($quantityMatch[1]) ? max(1, (int) $quantityMatch[1]) : 1;

        return view('admin.orders.edit', compact(
            'order',
            'customers',
            'products',
            'selectedCustomer',
            'selectedProduct',
            'selectedQuantity'
        ));
    }

    /**
     * Memperbarui data pesanan, snapshot alamat pelanggan, dan kalkulasi total.
     */
    public function update(Request $request, Order $order)
    {
        $data = $request->validate([
            'customer_id' => 'required|integer|exists:customers,id',
            'product_id' => 'required|integer|exists:products,id',
            'quantity' => 'required|integer|min:1|max:999',
            'shipping_method' => 'required|string|max:100',
            'payment_method' => 'required|string|max:50',
            'account_number' => 'nullable|string|max:100',
            'shipping_cost' => 'required|integer|min:0',
            'status' => 'required|in:pending,diproses,dikirim,selesai',
        ]);

        // Sinkronkan ulang detail penerima dan harga satuan saat pesanan diubah.
        $customer = Customer::findOrFail($data['customer_id']);
        $product = Product::findOrFail($data['product_id']);
        $quantity = (int) $data['quantity'];
        $subtotal = (int) $product->price * $quantity;

        $order->update([
            'customer_name' => $customer->full_name,
            'customer_phone' => $customer->whatsapp_number,
            'city' => $customer->city,
            'shipping_address' => $customer->shipping_address,
            'items_summary' => $quantity . 'x ' . $product->name,
            'shipping_method' => $data['shipping_method'],
            'payment_method' => $data['payment_method'],
            // Kosongkan nomor rekening jika bukan Transfer Bank.
            'account_number' => $data['payment_method'] === 'Transfer Bank' ? ($data['account_number'] ?? '') : null,
            'subtotal' => $subtotal,
            'shipping_cost' => $data['shipping_cost'],
            'total_amount' => $subtotal + $data['shipping_cost'],
            'status' => $data['status'],
        ]);

        return redirect()->route('admin.orders.index')->with('success', 'Pesanan berhasil diperbarui.');
    }

    /**
     * Menghapus data pesanan dari database.
     */
    public function destroy(Order $order)
    {
        $order->delete();

        return redirect()->route('admin.orders.index')->with('success', 'Pesanan berhasil dihapus.');
    }
}