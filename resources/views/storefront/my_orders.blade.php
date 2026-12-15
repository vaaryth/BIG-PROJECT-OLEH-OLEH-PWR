@extends('layouts.app_store', ['showHeader' => true])

@section('title', 'Pesanan Saya — PurwoRasa')

@section('content')

<main class="flex-1 max-w-5xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="flex items-center justify-between pb-6 border-b border-line">
        <h1 class="text-2xl sm:text-3xl font-extrabold">Pesanan Saya</h1>
        <a href="{{ route('storefront') }}" class="px-4 py-2 rounded-full border border-line bg-white text-xs font-semibold">Kembali Belanja</a>
    </div>

    <div class="mt-6 space-y-4">
        @forelse($orders as $ord)
            <div class="bg-white rounded-2xl border border-line p-5">
                <div class="flex items-center justify-between pb-3 border-b border-line">
                    <div>
                        <p class="font-bold text-base">{{ $ord->order_code }}</p>
                        <p class="text-xs text-muted">{{ $ord->order_date }} • {{ $ord->customer_name }}</p>
                    </div>
                    <span class="px-3 py-1 rounded-full bg-burgundy-soft text-burgundy text-xs font-bold uppercase">{{ $ord->status }}</span>
                </div>
                <p class="text-sm mt-3"><strong>Item:</strong> {{ $ord->items_summary }}</p>
                <p class="text-xs text-muted mt-1">{{ $ord->shipping_method }} • {{ $ord->payment_method }} @if($ord->account_number) ({{ $ord->account_number }}) @endif</p>
                <p class="text-sm font-bold mt-3 tabular-nums">Total: Rp {{ number_format($ord->total_amount, 0, ',', '.') }}</p>
            </div>
        @empty
            <div class="bg-white rounded-2xl border border-line p-10 text-center text-sm text-muted">Belum ada pesanan.</div>
        @endforelse
    </div>
</main>
@endsection
@push('scripts')
@if(session('clear_cart_ids'))
<script>
const purchasedProductIds = @json(session('clear_cart_ids'));
const currentCartItems = JSON.parse(localStorage.getItem('purworasa_cart_items') || '[]');
localStorage.setItem('purworasa_cart_items', JSON.stringify(currentCartItems.filter(item => !purchasedProductIds.includes(Number(item.id)))));
</script>
@endif
@if(session('clear_direct_checkout'))
<script>sessionStorage.removeItem('purworasa_direct_checkout');</script>
@endif
@endpush
