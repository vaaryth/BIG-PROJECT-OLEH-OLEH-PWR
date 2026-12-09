<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $categoryId = $request->input('category_id');

        $categories = Category::orderBy('name')->get();

        $products = Product::with('category')
            ->when($categoryId, fn ($q) => $q->where('category_id', $categoryId))
            ->when($search, function ($q, $search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('origin_area', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(8)
            ->withQueryString();

        return view('shop.index', compact('products', 'categories', 'search', 'categoryId'));
    }

    public function show(Product $product)
    {
        $product->load('category');
        return view('shop.show', compact('product'));
    }

    public function checkout(Request $request, Product $product)
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'whatsapp_number' => ['required', 'string', 'max:30'],
            'city' => ['required', 'string', 'max:100'],
            'shipping_address' => ['required', 'string'],
            'quantity' => ['required', 'integer', 'min:1', 'max:' . max(1, $product->stock)],
            'notes' => ['nullable', 'string'],
        ]);

        if ($product->stock < $validated['quantity']) {
            return back()->withErrors(['quantity' => 'Stok produk tidak mencukupi.'])->withInput();
        }

        $order = DB::transaction(function () use ($validated, $product) {
            $customer = Customer::updateOrCreate(
                ['email' => $validated['email']],
                [
                    'name' => $validated['name'],
                    'phone' => $validated['phone'],
                    'city' => $validated['city'],
                    'address' => $validated['address'],
                ]
            );

            $totalPrice = $product->price * $validated['quantity'];
            $orderCode = 'PWR-' . now()->format('YmdHis') . '-' . rand(10, 99);

            $createdOrder = Order::create([
                'order_code' => $orderCode,
                'customer_id' => $customer->id,
                'product_id' => $product->id,
                'quantity' => $validated['quantity'],
                'total_price' => $totalPrice,
                'status' => 'pending',
                'notes' => $validated['notes'] ?? null,
            ]);

            $product->decrement('stock', $validated['quantity']);

            return $createdOrder;
        });

        return redirect()
            ->route('shop.show', $product)
            ->with('success', 'Pesanan berhasil dibuat! Kode Pesanan: ' . $order->order_code);
    }
}