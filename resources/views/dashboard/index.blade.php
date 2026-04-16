@extends('layouts.master')

@php
    $isAdminView = ($mode ?? 'user') === 'admin';
@endphp

@section('title', $isAdminView ? 'Trang quản trị' : 'Trang chủ')
@section('subtitle', $isAdminView ? 'Tổng quan hoạt động cửa hàng đồng hồ' : 'Khám phá sản phẩm và danh mục nổi bật')

@section('header_actions')
    @if ($isAdminView)
        <a class="ghost-btn" href="{{ route('products.index') }}">Quản lý sản phẩm</a>
    @else
        <a class="ghost-btn" href="{{ route('products.index') }}">Mua sắm ngay</a>
    @endif
@endsection

@section('content')
    @if ($isAdminView)
        <div class="grid-4">
            <article class="stat-card">
                <div class="label">Sản phẩm</div>
                <div class="value">{{ $total_products }}</div>
                <div class="note">Số lượng sản phẩm hiện có trong hệ thống.</div>
            </article>
            <article class="stat-card">
                <div class="label">Đơn hàng</div>
                <div class="value">{{ $total_orders }}</div>
                <div class="note">Tổng số đơn hàng đã được ghi nhận.</div>
            </article>
            <article class="stat-card">
                <div class="label">Doanh thu</div>
                <div class="value">{{ number_format($total_revenue, 0, ',', '.') }} đ</div>
                <div class="note">Tổng doanh thu tính theo đơn hàng.</div>
            </article>
            <article class="stat-card">
                <div class="label">Sản phẩm bán chạy</div>
                <div class="value">{{ $top_product?->name ?? 'N/A' }}</div>
                <div class="note">{{ $top_product?->order_items_count ?? 0 }} lượt bán</div>
            </article>
        </div>

        <div class="section-head" style="margin-top: 12px;">
            <div>
                <h3>{{ $new_products->count() }} sản phẩm mới</h3>
                <p>Danh sách sản phẩm vừa được thêm gần đây.</p>
            </div>
        </div>

        <div class="table-card">
            <x-table :headers="['Ảnh', 'Tên sản phẩm', 'Danh mục', 'Giá', 'Trạng thái']">
                @foreach ($new_products as $product)
                    @php
                        $productImage = trim((string) ($product->image_url ?? ''));
                    @endphp
                    <tr>
                        <td>
                            @if ($productImage !== '')
                                <img src="{{ $productImage }}" alt="{{ $product->name }}" style="width:56px;height:56px;object-fit:cover;border-radius:12px;">
                            @else
                                -
                            @endif
                        </td>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->category?->name ?? '-' }}</td>
                        <td>{{ number_format($product->price, 0, ',', '.') }} đ</td>
                        <td><x-status-badge :status="$product->status" /></td>
                    </tr>
                @endforeach
            </x-table>
        </div>
    @else
        <section id="overview" class="hero">
            <div class="hero-banner" data-hero-banner>
                <div class="hero-track" data-hero-track>
                    @foreach (($hero_banners ?? []) as $index => $banner)
                        <article class="hero-slide" data-hero-slide>
                            <img src="{{ $banner['src'] }}" alt="{{ $banner['alt'] }}" loading="{{ $index === 0 ? 'eager' : 'lazy' }}">
                        </article>
                    @endforeach
                </div>

                <div class="hero-caption">
                    <strong>Bộ sưu tập đồng hồ nổi bật</strong>
                    <span>Hãy mua ngay</span>
                </div>

                <button class="hero-nav-btn prev" type="button" data-hero-prev aria-label="Ảnh trước">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M15 18l-6-6 6-6"></path>
                    </svg>
                </button>
                <button class="hero-nav-btn next" type="button" data-hero-next aria-label="Ảnh tiếp theo">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M9 18l6-6-6-6"></path>
                    </svg>
                </button>

                <div class="hero-dots" aria-label="Điều hướng banner">
                    @foreach (($hero_banners ?? []) as $index => $banner)
                        <button class="hero-dot {{ $index === 0 ? 'is-active' : '' }}" type="button" data-hero-dot="{{ $index }}" aria-label="Đến ảnh {{ $index + 1 }}"></button>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="section">
            <div class="section-head">
                <div>
                    <h3>Sản phẩm nổi bật</h3>
                    <p>Top 6 sản phẩm bán chạy nhất hiện tại.</p>
                </div>
                <a class="ghost-btn" href="{{ route('products.index') }}">Xem tất cả sản phẩm</a>
            </div>

            <div class="products">
                @foreach (($dashboard_products ?? collect()) as $product)
                    @php
                        $avgRating = (float) ($product['avg_rating'] ?? 0);
                        $reviewsCount = (int) ($product['reviews_count'] ?? 0);
                        $ratingLabel = $reviewsCount > 0
                            ? '★ ' . number_format($avgRating, 1) . ' (' . $reviewsCount . ' đánh giá)'
                            : 'Chưa có đánh giá';
                    @endphp
                    <a class="product-card product-link" href="{{ route('products.show', $product['slug']) }}" aria-label="Xem chi tiết {{ $product['name'] }}">
                        <div class="swatch {{ $product['accent'] }} {{ $product['image'] !== '' ? 'has-image' : '' }}">
                            @if ($product['image'] !== '')
                                <img class="product-thumb" src="{{ $product['image'] }}" alt="{{ $product['name'] }}" loading="lazy">
                            @else
                                <strong>⌚</strong>
                            @endif
                            <div class="badge">{{ $product['status'] }}</div>
                        </div>
                        <div class="product-body">
                            <h4>{{ $product['name'] }}</h4>
                            <p>{{ $product['category'] }} - hàng chính hãng, bảo hành 24 tháng.</p>
                            <p style="margin:6px 0 0;font-size:13px;color:#415273;font-weight:700;">{{ $ratingLabel }}</p>
                        </div>
                        <div class="product-footer">
                            <div class="price">{{ number_format((float) $product['price'], 0, ',', '.') }} VND</div>
                            <div class="pill">Đã bán: {{ (int) ($product['sold_quantity'] ?? 0) }}</div>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>

        <section class="section">
            <div class="section-head">
                <div>
                    <h3>Thương hiệu nổi bật</h3>
                    <p>Top 6 thương hiệu bán chạy nhất.</p>
                </div>
                <a class="ghost-btn" href="{{ route('brands.index') }}">Xem tất cả thương hiệu</a>
            </div>

            <div class="category-grid">
                @foreach (($brand_highlights ?? []) as $brand)
                    <div class="note-card">
                        <div style="margin-bottom: 12px;">
                            @if (($brand['image'] ?? '') !== '')
                                <img src="{{ $brand['image'] }}" alt="{{ $brand['name'] }}" style="width:100%;max-width:180px;height:110px;border-radius:12px;object-fit:contain;border:1px solid rgba(36,87,245,.2);background:#fff;padding:8px;">
                            @else
                                <div style="width:100%;max-width:180px;height:110px;border-radius:12px;border:1px dashed rgba(36,87,245,.35);display:flex;align-items:center;justify-content:center;font-size:34px;font-weight:800;color:#2457f5;background:rgba(255,255,255,.7);">
                                    {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($brand['name'], 0, 1)) }}
                                </div>
                            @endif
                        </div>
                        <h4>{{ $brand['name'] }} - {{ $brand['country'] }}</h4>
                        <p>{{ $brand['line'] }}. {{ $brand['note'] }}</p>
                        <p><strong>Đã bán:</strong> {{ (int) ($brand['sold_quantity'] ?? 0) }} sản phẩm</p>
                        <div class="summary-actions" style="margin-top: 12px;">
                            <a class="ghost-btn" href="{{ route('brands.index', ['brand' => $brand['slug'], 'apply_filter' => 1]) }}">Lọc theo thương hiệu</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif
@endsection