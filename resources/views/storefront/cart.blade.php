@extends('layouts.app_store', ['showHeader' => true])

@section('title', 'Keranjang Belanja — PurwoRasa')

@section('content')
{{-- Pemetaan ringan data katalog (gambar & stok) dari server untuk sinkronisasi keranjang di localStorage --}}
@php
    $catalogData = $products->mapWithKeys(function ($product) {
        return [$product->id => ['image' => $product->image, 'stock' => $product->stock]];
    });
@endphp

<div id="cart-page" class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10">
    {{-- Header halaman dan tombol kembali ke katalog --}}
    <div class="flex flex-wrap items-center justify-between gap-4 pb-6 border-b border-line">
        <div class="flex items-center gap-4">
            <a href="{{ route('storefront') }}" class="px-5 py-3 rounded-xl border border-line bg-white hover:border-burgundy hover:bg-burgundy-soft/40 text-ink text-xs sm:text-sm font-bold flex items-center gap-2">
                <span>&larr; Kembali Belanja</span>
            </a>
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-burgundy">Daftar Simpanan Belanja</p>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-ink">Keranjang Belanja</h1>
            </div>
        </div>
    </div>

    {{-- Tampilan kosong saat keranjang tidak memiliki item --}}
    <div id="cart-empty" class="hidden mt-8 bg-white rounded-3xl border border-line p-14 text-center">
        <h2 class="text-xl font-bold text-ink">Keranjang Anda masih kosong</h2>
        <p class="text-sm text-muted mt-1.5">Tambahkan produk dari katalog terlebih dahulu sebelum melanjutkan ke checkout.</p>
        <a href="{{ route('storefront') }}" class="inline-block mt-6 px-7 py-3 rounded-full bg-burgundy text-white text-xs sm:text-sm font-bold">Kembali Belanja</a>
    </div>

    {{-- Konten utama keranjang (dirender dinamis oleh script di bawah) --}}
    <div id="cart-content" class="hidden mt-8 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        {{-- Daftar item keranjang & kontrol pilih semua / hapus terpilih --}}
        <div class="lg:col-span-8 bg-white rounded-3xl border border-line p-6 sm:p-8">
            <div class="pb-4 border-b border-line flex items-center justify-between text-xs sm:text-sm">
                <label class="inline-flex items-center gap-3 font-bold cursor-pointer">
                    <input id="select-all-cart" type="checkbox" class="w-5 h-5 rounded border-line text-burgundy">
                    <span id="selected-count-label">Pilih Semua (0 dari 0 dipilih)</span>
                </label>
                <button id="remove-selected-cart" type="button" class="hidden text-burgundy hover:underline font-bold">Hapus Terpilih</button>
            </div>
            <div id="cart-items" class="divide-y divide-line"></div>
        </div>

        {{-- Panel ringkasan item terpilih dan tombol lanjut checkout --}}
        <div class="lg:col-span-4 bg-white rounded-3xl border border-line p-7 sm:p-8 sticky top-8">
            <h2 class="text-xl font-extrabold text-ink pb-4 border-b border-line">Ringkasan Keranjang</h2>
            <div class="py-5 space-y-3 text-xs sm:text-sm tabular-nums">
                <div class="flex justify-between"><span class="text-muted">Produk dipilih</span><span id="summary-selected-count" class="font-bold">0 jenis</span></div>
                <div class="flex justify-between"><span class="text-muted">Estimasi berat</span><span id="summary-selected-weight" class="font-bold">0 gram</span></div>
                <div class="flex justify-between pt-4 border-t border-line text-base font-extrabold">
                    <span>Total Harga Produk</span>
                    <span id="summary-selected-subtotal" class="text-burgundy">Rp 0</span>
                </div>
            </div>
            <button id="go-to-checkout" type="button" disabled class="w-full py-4 rounded-full bg-burgundy hover:bg-burgundy-hover disabled:bg-line text-white text-xs sm:text-sm font-bold">Lanjut ke Checkout (0)</button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// IIFE agar state keranjang lokal tidak mencemari scope global.
(function () {
    const CART_KEY = 'purworasa_cart_items';
    const CATALOG = @json($catalogData);
    const emptyState = document.getElementById('cart-empty');
    const content = document.getElementById('cart-content');
    const itemsContainer = document.getElementById('cart-items');
    const selectAll = document.getElementById('select-all-cart');
    const removeSelectedButton = document.getElementById('remove-selected-cart');
    const checkoutButton = document.getElementById('go-to-checkout');

    // Memuat dan menormalisasi data keranjang dari localStorage.
    function loadCart() {
        try {
            const saved = JSON.parse(localStorage.getItem(CART_KEY) || '[]');
            return Array.isArray(saved) ? saved.map(item => ({
                ...item,
                id: Number(item.id),
                qty: Math.max(1, Number(item.qty || 1)),
                selected: item.selected !== false
            })) : [];
        } catch (error) {
            return [];
        }
    }

    let cart = loadCart();

    // Menyimpan perubahan keranjang dan memberi tahu komponen lain (mis. badge header).
    function persist() {
        localStorage.setItem(CART_KEY, JSON.stringify(cart));
        window.dispatchEvent(new Event('purworasa-cart-updated'));
    }

    function formatRupiah(value) {
        return 'Rp ' + Number(value || 0).toLocaleString('id-ID');
    }

    // Escape karakter HTML untuk mencegah XSS saat merender template string.
    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, character => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'
        })[character]);
    }

    // Merender ulang daftar item, ringkasan berat/subtotal, serta status tombol checkout.
    function render() {
        const selectedItems = cart.filter(item => item.selected !== false);
        const selectedWeight = selectedItems.reduce((sum, item) => sum + (Number(item.weight) * item.qty), 0);
        const selectedSubtotal = selectedItems.reduce((sum, item) => sum + (Number(item.price) * item.qty), 0);

        emptyState.classList.toggle('hidden', cart.length > 0);
        content.classList.toggle('hidden', cart.length === 0);

        if (cart.length === 0) return;

        selectAll.checked = cart.length > 0 && cart.every(item => item.selected !== false);
        document.getElementById('selected-count-label').textContent = `Pilih Semua (${selectedItems.length} dari ${cart.length} dipilih)`;
        removeSelectedButton.classList.toggle('hidden', selectedItems.length === 0);
        document.getElementById('summary-selected-count').textContent = selectedItems.length + ' jenis';
        document.getElementById('summary-selected-weight').textContent = selectedWeight.toLocaleString('id-ID') + ' gram';
        document.getElementById('summary-selected-subtotal').textContent = formatRupiah(selectedSubtotal);
        checkoutButton.disabled = selectedItems.length === 0;
        checkoutButton.textContent = `Lanjut ke Checkout (${selectedItems.length})`;

        itemsContainer.innerHTML = cart.map(item => {
            const catalogItem = CATALOG[item.id] || {};
            const image = catalogItem.image || '/images/no-image.svg';
            const stock = Number(catalogItem.stock ?? item.qty);
            const plusDisabled = stock <= item.qty;

            return `
                <div class="py-6 flex flex-col sm:flex-row sm:items-center justify-between gap-5">
                    <div class="flex items-start gap-4">
                        <input type="checkbox" data-action="toggle" data-id="${item.id}" ${item.selected !== false ? 'checked' : ''} class="mt-2 w-5 h-5 rounded border-line text-burgundy cursor-pointer shrink-0">
                        <img src="${escapeHtml(image)}" alt="${escapeHtml(item.name)}" class="w-24 h-24 sm:w-28 sm:h-28 rounded-2xl object-cover border border-line bg-sand shrink-0">
                        <div>
                            <p class="font-extrabold text-base sm:text-lg text-ink">${escapeHtml(item.name)}</p>
                            <p class="text-xs sm:text-sm text-muted mt-1 tabular-nums">${formatRupiah(item.price)} • ${Number(item.weight).toLocaleString('id-ID')} gr / kemasan</p>
                            <p class="text-sm sm:text-base font-extrabold text-burgundy mt-2 tabular-nums">Subtotal: ${formatRupiah(Number(item.price) * item.qty)}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 pl-9 sm:pl-0">
                        <div class="flex items-center bg-sand rounded-full p-1.5 border border-line">
                            <button type="button" data-action="decrease" data-id="${item.id}" class="w-8 h-8 rounded-full bg-white text-sm font-bold">-</button>
                            <span class="px-4 text-sm font-extrabold tabular-nums">${item.qty}</span>
                            <button type="button" data-action="increase" data-id="${item.id}" ${plusDisabled ? 'disabled' : ''} class="w-8 h-8 rounded-full bg-white text-sm font-bold disabled:opacity-40">+</button>
                        </div>
                        <button type="button" data-action="remove" data-id="${item.id}" class="px-3 py-2 rounded-full text-xs font-semibold text-burgundy hover:bg-burgundy-soft">Hapus</button>
                    </div>
                </div>`;
        }).join('');
    }

    // Toggle centang semua item sekaligus.
    selectAll.addEventListener('change', () => {
        cart.forEach(item => item.selected = selectAll.checked);
        persist();
        render();
    });

    // Event delegation untuk checkbox per item.
    itemsContainer.addEventListener('change', event => {
        if (event.target.matches('[data-action="toggle"]')) {
            const item = cart.find(row => row.id === Number(event.target.dataset.id));
            if (item) item.selected = event.target.checked;
            persist();
            render();
        }
    });

    // Event delegation untuk ubah jumlah (kurang/tambah dibatasi stok katalog) dan hapus item.
    itemsContainer.addEventListener('click', event => {
        const button = event.target.closest('button[data-action]');
        if (!button) return;

        const id = Number(button.dataset.id);
        const item = cart.find(row => row.id === id);
        if (!item) return;

        if (button.dataset.action === 'decrease') {
            if (item.qty <= 1) cart = cart.filter(row => row.id !== id);
            else item.qty -= 1;
        } else if (button.dataset.action === 'increase') {
            const stock = Number(CATALOG[id]?.stock ?? item.qty);
            item.qty = Math.min(item.qty + 1, stock);
        } else if (button.dataset.action === 'remove') {
            cart = cart.filter(row => row.id !== id);
        }

        persist();
        render();
    });

    // Menghapus semua item yang sedang dicentang.
    removeSelectedButton.addEventListener('click', () => {
        cart = cart.filter(item => item.selected === false);
        persist();
        render();
    });

    // Bersihkan flag direct checkout lalu arahkan ke halaman checkout keranjang.
    checkoutButton.addEventListener('click', () => {
        if (cart.filter(item => item.selected !== false).length === 0) return;
        sessionStorage.removeItem('purworasa_direct_checkout');
        window.location.href = "{{ route('checkout') }}";
    });

    render();
})();
</script>
@endpush