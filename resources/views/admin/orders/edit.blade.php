@extends('layouts.admin')
@section('title', 'Edit Pesanan')
@section('content')
<div class="bg-white rounded-2xl border border-line p-6 max-w-2xl">
    <h1 class="text-2xl font-bold pb-4 border-b border-line">Edit Pesanan {{ $order->order_code }}</h1>

    {{-- Form pembaruan pesanan existing oleh admin --}}
    <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="mt-5 space-y-4 text-sm">
        @csrf @method('PUT')

        {{-- Pemilihan pelanggan (prioritas old(), lalu pelanggan yang cocok dengan snapshot order) --}}
        <div>
            <label class="block text-xs font-semibold mb-1">Pelanggan</label>
            <select id="customer-select" name="customer_id" required class="w-full px-3.5 py-2 rounded-xl border border-line">
                <option value="">Pilih pelanggan</option>
                @foreach($customers as $customer)
                    <option value="{{ $customer->id }}" data-phone="{{ $customer->whatsapp_number }}" data-city="{{ $customer->city }}" data-address="{{ $customer->shipping_address }}" {{ (string) old('customer_id', $selectedCustomer->id ?? '') === (string) $customer->id ? 'selected' : '' }}>
                        {{ $customer->full_name }} — {{ $customer->email }}
                    </option>
                @endforeach
            </select>
            @error('customer_id')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
        </div>

        {{-- Snapshot kontak, kota, dan status pesanan --}}
        <div class="grid grid-cols-2 gap-3">
            <div><label class="block text-xs font-semibold mb-1">No. HP</label><input id="customer-phone" type="text" readonly value="{{ $order->customer_phone }}" class="w-full px-3.5 py-2 rounded-xl border border-line bg-gray-50"></div>
            <div><label class="block text-xs font-semibold mb-1">Kota</label><input id="customer-city" type="text" readonly value="{{ $order->city }}" class="w-full px-3.5 py-2 rounded-xl border border-line bg-gray-50"></div>
            <div><label class="block text-xs font-semibold mb-1">Status</label><select name="status" class="w-full px-3.5 py-2 rounded-xl border border-line"><option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>pending</option><option value="diproses" {{ $order->status === 'diproses' ? 'selected' : '' }}>diproses</option><option value="dikirim" {{ $order->status === 'dikirim' ? 'selected' : '' }}>dikirim</option><option value="selesai" {{ $order->status === 'selesai' ? 'selected' : '' }}>selesai</option></select></div>
        </div>
        <div><label class="block text-xs font-semibold mb-1">Alamat</label><textarea id="customer-address" rows="2" readonly class="w-full px-3.5 py-2 rounded-xl border border-line bg-gray-50">{{ $order->shipping_address }}</textarea></div>

        {{-- Pemilihan produk dan kuantitas awal --}}
        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-semibold mb-1">Produk</label>
                <select id="product-select" name="product_id" required class="w-full px-3.5 py-2 rounded-xl border border-line">
                    <option value="">Pilih produk</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}" data-price="{{ $product->price }}" {{ (string) old('product_id', $selectedProduct->id ?? '') === (string) $product->id ? 'selected' : '' }}>
                            {{ $product->name }} — Rp {{ number_format($product->price, 0, ',', '.') }}
                        </option>
                    @endforeach
                </select>
                @error('product_id')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div><label class="block text-xs font-semibold mb-1">Jumlah</label><input id="quantity-input" type="number" name="quantity" value="{{ old('quantity', $selectedQuantity) }}" min="1" max="999" required class="w-full px-3.5 py-2 rounded-xl border border-line"></div>
        </div>

        {{-- Ringkasan item dan subtotal (fallback ke nilai tersimpan jika belum ada pilihan baru) --}}
        <div class="grid grid-cols-2 gap-3">
            <div><label class="block text-xs font-semibold mb-1">Ringkasan Item</label><input id="items-summary" type="text" readonly value="{{ $order->items_summary }}" class="w-full px-3.5 py-2 rounded-xl border border-line bg-gray-50"></div>
            <div><label class="block text-xs font-semibold mb-1">Subtotal</label><input id="subtotal-display" type="text" readonly value="Rp {{ number_format($order->subtotal, 0, ',', '.') }}" class="w-full px-3.5 py-2 rounded-xl border border-line bg-gray-50"></div>
        </div>

        {{-- Pengiriman, metode pembayaran, dan ongkir --}}
        <div class="grid grid-cols-2 gap-3">
            <div><label class="block text-xs font-semibold mb-1">Kurir</label><input type="text" name="shipping_method" value="{{ $order->shipping_method }}" required class="w-full px-3.5 py-2 rounded-xl border border-line"></div>
            <div><label class="block text-xs font-semibold mb-1">Metode Bayar</label><select name="payment_method" class="w-full px-3.5 py-2 rounded-xl border border-line"><option value="Transfer Bank" {{ $order->payment_method === 'Transfer Bank' ? 'selected' : '' }}>Transfer Bank</option><option value="COD" {{ $order->payment_method === 'COD' ? 'selected' : '' }}>COD</option></select></div>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div><label class="block text-xs font-semibold mb-1">Ongkir</label><input type="number" name="shipping_cost" value="{{ $order->shipping_cost }}" required class="w-full px-3.5 py-2 rounded-xl border border-line"></div>
        </div>

        {{-- Aksi perbarui atau kembali ke daftar pesanan --}}
        <div class="flex gap-2 pt-2">
            <button type="submit" class="px-5 py-2.5 rounded-full bg-burgundy text-white text-xs font-bold">Perbarui</button>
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

    // Timpa preview kontak & alamat hanya jika admin memilih pelanggan yang valid.
    function updateCustomer() {
        const option = customerSelect.options[customerSelect.selectedIndex];
        if (option?.value) {
            document.getElementById('customer-phone').value = option.dataset.phone || '';
            document.getElementById('customer-city').value = option.dataset.city || '';
            document.getElementById('customer-address').value = option.dataset.address || '';
        }
    }

    // Hitung ulang ringkasan item dan subtotal; pertahankan snapshot order jika produk kosong.
    function updateProduct() {
        const option = productSelect.options[productSelect.selectedIndex];
        const quantity = Math.max(1, Number(quantityInput.value || 1));
        const price = Number(option?.dataset.price || 0);
        const name = option && option.value ? option.textContent.split(' — Rp ')[0].trim() : '';
        document.getElementById('items-summary').value = name ? quantity + 'x ' + name : '{{ $order->items_summary }}';
        document.getElementById('subtotal-display').value = name ? formatRupiah(price * quantity) : 'Rp {{ number_format($order->subtotal, 0, ',', '.') }}';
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