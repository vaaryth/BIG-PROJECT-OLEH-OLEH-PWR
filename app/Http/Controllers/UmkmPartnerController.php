<?php

namespace App\Http\Controllers;

use App\Models\UmkmPartner;
use Illuminate\Http\Request;

class UmkmPartnerController extends Controller
{
    // Menampilkan data umkm
    public function index(Request $request)
    {
        // Mengambil kata kunci yang diketik pengguna pada kolom pencarian
        $q = trim((string) $request->query('q', ''));
        $items = UmkmPartner::query()
            ->when($q !== '', function ($query) use ($q) {
                // Cari berdasarkan nama bisnis, nama pemilik, asal kecamatan
                $query->where('business_name', 'like', "%{$q}%")
                    ->orWhere('owner_name', 'like', "%{$q}%")
                    ->orWhere('origin_district', 'like', "%{$q}%");
            })
            // Mengurutkan data umkm
            ->latest('id') // Mengurutkan data UMKM berdasarkan kolom id dari terbesar ke terkecil.
            ->paginate(10) // Membatasi jumlah data UMKM yang ditampilkan menjadi maksimal 10 data dalam satu halaman.
            ->withQueryString(); // Mempertahankan parameter URL ketika pengguna berpindah halaman.

        return view('admin.umkm.index', compact('items', 'q'));
    }

    // Menampilkan halaman tambah umkm untuk admin
    public function create()
    {
        return view('admin.umkm.create');
    }

    // Menerima data yang dikirim dari formulir tambah UMKM
    public function store(Request $request)
    {
        // memastikan data yang dimasukkan pengguna sesuai ketentuan
        $data = $request->validate([
            'business_name' => 'required|string|max:150',
            'owner_name' => 'required|string|max:120',
            'origin_district' => 'required|string|max:100',
            'phone' => 'required|string|max:40',
        ]);

        UmkmPartner::create($data);

        return redirect()->route('admin.umkm.index')->with('success', 'Mitra UMKM berhasil ditambahkan.');
    }

    // Menampilkan halaman formulir edit berdasarkan umkm yang dipilih untuk admin
    public function edit(UmkmPartner $umkm)
    {
        return view('admin.umkm.edit', compact('umkm'));
    }

    // memproses perubahan data melalui formulir edit dan menentukan data umkm yang diperbarui
    public function update(Request $request, UmkmPartner $umkm)
    {
        // memastikan data yang dimasukkan pengguna sesuai ketentuan
        $data = $request->validate([
            'business_name' => 'required|string|max:150',
            'owner_name' => 'required|string|max:120',
            'origin_district' => 'required|string|max:100',
            'phone' => 'required|string|max:40',
        ]);

        $umkm->update($data);

        // Setelah diperbarui, akan diarahkan kembali ke halaman daftar UMKM dan menerima pesan success
        return redirect()->route('admin.umkm.index')->with('success', 'Data Mitra UMKM berhasil diperbarui.');
    }

    public function destroy(UmkmPartner $umkm)
    {
        $umkm->delete();

        return redirect()->route('admin.umkm.index')->with('success', 'Mitra UMKM berhasil dihapus.');
    }
}