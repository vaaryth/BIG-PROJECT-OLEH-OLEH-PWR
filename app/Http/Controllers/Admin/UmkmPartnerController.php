<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UmkmPartner;
use Illuminate\Http\Request;

class UmkmPartnerController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $umkmPartners = UmkmPartner::withCount('products')
            ->when($search, function ($query, $search) {
                $query->where('business_name', 'like', "%{$search}%")
                    ->orWhere('owner_name', 'like', "%{$search}%")
                    ->orWhere('origin_district', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view(
            'admin.umkm-partners.index',
            compact('umkmPartners', 'search')
        );
    }

    public function create()
    {
        return view('admin.umkm-partners.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'business_name' => ['required', 'string', 'max:255'],
            'owner_name' => ['required', 'string', 'max:255'],
            'origin_district' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:255'],
        ]);

        UmkmPartner::create($validated);

        return redirect()
            ->route('admin.umkm-partners.index')
            ->with('success', 'UMKM berhasil ditambahkan.');
    }

    public function edit(UmkmPartner $umkmPartner)
    {
        return view(
            'admin.umkm-partners.edit',
            compact('umkmPartner')
        );
    }

    public function update(Request $request, UmkmPartner $umkmPartner)
    {
        $validated = $request->validate([
            'business_name' => ['required', 'string', 'max:255'],
            'owner_name' => ['required', 'string', 'max:255'],
            'origin_district' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:255'],
        ]);

        $umkmPartner->update($validated);

        return redirect()
            ->route('admin.umkm-partners.index')
            ->with('success', 'Data UMKM berhasil diperbarui.');
    }

    public function destroy(UmkmPartner $umkmPartner)
    {
        $umkmPartner->delete();

        return redirect()
            ->route('admin.umkm-partners.index')
            ->with('success', 'Data UMKM berhasil dihapus.');
    }
}
