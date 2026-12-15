<?php

namespace App\Http\Controllers;

use App\Models\UmkmPartner;
use Illuminate\Http\Request;

class UmkmPartnerController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $items = UmkmPartner::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where('business_name', 'like', "%{$q}%")
                    ->orWhere('owner_name', 'like', "%{$q}%")
                    ->orWhere('origin_district', 'like', "%{$q}%");
            })
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.umkm.index', compact('items', 'q'));
    }

    public function create()
    {
        return view('admin.umkm.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'business_name' => 'required|string|max:150',
            'owner_name' => 'required|string|max:120',
            'origin_district' => 'required|string|max:100',
            'category' => 'required|string|max:100',
            'phone' => 'required|string|max:40',
        ]);

        UmkmPartner::create($data);

        return redirect()->route('admin.umkm.index')->with('success', 'Mitra UMKM berhasil ditambahkan.');
    }

    public function edit(UmkmPartner $umkm)
    {
        return view('admin.umkm.edit', compact('umkm'));
    }

    public function update(Request $request, UmkmPartner $umkm)
    {
        $data = $request->validate([
            'business_name' => 'required|string|max:150',
            'owner_name' => 'required|string|max:120',
            'origin_district' => 'required|string|max:100',
            'category' => 'required|string|max:100',
            'phone' => 'required|string|max:40',
        ]);

        $umkm->update($data);

        return redirect()->route('admin.umkm.index')->with('success', 'Data Mitra UMKM berhasil diperbarui.');
    }

    public function destroy(UmkmPartner $umkm)
    {
        $umkm->delete();

        return redirect()->route('admin.umkm.index')->with('success', 'Mitra UMKM berhasil dihapus.');
    }
}