@php
    $emptyMessage = $emptyMessage ?? 'Không có sản phẩm phù hợp.';
@endphp

<div class="products-grid">
    @forelse ($products as $product)
        <x-product-card :product="$product" />
    @empty
        <div class="page-panel" style="grid-column: 1/-1;">
            <p class="muted-note" style="text-align: center;">{{ $emptyMessage }}</p>
        </div>
    @endforelse
</div>
