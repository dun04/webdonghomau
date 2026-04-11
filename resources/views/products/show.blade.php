@extends('layouts.master')

@php
    $productName = (string) data_get($product, 'name', 'Sản phẩm');
    $productDescription = (string) data_get($product, 'description', '');
    $productCategory = (string) data_get($product, 'category.name', 'Chưa phân loại');
    $productBrand = (string) data_get($product, 'brand.name', 'Chưa có thương hiệu');
    $productPrice = (float) data_get($product, 'price', 0);
    $productStock = (int) data_get($product, 'stock', 0);
    $productSlug = (string) data_get($product, 'slug', '');
@endphp

@section('title', 'Chi tiết sản phẩm')
@section('subtitle', 'Thông tin đầy đủ để bạn đánh giá nhanh trước khi đặt mua')

@section('header_actions')
    <a class="ghost-btn" href="{{ route('products.index') }}">Quay lại danh sách sản phẩm</a>
@endsection

@section('content')
    <div class="detail-layout">
        <article class="detail-hero">
            <div class="detail-swatch {{ $product_accent }} {{ $product_image_url !== '' ? 'has-image' : '' }}">
                @if ($product_image_url !== '')
                    <button class="detail-image-trigger" type="button" data-detail-image-open aria-label="Xem ảnh lớn sản phẩm">
                        <img class="detail-thumb" src="{{ $product_image_url }}" alt="{{ $productName }}" loading="eager">
                    </button>
                @else
                    <strong>⌚</strong>
                @endif
                <div class="badge">{{ $product_status_label }}</div>
            </div>
            <div class="detail-content">
                <h3>{{ $productName }}</h3>
                <p>{{ $productDescription !== '' ? $productDescription : 'Sản phẩm chính hãng, thông tin chi tiết đang được cập nhật.' }}</p>
                <div class="detail-meta">
                    <span class="detail-pill">Thương hiệu: {{ $productBrand }}</span>
                    <span class="detail-pill">Danh mục: {{ $productCategory }}</span>
                    <span class="detail-pill">Giá: {{ number_format($productPrice, 0, ',', '.') }} VND</span>
                    <span class="detail-pill">Kho: {{ $productStock }} sản phẩm</span>
                </div>
            </div>
        </article>

        <aside class="detail-spec">
            <h4>Thông số nhanh</h4>
            <ul class="spec-list">
                <li>
                    <span>Tình trạng</span>
                    <strong>{{ $product_status_label }}</strong>
                </li>
                <li>
                    <span>Thương hiệu</span>
                    <strong>{{ $productBrand }}</strong>
                </li>
                <li>
                    <span>Danh mục</span>
                    <strong>{{ $productCategory }}</strong>
                </li>
                <li>
                    <span>Giá bán</span>
                    <strong>{{ number_format($productPrice, 0, ',', '.') }} VND</strong>
                </li>
                <li>
                    <span>Tồn kho</span>
                    <strong>{{ $productStock }} sản phẩm</strong>
                </li>
            </ul>

            <div class="summary-actions">
                @auth
                    <form method="POST" action="{{ route('cart.add', $productSlug) }}">
                        @csrf
                        <button class="ghost-btn" type="submit" @disabled($productStock <= 0)>Thêm vào giỏ hàng</button>
                    </form>
                @else
                    <a class="ghost-btn" href="{{ route('login') }}">Đăng nhập để mua</a>
                @endauth

                <a class="ghost-btn" href="{{ route('products.index') }}">Xem sản phẩm khác</a>
            </div>
        </aside>
    </div>

    @if ($product_image_url !== '')
        <div class="detail-image-dialog" data-detail-image-dialog aria-hidden="true">
            <button class="detail-image-close" type="button" data-detail-image-close aria-label="Đóng">×</button>
            <div class="detail-image-stage" role="dialog" aria-modal="true" aria-label="Xem ảnh sản phẩm">
                <div class="detail-image-viewport" data-detail-image-viewport>
                    <img class="detail-image-zoom-target" src="{{ $product_image_url }}" alt="{{ $productName }}" loading="eager">
                </div>
            </div>
        </div>
    @endif
@endsection
