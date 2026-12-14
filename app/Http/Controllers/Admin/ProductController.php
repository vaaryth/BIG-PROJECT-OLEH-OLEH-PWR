<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UmkmPartner;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $products = Product::with('umkmPartner')
            ->when($search, function ($query, $search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('origin_area', 'like', "%{$search}%")
                        ->orWhereHas('umkmPartner', function ($umkm) use ($search) {
                            $umkm->where('business_name', 'like', "%{$search}%");
                        });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.products.index', compact('products', 'search'));
    }

    public function create()
    {
        $umkmPartners = UmkmPartner::orderBy('business_name')->get();

        return view('admin.products.create', compact('umkmPartners'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'umkm_partner_id' => ['required', 'exists:umkm_partners,id'],
            'name' => ['required', 'string', 'max:255'],
            'origin_area' => ['required', 'string', 'max:255'],
            'weight_gram' => ['required', 'integer', 'min:1'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
        ]);

        Product::create($validated);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk oleh-oleh berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        $umkmPartners = UmkmPartner::orderBy('business_name')->get();

        return view('admin.products.edit', compact('product', 'umkmPartners'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'umkm_partner_id' => ['required', 'exists:umkm_partners,id'],
            'name' => ['required', 'string', 'max:255'],
            'origin_area' => ['required', 'string', 'max:255'],
            'weight_gram' => ['required', 'integer', 'min:1'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
        ]);

        $product->update($validated);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk oleh-oleh berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk oleh-oleh berhasil dihapus.');
    }
}