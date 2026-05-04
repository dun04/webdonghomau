@props(['product'])

@php
    $productImage = trim((string) ($product->image ?? ''));
    $normalizedImage = str_replace('\\', '/', $productImage);
    $imageUrl = '';
    if ($normalizedImage !== '') {
        if (preg_match('/^https?:\/\//i', $normalizedImage) === 1 || str_starts_with($normalizedImage, '/')) {
            $imageUrl = $normalizedImage;
        } else {
            $imageUrl = asset('storage/' . ltrim(str_replace('public/', '', $normalizedImage), '/'));
        }
    }

    $name = $product->name ?? $product['name'] ?? 'Unknown Product';
    $slug = $product->slug ?? $product['slug'] ?? '#';
    $categoryName = $product->category->name ?? $product['category'] ?? 'Watch';
    $price = $product->price ?? $product['price'] ?? 0;
    $stock = $product->stock ?? $product['stock'] ?? 0;
    $soldQuantity = $product->sold_quantity ?? $product->order_items_count ?? $product['sold_quantity'] ?? 0;
    $statusRaw = $product['status'] ?? ($stock > 0 ? 'In Stock' : 'Out of Stock');
    $status = match(strtolower($statusRaw)) {
        'published' => 'Đang bán',
        'in stock' => 'Còn hàng',
        'out of stock' => 'Hết hàng',
        default => $statusRaw
    };
@endphp

<a href="{{ route('products.show', $slug) }}" class="product-card">
    <div class="product-image">
        <div class="product-badge">{{ $status }}</div>
        @if ($imageUrl)
            <img src="{{ $imageUrl }}" alt="{{ $name }}" loading="lazy">
        @else
            <div class="product-placeholder">⌚</div>
        @endif
    </div>
    <div class="product-info">
        <span class="product-cat">{{ $categoryName }}</span>
        <h4 class="product-name">{{ $name }}</h4>
        <div class="product-meta">
            <div class="product-price">{{ number_format($price, 0, ',', '.') }} đ</div>
            <div class="product-sold">Đã bán: {{ $soldQuantity }}</div>
        </div>
    </div>
</a>
