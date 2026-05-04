@extends('layouts.landing_master')

@php
    $productName = (string) data_get($product, 'name', 'Sản phẩm');
    $productDescription = (string) data_get($product, 'description', '');
    $productCategory = (string) data_get($product, 'category.name', 'Chưa phân loại');
    $productBrand = (string) data_get($product, 'brand.name', 'Chưa có thương hiệu');
    $productPrice = (float) data_get($product, 'price', 0);
    $productStock = (int) data_get($product, 'stock', 0);
    $productSlug = (string) data_get($product, 'slug', '');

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
@endphp

@section('title', $productName)
@section('subtitle', $productBrand . ' - ' . $productCategory)

@section('content')
<style>
    .product-detail-container {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 60px;
        align-items: start;
    }

    .detail-gallery {
        background: var(--panel-solid);
        border: 1px solid var(--line);
        aspect-ratio: 1/1;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .detail-gallery img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .detail-info h3 {
        font-family: 'Space Grotesk', sans-serif;
        font-size: 42px;
        margin-bottom: 20px;
        color: #fff;
    }

    .detail-price {
        font-size: 32px;
        font-weight: 700;
        color: var(--primary);
        margin-bottom: 30px;
    }

    .detail-desc {
        color: var(--muted);
        font-size: 16px;
        line-height: 1.8;
        margin-bottom: 40px;
    }

    .detail-specs {
        margin-bottom: 40px;
        border-top: 1px solid var(--line);
        padding-top: 30px;
    }

    .spec-item {
        display: flex;
        justify-content: space-between;
        margin-bottom: 15px;
        font-size: 14px;
    }

    .spec-item span { color: var(--muted); }
    .spec-item strong { color: #fff; }

    .action-group {
        display: flex;
        gap: 20px;
    }

    .btn-buy {
        flex: 1;
        background: var(--primary);
        color: #000;
        text-align: center;
        padding: 18px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        transition: all 0.3s;
    }

    .btn-buy:hover {
        background: #fff;
        transform: translateY(-3px);
    }

    .btn-buy:disabled {
        background: #333;
        color: #666;
        cursor: not-allowed;
        transform: none;
    }

    @media (max-width: 992px) {
        .product-detail-container { grid-template-columns: 1fr; gap: 40px; }
    }
</style>

<div class="product-detail-container">
    <div class="detail-gallery">
        @if ($imageUrl)
            <img src="{{ $imageUrl }}" alt="{{ $productName }}">
        @else
            <div style="font-size: 100px;">⌚</div>
        @endif
    </div>

    <div class="detail-info">
        <h3>{{ $productName }}</h3>
        <div class="detail-price">{{ number_format($productPrice, 0, ',', '.') }} đ</div>

        <p class="detail-desc">
            {{ $productDescription ?: 'Sản phẩm cao cấp được chế tác tỉ mỉ, mang lại vẻ đẹp sang trọng và độ bền vượt thời gian. Một kiệt tác không thể thiếu trong bộ sưu tập của bạn.' }}
        </p>

        <div class="detail-specs">
            <div class="spec-item">
                <span>Thương hiệu</span>
                <strong>{{ $productBrand }}</strong>
            </div>
            <div class="spec-item">
                <span>Danh mục</span>
                <strong>{{ $productCategory }}</strong>
            </div>
            <div class="spec-item">
                <span>Tình trạng</span>
                <strong>{{ $productStock > 0 ? 'Còn hàng' : 'Hết hàng' }}</strong>
            </div>
            <div class="spec-item">
                <span>Số lượng còn</span>
                <strong>{{ $productStock }}</strong>
            </div>
        </div>

        <div class="action-group">
            @auth
                <form action="{{ route('cart.add', $productSlug) }}" method="POST" style="width: 100%;">
                    @csrf
                    <button type="submit" class="btn-buy" {{ $productStock <= 0 ? 'disabled' : '' }}>
                        {{ $productStock > 0 ? 'Thêm vào giỏ hàng' : 'Hết hàng' }}
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn-buy">Đăng nhập để mua</a>
            @endauth
        </div>
    </div>
</div>

{{-- Related Products --}}
<section style="margin-top: 100px;">
    <h4 style="font-family: 'Space Grotesk', sans-serif; font-size: 28px; margin-bottom: 40px;">Sản phẩm tương tự</h4>
    <div class="products-grid">
        @php
            $related = \App\Models\Product::where('category_id', $product->category_id)
                ->where('id', '!=', $product->id)
                ->published()
                ->take(4)
                ->get();
        @endphp
        @foreach ($related as $item)
            <x-product-card :product="$item" />
        @endforeach
    </div>
</section>
@endsection