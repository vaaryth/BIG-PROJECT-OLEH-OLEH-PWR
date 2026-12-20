@extends('layouts.admin')
@section('title', 'Tambah Pesanan')
@section('content')
<div class="bg-white rounded-2xl border border-line p-6 max-w-2xl">
    <h1 class="text-2xl font-bold pb-4 border-b border-line">Tambah Pesanan</h1>

    {{-- Form pembuatan pesanan baru oleh admin --}}
    <form method="POST" action="{{ route('admin.orders.store') }}" class="mt-5 space-y-4 text-sm">
        @csrf

        {{-- Pemilihan pelanggan (data atribut dipakai JS untuk autofill kontak & alamat) --}}
        <div>
            <label class="block text-xs font-semibold mb-1">Pelanggan</label>
            <select id="customer-select" name="customer_id" required class="w-full px-3.5 py-2 rounded-xl border border-line">
                <option value="">Pilih pelanggan</option>
                @foreach($customers as $customer)
                    <option value="{{ $customer->id }}" data-phone="{{ $customer->whatsapp_number }}" data-city="{{ $customer->city }}" data-address="{{ $customer->shipping_address }}" {{ (string) old('customer_id') === (string) $customer->id ? 'selected' : '' }}>
                        {{ $customer->full_name }} — {{ $customer->email }}
                    </option>
                @endforeach
            </select>
            @error('customer_id')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
        </div>

        {{-- Preview otomatis data kontak dan kota pelanggan (read-only) --}}
        <div class="grid grid-cols-2 gap-3">
            <div><label class="block text-xs font-semibold mb-1">No. HP</label><input id="customer-phone" type="text" readonly class="w-full px-3.5 py-2 rounded-xl border border-line bg-gray-50"></div>
            <div><label class="block text-xs font-semibold mb-1">Kota</label><input id="customer-city" type="text" readonly class="w-full px-3.5 py-2 rounded-xl border border-line bg-gray-50"></div>
        </div>
        <div><label class="block text-xs font-semibold mb-1">Alamat</label><textarea id="customer-address" rows="2" readonly class="w-full px-3.5 py-2 rounded-xl border border-line bg-gray-50"></textarea></div>

        {{-- Status awal pesanan --}}
        <div class="grid grid-cols-2 gap-3">
            <div><label class="block text-xs font-semibold mb-1">Status</label><select name="status" class="w-full px-3.5 py-2 rounded-xl border border-line"><option value="pending">pending</option><option value="diproses">diproses</option><option value="dikirim">dikirim</option><option value="selesai">selesai</option></select></div>
        </div>

        {{-- Pemilihan produk dan kuantitas --}}
        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-semibold mb-1">Produk</label>
                <select id="product-select" name="product_id" required class="w-full px-3.5 py-2 rounded-xl border border-line">
                    <option value="">Pilih produk</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}" data-price="{{ $product->price }}" {{ (string) old('product_id') === (string) $product->id ? 'selected' : '' }}>
                            {{ $product->name }} — Rp {{ number_format($product->price, 0, ',', '.') }}
                        </option>
                    @endforeach
                </select>
                @error('product_id')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div><label class="block text-xs font-semibold mb-1">Jumlah</label><input id="quantity-input" type="number" name="quantity" value="{{ old('quantity', 1) }}" min="1" max="999" required class="w-full px-3.5 py-2 rounded-xl border border-line"></div>
        </div>

        {{-- Ringkasan item dan subtotal yang dihitung otomatis di sisi klien --}}
        <div class="grid grid-cols-2 gap-3">
            <div><label class="block text-xs font-semibold mb-1">Ringkasan Item</label><input id="items-summary" type="text" readonly value="Belum ada produk dipilih" class="w-full px-3.5 py-2 rounded-xl border border-line bg-gray-50"></div>
            <div><label class="block text-xs font-semibold mb-1">Subtotal</label><input id="subtotal-display" type="text" readonly value="Rp 0" class="w-full px-3.5 py-2 rounded-xl border border-line bg-gray-50"></div>
        </div>

        {{-- Pengiriman dan pembayaran --}}
        <div class="grid grid-cols-2 gap-3">
            <div><label class="block text-xs font-semibold mb-1">Kurir</label><input type="text" name="shipping_method" value="Kurir Lokal Purworejo" required class="w-full px-3.5 py-2 rounded-xl border border-line"></div>
            <div><label class="block text-xs font-semibold mb-1">Metode Bayar</label><select name="payment_method" class="w-full px-3.5 py-2 rounded-xl border border-line"><option value="Transfer Bank">Transfer Bank</option><option value="COD">COD</option></select></div>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div><label class="block text-xs font-semibold mb-1">Ongkir</label><input type="number" name="shipping_cost" value="10000" required class="w-full px-3.5 py-2 rounded-xl border border-line"></div>
        </div>

        {{-- Aksi simpan atau kembali ke daftar pesanan --}}
        <div class="flex gap-2 pt-2">
            <button type="submit" class="px-5 py-2.5 rounded-full bg-burgundy text-white text-xs font-bold">Simpan</button>
            <a href="{{ route('admin.orders.index') }}" class="px-4 py-2.5 rounded-full border border-line text-xs font-semibold">Batal</a>
        </div>
    </form>
</div>

@push('scripts')
<script>
// IIFE agar variabel DOM tidak bocor ke scope global.
(function () {
    const customerSelect = document.getElementById('customer-select');
    const productSelect = document.getElementById('product-select');
    const quantityInput = document.getElementById('quantity-input');
    const formatRupiah = value => 'Rp ' + Number(value || 0).toLocaleString('id-ID');

    // Mengisi ulang field No. HP, Kota, dan Alamat berdasarkan pelanggan terpilih.
    function updateCustomer() {
        const option = customerSelect.options[customerSelect.selectedIndex];
        document.getElementById('customer-phone').value = option?.dataset.phone || '';
        document.getElementById('customer-city').value = option?.dataset.city || '';
        document.getElementById('customer-address').value = option?.dataset.address || '';
    }

    // Menghitung ringkasan item dan subtotal berdasarkan produk serta jumlah.
    function updateProduct() {
        const option = productSelect.options[productSelect.selectedIndex];
        const quantity = Math.max(1, Number(quantityInput.value || 1));
        const price = Number(option?.dataset.price || 0);
        const name = option && option.value ? option.textContent.split(' — Rp ')[0].trim() : '';
        document.getElementById('items-summary').value = name ? quantity + 'x ' + name : 'Belum ada produk dipilih';
        document.getElementById('subtotal-display').value = formatRupiah(price * quantity);
    }

    // Pasang listener perubahan input dan sinkronkan nilai awal saat halaman dimuat.
    customerSelect.addEventListener('change', updateCustomer);
    productSelect.addEventListener('change', updateProduct);
    quantityInput.addEventListener('input', updateProduct);
    updateCustomer();
    updateProduct();
})();
</script>
@endpush
@endsection