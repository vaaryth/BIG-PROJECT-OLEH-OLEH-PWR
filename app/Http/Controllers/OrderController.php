<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $items = Order::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where('order_code', 'like', "%{$q}%")
                    ->orWhere('customer_name', 'like', "%{$q}%")
                    ->orWhere('city', 'like', "%{$q}%");
            })
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.orders.index', compact('items', 'q'));
    }

    public function create()
    {
        return view('admin.orders.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_name' => 'required|string|max:120',
            'customer_phone' => 'required|string|max:40',
            'city' => 'required|string|max:100',
            'shipping_address' => 'required|string',
            'items_summary' => 'required|string',
            'shipping_method' => 'required|string|max:100',
            'payment_method' => 'required|string|max:50',
            'account_number' => 'nullable|string|max:100',
            'subtotal' => 'required|integer|min:0',
            'shipping_cost' => 'required|integer|min:0',
            'status' => 'required|in:pending,diproses,dikirim,selesai',
        ]);

        $orderCode = 'INV-PWR26-' . str_pad((string) (Order::count() + 1), 3, '0', STR_PAD_LEFT);

        Order::create([
            'order_code' => $orderCode,
            'order_date' => now()->format('d M Y'),
            'user_email' => null,
            'customer_name' => $data['customer_name'],
            'customer_phone' => $data['customer_phone'],
            'city' => $data['city'],
            'shipping_address' => $data['shipping_address'],
            'items_summary' => $data['items_summary'],
            'shipping_method' => $data['shipping_method'],
            'payment_method' => $data['payment_method'],
            'account_number' => $data['payment_method'] === 'Transfer Bank' ? ($data['account_number'] ?? '') : null,
            'subtotal' => $data['subtotal'],
            'shipping_cost' => $data['shipping_cost'],
            'total_amount' => $data['subtotal'] + $data['shipping_cost'],
            'status' => $data['status'],
        ]);

        return redirect()->route('admin.orders.index')->with('success', 'Pesanan berhasil dicatat.');
    }

    public function edit(Order $order)
    {
        return view('admin.orders.edit', compact('order'));
    }

    public function update(Request $request, Order $order)
    {
        $data = $request->validate([
            'customer_name' => 'required|string|max:120',
            'customer_phone' => 'required|string|max:40',
            'city' => 'required|string|max:100',
            'shipping_address' => 'required|string',
            'items_summary' => 'required|string',
            'shipping_method' => 'required|string|max:100',
            'payment_method' => 'required|string|max:50',
            'account_number' => 'nullable|string|max:100',
            'subtotal' => 'required|integer|min:0',
            'shipping_cost' => 'required|integer|min:0',
            'status' => 'required|in:pending,diproses,dikirim,selesai',
        ]);

        $order->update([
            'customer_name' => $data['customer_name'],
            'customer_phone' => $data['customer_phone'],
            'city' => $data['city'],
            'shipping_address' => $data['shipping_address'],
            'items_summary' => $data['items_summary'],
            'shipping_method' => $data['shipping_method'],
            'payment_method' => $data['payment_method'],
            'account_number' => $data['payment_method'] === 'Transfer Bank' ? ($data['account_number'] ?? '') : null,
            'subtotal' => $data['subtotal'],
            'shipping_cost' => $data['shipping_cost'],
            'total_amount' => $data['subtotal'] + $data['shipping_cost'],
            'status' => $data['status'],
        ]);

        return redirect()->route('admin.orders.index')->with('success', 'Pesanan berhasil diperbarui.');
    }

    public function destroy(Order $order)
    {
        $order->delete();

        return redirect()->route('admin.orders.index')->with('success', 'Pesanan berhasil dihapus.');
    }
}