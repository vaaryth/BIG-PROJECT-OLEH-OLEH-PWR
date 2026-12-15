@extends('layouts.app_store', ['showHeader' => true])

@section('title', 'Checkout — PurwoRasa')

@section('content')
@php
    $directProductData = $directProduct ? [
        'id' => $directProduct->id,
        'name' => $directProduct->name,
        'price' => $directProduct->price,
        'weight' => $directProduct->weight,
    ] : null;
@endphp

<div id="checkout-page" class="flex-1 max-w-6xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10">
    <div class="flex flex-wrap items-center justify-between gap-4 pb-6 border-b border-line">
        <div class="flex items-center gap-4">
            <a href="{{ $directProduct ? route('storefront') : route('cart') }}" class="px-5 py-3 rounded-xl border border-line bg-white hover:border-burgundy text-ink text-xs sm:text-sm font-bold">
                &larr; {{ $directProduct ? 'Kembali Belanja' : 'Kembali ke Keranjang' }}
            </a>
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-burgundy">{{ $directProduct ? 'Pesan Sekarang (Langsung)' : 'Checkout Keranjang' }}</p>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-ink">Checkout &amp; Pembayaran</h1>
            </div>
        </div>
    </div>

    <div id="checkout-empty" class="hidden mt-8 bg-white rounded-3xl border border-line p-12 text-center">
        <h2 class="text-xl font-bold">Belum ada produk yang dipilih untuk di-checkout</h2>
        <a href="{{ route('storefront') }}" class="inline-block mt-5 px-6 py-2.5 rounded-full bg-burgundy text-white text-xs font-bold">Kembali Belanja</a>
    </div>

    <div id="checkout-content" class="hidden mt-8 grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">
        <div class="lg:col-span-7 bg-white rounded-3xl border border-line p-6 sm:p-8">
            <h2 class="text-lg font-bold pb-4 border-b border-line">Data Penerima &amp; Pembayaran</h2>

            @auth
            <form id="checkout-form" method="POST" action="{{ route('checkout.process') }}" class="mt-5 space-y-4 text-sm">
                @csrf
                <input id="direct-order-input" type="hidden" name="direct_order" value="{{ $directProduct ? 1 : 0 }}">
                <div id="checkout-hidden-items"></div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold mb-1">Nama Penerima</label>
                        <input type="text" name="full_name" value="{{ old('full_name', $customerProfile->full_name ?? auth()->user()->name) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-line bg-cream/40">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">No. WhatsApp</label>
                        <input type="text" name="whatsapp_number" value="{{ old('whatsapp_number', $customerProfile->whatsapp_number ?? '') }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-line bg-cream/40">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold mb-1">Kota / Kabupaten Tujuan</label>
                    <input type="text" name="city" value="{{ old('city', $customerProfile->city ?? 'Purworejo') }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-line bg-cream/40">
                </div>

                <div>
                    <label class="block text-xs font-semibold mb-1">Alamat Lengkap Pengiriman</label>
                    <textarea name="shipping_address" rows="3" required class="w-full px-3.5 py-2.5 rounded-xl border border-line bg-cream/40">{{ old('shipping_address', $customerProfile->shipping_address ?? '') }}</textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold mb-1">Kurir Pengiriman</label>
                        <select id="shipping-method" name="shipping_method" class="w-full px-3.5 py-2.5 rounded-xl border border-line bg-cream/40 text-xs font-semibold">
                            <option value="Kurir Lokal Purworejo" {{ old('shipping_method', 'Kurir Lokal Purworejo') === 'Kurir Lokal Purworejo' ? 'selected' : '' }}>Kurir Lokal Purworejo (Rp 10.000)</option>
                            <option value="Travel Purworejo - Jogja" {{ old('shipping_method') === 'Travel Purworejo - Jogja' ? 'selected' : '' }}>Travel Purworejo - Jogja (Rp 15.000)</option>
                            <option value="JNE Reguler" {{ old('shipping_method') === 'JNE Reguler' ? 'selected' : '' }}>JNE Reguler (Rp 18.000)</option>
                            <option value="JNE YES Kilat" {{ old('shipping_method') === 'JNE YES Kilat' ? 'selected' : '' }}>JNE YES Kilat (Rp 28.000)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Metode Pembayaran</label>
                        <select id="payment-method" name="payment_method" class="w-full px-3.5 py-2.5 rounded-xl border border-line bg-cream/40 text-xs font-semibold">
                            <option value="Transfer Bank" {{ old('payment_method', 'Transfer Bank') === 'Transfer Bank' ? 'selected' : '' }}>Transfer Bank</option>
                            <option value="COD" {{ old('payment_method') === 'COD' ? 'selected' : '' }}>COD (Bayar di Tempat)</option>
                        </select>
                    </div>
                </div>

                <div id="account-number-wrapper" class="p-4 rounded-2xl bg-burgundy-soft/60 border border-burgundy/25">
                    <label class="block text-xs font-bold text-burgundy mb-1">No. Rekening</label>
                    <input id="account-number" type="text" name="account_number" value="{{ old('account_number') }}" placeholder="Contoh: BCA 037-491-8820" class="w-full px-3.5 py-2.5 rounded-xl border border-line bg-white text-sm">
                </div>

                <button id="submit-checkout" type="submit" class="w-full py-3.5 rounded-full bg-burgundy hover:bg-burgundy-hover text-white text-xs sm:text-sm font-bold">Buat Pesanan</button>
            </form>
            @else
            <div class="mt-5 p-5 rounded-2xl bg-burgundy-soft border border-burgundy/25 text-xs space-y-3">
                <p class="font-bold text-sm text-burgundy">Silakan login terlebih dahulu untuk menyelesaikan checkout.</p>
                <a href="{{ route('login') }}" class="inline-block px-5 py-2.5 rounded-full bg-burgundy text-white font-bold">Login Sekarang</a>
            </div>
            @endauth
        </div>

        <div class="lg:col-span-5 bg-white rounded-3xl border border-line p-6 sm:p-7">
            <h2 class="text-lg font-bold pb-3.5 border-b border-line">Rincian Produk</h2>
            <div id="checkout-items-summary" class="divide-y divide-line mt-2"></div>

            <div class="mt-4 bg-sand rounded-2xl p-4 border border-line space-y-2 text-xs tabular-nums">
                <div class="flex justify-between"><span class="text-muted">Subtotal</span><span id="checkout-subtotal" class="font-semibold">Rp 0</span></div>
                <div class="flex justify-between"><span class="text-muted">Ongkos Kirim</span><span id="checkout-shipping-cost" class="font-semibold">Rp 0</span></div>
                <div class="flex justify-between pt-2 border-t border-line text-sm font-extrabold"><span>Total</span><span id="checkout-total" class="text-burgundy">Rp 0</span></div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const DIRECT_PRODUCT = @json($directProductData);
    const CART_KEY = 'purworasa_cart_items';
    const directOrder = Boolean(DIRECT_PRODUCT);
    const emptyState = document.getElementById('checkout-empty');
    const content = document.getElementById('checkout-content');
    const summaryContainer = document.getElementById('checkout-items-summary');
    const hiddenItemsContainer = document.getElementById('checkout-hidden-items');
    const shippingSelect = document.getElementById('shipping-method');
    const paymentSelect = document.getElementById('payment-method');
    const accountWrapper = document.getElementById('account-number-wrapper');
    const accountInput = document.getElementById('account-number');

    function readCart() {
        try {
            const saved = JSON.parse(localStorage.getItem(CART_KEY) || '[]');
            return Array.isArray(saved) ? saved : [];
        } catch (error) {
            return [];
        }
    }

    let checkoutItems = [];
    if (DIRECT_PRODUCT) {
        let savedDirect = null;
        try {
            savedDirect = JSON.parse(sessionStorage.getItem('purworasa_direct_checkout') || 'null');
        } catch (error) {
            savedDirect = null;
        }

        checkoutItems = [{
            id: Number(DIRECT_PRODUCT.id),
            name: DIRECT_PRODUCT.name,
            price: Number(DIRECT_PRODUCT.price),
            weight: Number(DIRECT_PRODUCT.weight),
            qty: savedDirect && Number(savedDirect.id) === Number(DIRECT_PRODUCT.id) ? Math.max(1, Number(savedDirect.qty || 1)) : 1
        }];
    } else {
        checkoutItems = readCart()
            .filter(item => item.selected !== false)
            .map(item => ({
                id: Number(item.id),
                name: item.name,
                price: Number(item.price),
                weight: Number(item.weight),
                qty: Math.max(1, Number(item.qty || 1))
            }));
    }

    function formatRupiah(value) {
        return 'Rp ' + Number(value || 0).toLocaleString('id-ID');
    }

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, character => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'
        })[character]);
    }

    function getShippingCost(totalWeight) {
        const rates = {
            'Kurir Lokal Purworejo': 10000,
            'Travel Purworejo - Jogja': 15000,
            'JNE Reguler': 18000,
            'JNE YES Kilat': 28000
        };
        const baseRate = rates[shippingSelect ? shippingSelect.value : 'Kurir Lokal Purworejo'] || 15000;
        const extraKg = Math.max(0, Math.floor(Math.max(0, totalWeight - 1) / 1000));
        return baseRate + (extraKg * 8000);
    }

    function render() {
        const hasItems = checkoutItems.length > 0;
        emptyState.classList.toggle('hidden', hasItems);
        content.classList.toggle('hidden', !hasItems);
        if (!hasItems) return;

        const subtotal = checkoutItems.reduce((sum, item) => sum + (item.price * item.qty), 0);
        const totalWeight = checkoutItems.reduce((sum, item) => sum + (item.weight * item.qty), 0);
        const shippingCost = getShippingCost(totalWeight);
        const total = subtotal + shippingCost;

        summaryContainer.innerHTML = checkoutItems.map(item => `
            <div class="py-3 flex items-center justify-between gap-3 text-xs sm:text-sm">
                <div>
                    <p class="font-semibold">${escapeHtml(item.name)}</p>
                    <p class="text-muted tabular-nums">${formatRupiah(item.price)} × ${item.qty}</p>
                </div>
                <span class="font-bold tabular-nums">${formatRupiah(item.price * item.qty)}</span>
            </div>`).join('');

        document.getElementById('checkout-subtotal').textContent = formatRupiah(subtotal);
        document.getElementById('checkout-shipping-cost').textContent = formatRupiah(shippingCost);
        document.getElementById('checkout-total').textContent = formatRupiah(total);

        if (hiddenItemsContainer) {
            hiddenItemsContainer.innerHTML = checkoutItems.map((item, index) => `
                <input type="hidden" name="items[${index}][id]" value="${item.id}">
                <input type="hidden" name="items[${index}][qty]" value="${item.qty}">
            `).join('');
        }

        const submitButton = document.getElementById('submit-checkout');
        if (submitButton) submitButton.textContent = `Buat Pesanan (${formatRupiah(total)})`;
    }

    function updatePaymentField() {
        if (!paymentSelect || !accountWrapper || !accountInput) return;
        const requiresAccount = paymentSelect.value === 'Transfer Bank';
        accountWrapper.classList.toggle('hidden', !requiresAccount);
        accountInput.required = requiresAccount;
        if (!requiresAccount) accountInput.value = '';
    }

    if (shippingSelect) shippingSelect.addEventListener('change', render);
    if (paymentSelect) paymentSelect.addEventListener('change', updatePaymentField);

    const directOrderInput = document.getElementById('direct-order-input');
    if (directOrderInput) directOrderInput.value = directOrder ? '1' : '0';

    updatePaymentField();
    render();
})();
</script>
@endpush
