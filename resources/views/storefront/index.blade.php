@extends('layouts.app_store', ['showHeader' => true])
@section('title', 'PurwoRasa — Oleh-Oleh Khas Purworejo')

@section('content')

{{-- BAGIAN 1: HEADER DAN PENCARIAN PRODUK --}}
<section class="w-full bg-burgundy-dark text-white py-14 px-4 sm:px-6 lg:px-8 text-center">
    <div class="max-w-3xl mx-auto">
        <p class="text-xs font-semibold uppercase tracking-widest text-rose-200 mb-2">BELANJA LOKAL PURWOREJO</p>
        <h1 class="text-3xl sm:text-5xl font-extrabold">PurwoRasa Marketplace</h1>
        <p class="text-sm sm:text-base text-rose-100/85 mt-3">
            Produk camilan dan oleh-oleh autentik dari pengrajin lokal Kabupaten Purworejo
        </p>
        <form method="GET" action="{{ route('storefront') }}" class="mt-7 max-w-xl mx-auto flex items-center bg-white rounded-xl p-1.5">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari produk oleh-oleh Purworejo..." class="w-full py-2 px-3 text-sm text-ink bg-transparent focus:outline-none">
            <button type="submit" class="px-5 py-2.5 rounded-lg bg-burgundy-dark hover:bg-burgundy text-white text-xs font-semibold shrink-0">Cari</button>
        </form>
    </div>
</section>

{{-- BAGIAN 2: MENAMPILKAN DATA PRODUK DARI DATABASE --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 pb-20">
    @if($products->isEmpty())
        <div class="bg-white rounded-2xl border border-line p-12 text-center">
            <h2 class="text-lg font-bold text-ink">Produk tidak ditemukan</h2>
            <p class="text-sm text-muted mt-2">Coba gunakan kata kunci yang berbeda.</p>
            <a href="{{ route('storefront') }}" class="inline-block mt-5 px-5 py-2.5 rounded-full bg-burgundy text-white text-xs font-bold">Tampilkan Semua Produk</a>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach($products as $product)
                <article class="bg-white rounded-2xl border border-line overflow-hidden flex flex-col justify-between">
                    <div>

                        {{-- BAGIAN 3: DATA PRODUK UNTUK DETAIL MODAL --}}
                        <button type="button" data-product-detail
                            data-id="{{ $product->id }}"
                            data-name="{{ $product->name }}"
                            data-umkm="{{ $product->umkmPartner?->business_name ?? $product->umkm_name }}"
                            data-origin="{{ $product->origin }}"
                            data-price="{{ $product->price }}"
                            data-weight="{{ $product->weight }}"
                            data-stock="{{ $product->stock }}"
                            data-description="{{ $product->description }}"
                            data-image="{{ $product->image ?: '/images/no-image.svg' }}"
                            class="block w-full text-left">

                            {{-- FOTO, NAMA, DAN ASAL PRODUK --}}
                            <div class="aspect-[4/3] bg-sand overflow-hidden">
                                <img src="{{ $product->image ?: '/images/no-image.svg' }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                            </div>
                            <div class="p-4">
                                <h2 class="font-bold text-base text-ink hover:text-burgundy line-clamp-1">{{ $product->name }}</h2>
                                <p class="text-xs text-muted mt-1 line-clamp-1">{{ $product->umkm_name }} • {{ $product->origin }}</p>
                            </div>
                        </button>
                    </div>

                    {{-- BAGIAN 4: HARGA DAN TOMBOL TAMBAH KERANJANG --}}
                    <div class="px-4 py-3 border-t border-line/70 flex items-center justify-between gap-2">
                        <span class="font-bold text-sm tabular-nums">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                        @if(auth()->check() && auth()->user()->role === 'customer')
                            <button type="button" data-add-to-cart
                                data-id="{{ $product->id }}"
                                data-name="{{ $product->name }}"
                                data-price="{{ $product->price }}"
                                data-weight="{{ $product->weight }}"
                                data-stock="{{ $product->stock }}"
                                {{ $product->stock <= 0 ? 'disabled' : '' }}
                                class="px-3 py-1.5 rounded-lg bg-burgundy hover:bg-burgundy-hover disabled:bg-line text-white text-xs font-semibold">
                                {{ $product->stock <= 0 ? 'Habis' : '+ Keranjang' }}
                            </button>
                        @else
                            <a href="{{ route('login', ['role' => 'customer']) }}" class="px-3 py-1.5 rounded-lg bg-burgundy-dark hover:bg-burgundy text-white text-xs font-semibold">Login untuk membeli</a>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</section>

{{-- BAGIAN 5: MODAL DETAIL PRODUK --}}
<div id="product-modal" class="hidden fixed inset-0 z-50 items-center justify-center p-4 bg-ink/60">
    <div class="bg-white rounded-3xl max-w-3xl w-full p-6 sm:p-8 border border-line grid grid-cols-1 md:grid-cols-12 gap-6 max-h-[90vh] overflow-y-auto">
        <div class="md:col-span-5 space-y-3">
            <img id="modal-product-image" src="/images/no-image.svg" alt="Detail produk" class="w-full aspect-square rounded-2xl object-cover border border-line">
            <div class="grid grid-cols-2 gap-2 text-xs tabular-nums">
                <div class="bg-cream p-2.5 rounded-xl border border-line"><span class="text-[10px] text-muted block">BERAT</span><strong id="modal-product-weight">-</strong></div>
                <div class="bg-cream p-2.5 rounded-xl border border-line"><span class="text-[10px] text-muted block">STOK</span><strong id="modal-product-stock">-</strong></div>
                <div class="col-span-2 bg-cream p-2.5 rounded-xl border border-line"><span class="text-[10px] text-muted block">ASAL</span><strong id="modal-product-origin">-</strong></div>
            </div>
        </div>

        <div class="md:col-span-7 flex flex-col justify-between">
            <div>
                <p id="modal-product-umkm" class="text-xs font-bold uppercase tracking-wide text-burgundy mb-2"></p>
                <h3 id="modal-product-name" class="text-2xl font-extrabold text-ink mt-1"></h3>
                <p id="modal-product-price" class="text-2xl font-extrabold text-burgundy mt-3 tabular-nums"></p>
                <p id="modal-product-description" class="text-xs sm:text-sm text-muted mt-3 leading-relaxed"></p>

                {{-- BAGIAN 6: TOMBOL PEMBELIAN PADA MODAL --}}
                @if(auth()->check() && auth()->user()->role === 'customer')
                    <div class="mt-6 space-y-2.5">
                        <button id="modal-add-to-cart" type="button" class="w-full py-3 rounded-xl bg-burgundy-dark hover:bg-burgundy disabled:bg-line text-white text-xs sm:text-sm font-semibold">Tambah ke Keranjang</button>
                        <button id="modal-order-now" type="button" class="w-full py-3 rounded-xl bg-white hover:bg-burgundy-soft/50 border border-ink/25 text-ink text-xs sm:text-sm font-semibold disabled:opacity-50">Pesan Sekarang</button>
                    </div>
                @else
                    <div class="mt-6 rounded-xl bg-burgundy-soft border border-burgundy/15 px-4 py-3 text-xs text-burgundy font-semibold">
                        Etalase dapat dilihat tanpa login. Untuk membeli produk, silakan masuk menggunakan akun pelanggan.
                        <a href="{{ route('login', ['role' => 'customer']) }}" class="mt-3 block text-center rounded-lg bg-burgundy px-4 py-2.5 text-white hover:bg-burgundy-hover">Login sebagai Pelanggan</a>
                    </div>
                @endif
            </div>
            <button id="modal-close" type="button" class="mt-4 text-xs text-muted hover:text-ink text-right">Tutup</button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const CART_KEY = 'purworasa_cart_items';
    const modal = document.getElementById('product-modal');
    let activeProduct = null;

    // BAGIAN 7: MEMBACA KERANJANG DARI LOCALSTORAGE
    function readCart() {
        try {
            return JSON.parse(localStorage.getItem(CART_KEY) || '[]');
        } catch (error) {
            return [];
        }
    }

    // BAGIAN 8: MENYIMPAN KERANJANG
    function saveCart(cart) {
        localStorage.setItem(CART_KEY, JSON.stringify(cart));
        updateCartCount();
    }

    // BAGIAN 9: MEMPERBARUI JUMLAH KERANJANG
    function updateCartCount() {
        const total = readCart().reduce((sum, item) => sum + Number(item.qty || 1), 0);
        const badge = document.getElementById('cart-total-qty');
        if (badge) badge.textContent = total;
        window.dispatchEvent(new Event('purworasa-cart-updated'));
    }

    function formatRupiah(value) {
        return 'Rp ' + Number(value || 0).toLocaleString('id-ID');
    }

    // BAGIAN 10: MENAMBAHKAN PRODUK KE KERANJANG
    function addToCart(product) {
        if (!product || Number(product.stock) <= 0) return;

        const cart = readCart();
        const found = cart.find(item => Number(item.id) === Number(product.id));

        if (found) {
            found.qty = Math.min(Number(product.stock), Number(found.qty || 1) + 1);
            found.selected = true;
        } else {
            cart.push({
                id: Number(product.id),
                name: product.name,
                price: Number(product.price),
                weight: Number(product.weight),
                qty: 1,
                selected: true
            });
        }

        saveCart(cart);
    }

    // BAGIAN 11: MENGAMBIL DATA PRODUK DARI ATRIBUT HTML
    function productFromElement(element) {
        return {
            id: Number(element.dataset.id),
            name: element.dataset.name,
            price: Number(element.dataset.price),
            weight: Number(element.dataset.weight),
            stock: Number(element.dataset.stock),
            umkm: element.dataset.umkm || '',
            origin: element.dataset.origin || '',
            description: element.dataset.description || '',
            image: element.dataset.image || '/images/no-image.svg'
        };
    }

    // BAGIAN 12: PROSES PESAN PRODUK LANGSUNG
    function orderNow(product) {
        if (!product || Number(product.stock) <= 0) return;

        const directItem = {
            id: Number(product.id),
            name: product.name,
            price: Number(product.price),
            weight: Number(product.weight),
            qty: 1,
            selected: true
        };

        sessionStorage.setItem('purworasa_direct_checkout', JSON.stringify(directItem));
        window.location.href = "{{ route('checkout') }}?direct_product_id=" + encodeURIComponent(product.id);
    }

    // BAGIAN 13: MENAMPILKAN DETAIL PRODUK
    function openProductModal(product) {
        activeProduct = product;
        document.getElementById('modal-product-image').src = product.image;
        document.getElementById('modal-product-image').alt = product.name;
        document.getElementById('modal-product-name').textContent = product.name;
        document.getElementById('modal-product-umkm').textContent = product.umkm || 'UMKM belum terdaftar';
        document.getElementById('modal-product-price').textContent = formatRupiah(product.price);
        document.getElementById('modal-product-description').textContent = product.description;
        document.getElementById('modal-product-weight').textContent = product.weight + ' gr';
        document.getElementById('modal-product-stock').textContent = Number(product.stock) > 0 ? product.stock + ' tersedia' : 'Stok habis';
        document.getElementById('modal-product-origin').textContent = product.origin + ', Purworejo';

        const addButton = document.getElementById('modal-add-to-cart');
        const orderButton = document.getElementById('modal-order-now');

        if (addButton) {
            addButton.disabled = Number(product.stock) <= 0;
            addButton.textContent = Number(product.stock) <= 0 ? 'Stok Habis' : 'Tambah ke Keranjang';
        }

        if (orderButton) orderButton.disabled = Number(product.stock) <= 0;

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    // BAGIAN 14: MENUTUP MODAL DETAIL PRODUK
    function closeProductModal() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        activeProduct = null;
    }

    // BAGIAN 15: EVENT TOMBOL TAMBAH KERANJANG
    document.querySelectorAll('[data-add-to-cart]').forEach(button => {
        button.addEventListener('click', () => addToCart(productFromElement(button)));
    });

    // BAGIAN 16: EVENT MEMBUKA DETAIL PRODUK
    document.querySelectorAll('[data-product-detail]').forEach(button => {
        button.addEventListener('click', () => openProductModal(productFromElement(button)));
    });

    // BAGIAN 17: EVENT TOMBOL PADA MODAL
    const modalAddButton = document.getElementById('modal-add-to-cart');
    const modalOrderButton = document.getElementById('modal-order-now');

    if (modalAddButton) {
        modalAddButton.addEventListener('click', () => {
            addToCart(activeProduct);
            closeProductModal();
        });
    }

    if (modalOrderButton) modalOrderButton.addEventListener('click', () => orderNow(activeProduct));

    // BAGIAN 18: MENUTUP MODAL
    document.getElementById('modal-close').addEventListener('click', closeProductModal);
    modal.addEventListener('click', event => {
        if (event.target === modal) closeProductModal();
    });

    updateCartCount();
})();
</script>
@endpush
