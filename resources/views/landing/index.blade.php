@extends('layouts.landing_master')

@php
    $extraBodyClass = 'hide-page-hero';
@endphp

@section('title', 'Featured Products')
@section('subtitle', 'Khám phá bộ sưu tập đồng hồ mới nhất.')

@section('content')
    <div class="section-header">
        <div>
            <p style="color: var(--primary); font-weight: 700; letter-spacing: 0.2em; text-transform: uppercase; margin-bottom: 5px;">New Arrivals</p>
            <h3>Featured Products</h3>
        </div>
        <a href="{{ route('products.index') }}" class="view-all">View All Collection</a>
    </div>

    <div class="products-grid">
        @forelse (($dashboard_products ?? []) as $product)
            <x-product-card :product="$product" />
        @empty
            <p style="color: var(--muted); grid-column: 1/-1; text-align: center;">Chưa có sản phẩm nổi bật nào.</p>
        @endforelse
    </div>

    <div style="margin-top: 100px;">
        <div class="section-header">
            <div>
                <p style="color: var(--primary); font-weight: 700; letter-spacing: 0.2em; text-transform: uppercase; margin-bottom: 5px;">Partnership</p>
                <h3>Global Brands</h3>
            </div>
            <a href="{{ route('brands.index') }}" class="view-all">All Brands</a>
        </div>

        <div class="generic-grid">
            @forelse (($brand_highlights ?? []) as $brand)
                <a href="{{ route('brands.index', ['brand' => $brand['slug'], 'apply_filter' => 1]) }}" class="item-card">
                    @if ($brand['image'])
                        <img src="{{ $brand['image'] }}" alt="{{ $brand['name'] }}">
                    @else
                        <div style="font-size: 30px; margin-bottom: 10px;">🏷️</div>
                    @endif
                    <span class="item-name">{{ $brand['name'] }}</span>
                </a>
            @empty
                <p style="color: var(--muted); grid-column: 1/-1; text-align: center;">Chưa có dữ liệu thương hiệu.</p>
            @endforelse
        </div>
    </div>
@endsection
