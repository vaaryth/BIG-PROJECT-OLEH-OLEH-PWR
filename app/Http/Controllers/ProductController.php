<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\UmkmPartner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $items = Product::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('name', 'like', "%{$q}%")
                        ->orWhere('umkm_name', 'like', "%{$q}%")
                        ->orWhere('origin', 'like', "%{$q}%");
                });
            })
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.products.index', compact('items', 'q'));
    }

    public function create()
    {
        $umkmPartners = UmkmPartner::orderBy('business_name')->get();
        return view('admin.products.create', compact('umkmPartners'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:150',
            'umkm_partner_id' => 'required|exists:umkm_partners,id',
            'origin' => 'required|string|max:100',
            'price' => 'required|integer|min:1000',
            'stock' => 'required|integer|min:0',
            'weight' => 'required|integer|min:50',
            'shelf_life' => 'required|integer|min:1',
            'description' => 'required|string',
            'image_file' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'name.required' => 'Nama produk wajib diisi.',
            'name.max' => 'Nama produk maksimal 150 karakter.',

            'umkm_partner_id.required' => 'Mitra UMKM wajib dipilih.',
            'umkm_partner_id.exists' => 'Mitra UMKM tidak ditemukan.',

            'origin.required' => 'Asal produk wajib diisi.',
            'origin.max' => 'Asal produk maksimal 100 karakter.',

            'price.required' => 'Harga produk wajib diisi.',
            'price.integer' => 'Harga harus berupa angka.',
            'price.min' => 'Harga minimal Rp1.000.',

            'stock.required' => 'Stok produk wajib diisi.',
            'stock.integer' => 'Stok harus berupa angka.',
            'stock.min' => 'Stok tidak boleh kurang dari 0.',

            'weight.required' => 'Berat produk wajib diisi.',
            'weight.integer' => 'Berat harus berupa angka.',
            'weight.min' => 'Berat minimal 50 gram.',

            'shelf_life.required' => 'Masa simpan wajib diisi.',
            'shelf_life.integer' => 'Masa simpan harus berupa angka.',
            'shelf_life.min' => 'Masa simpan minimal 1 hari.',

            'description.required' => 'Deskripsi produk wajib diisi.',

            'image_file.required' => 'Foto produk wajib diunggah.',
            'image_file.image' => 'File yang diunggah harus berupa gambar.',
            'image_file.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'image_file.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $partner = UmkmPartner::findOrFail($data['umkm_partner_id']);
        $imagePath = '/images/no-image.svg';

        if ($request->hasFile('image_file')) {
            $imagePath = '/storage/' . $request->file('image_file')->store('products', 'public');
        }

        Product::create([
            'umkm_partner_id' => $partner->id,
            'name' => $data['name'],
            'umkm_name' => $partner->business_name,
            'origin' => $data['origin'],
            'price' => $data['price'],
            'stock' => $data['stock'],
            'weight' => $data['weight'],
            'shelf_life' => $data['shelf_life'],
            'description' => $data['description'] ?? '',
            'image' => $imagePath,
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        $umkmPartners = UmkmPartner::orderBy('business_name')->get();
        return view('admin.products.edit', compact('product', 'umkmPartners'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name' => 'required|string|max:150',
            'umkm_partner_id' => 'required|exists:umkm_partners,id',
            'origin' => 'required|string|max:100',
            'price' => 'required|integer|min:1000',
            'stock' => 'required|integer|min:0',
            'weight' => 'required|integer|min:50',
            'shelf_life' => 'required|integer|min:1',
            'description' => 'required|string',
            'image_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'name.required' => 'Nama produk wajib diisi.',
            'name.max' => 'Nama produk maksimal 150 karakter.',

            'umkm_partner_id.required' => 'Mitra UMKM wajib dipilih.',
            'umkm_partner_id.exists' => 'Mitra UMKM tidak ditemukan.',

            'origin.required' => 'Asal produk wajib diisi.',
            'origin.max' => 'Asal produk maksimal 100 karakter.',

            'price.required' => 'Harga produk wajib diisi.',
            'price.integer' => 'Harga harus berupa angka.',
            'price.min' => 'Harga minimal Rp1.000.',

            'stock.required' => 'Stok produk wajib diisi.',
            'stock.integer' => 'Stok harus berupa angka.',
            'stock.min' => 'Stok tidak boleh kurang dari 0.',

            'weight.required' => 'Berat produk wajib diisi.',
            'weight.integer' => 'Berat harus berupa angka.',
            'weight.min' => 'Berat minimal 50 gram.',

            'shelf_life.required' => 'Masa simpan wajib diisi.',
            'shelf_life.integer' => 'Masa simpan harus berupa angka.',
            'shelf_life.min' => 'Masa simpan minimal 1 hari.',

            'description.required' => 'Deskripsi produk wajib diisi.',

            'image_file.image' => 'File yang diunggah harus berupa gambar.',
            'image_file.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'image_file.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $partner = UmkmPartner::findOrFail($data['umkm_partner_id']);
        $imagePath = $product->image;

        if ($request->hasFile('image_file')) {
            if ($imagePath && str_starts_with($imagePath, '/storage/')) {
                Storage::disk('public')->delete(substr($imagePath, strlen('/storage/')));
            }

            $imagePath = '/storage/' . $request->file('image_file')->store('products', 'public');
        }

        $product->update([
            'umkm_partner_id' => $partner->id,
            'name' => $data['name'],
            'umkm_name' => $partner->business_name,
            'origin' => $data['origin'],
            'price' => $data['price'],
            'stock' => $data['stock'],
            'weight' => $data['weight'],
            'shelf_life' => $data['shelf_life'],
            'description' => $data['description'] ?? '',
            'image' => $imagePath,
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        if ($product->image && str_starts_with($product->image, '/storage/')) {
            Storage::disk('public')->delete(substr($product->image, strlen('/storage/')));
        }

        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil dihapus.');
    }
}
