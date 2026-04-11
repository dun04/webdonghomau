@extends('layouts.master')

@php
    $isAdmin = (bool) ($is_admin ?? false);
@endphp

@section('title', $isAdmin ? 'Quản lý sản phẩm' : 'Sản phẩm')
@section('subtitle', $isAdmin ? 'Quản lý danh sách đồng hồ' : 'Danh sách đồng hồ hiện có trong cửa hàng')

@section('header_actions')
    @if ($isAdmin)
        <a class="ghost-btn" href="{{ route('products.create') }}">Thêm sản phẩm</a>
    @endif
@endsection

@section('content')
    @if ($isAdmin)
        <div class="page-panel">
            <div class="summary-actions" style="margin-bottom: 14px;">
                <a class="ghost-btn" href="{{ route('products.index') }}">Đang bán</a>
                <a class="ghost-btn" href="{{ route('products.index', ['trashed' => 1]) }}">Đã xóa mềm</a>
            </div>

            <form method="GET" action="{{ route('products.index') }}" class="admin-form">
                <div class="admin-form-columns">
                <div class="form-group">
                    <label>Tìm kiếm</label>
                    <input type="text" name="search" value="{{ request('search', request('q')) }}" placeholder="Tên hoặc slug">
                </div>
                <div class="form-group">
                    <label>Trạng thái</label>
                    <select name="status">
                        <option value="">Tất cả</option>
                        <option value="draft" @selected(request('status') === 'draft')>Bản nháp</option>
                        <option value="published" @selected(request('status') === 'published')>Đang bán</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Giá từ</label>
                    <input type="number" name="price_min" value="{{ request('price_min') }}">
                </div>
                <div class="form-group">
                    <label>Giá đến</label>
                    <input type="number" name="price_max" value="{{ request('price_max') }}">
                </div>
                <div class="form-group">
                    <label>Sắp xếp</label>
                    <select name="sort">
                        <option value="latest" @selected(request('sort', 'latest') === 'latest')>Mới nhất</option>
                        <option value="price_asc" @selected(request('sort') === 'price_asc')>Giá tăng dần</option>
                        <option value="price_desc" @selected(request('sort') === 'price_desc')>Giá giảm dần</option>
                        <option value="sold_desc" @selected(request('sort') === 'sold_desc')>Bán chạy</option>
                    </select>
                </div>
                </div>

                <div class="summary-actions">
                    <button class="ghost-btn" type="submit">Lọc dữ liệu</button>
                </div>
            </form>
        </div>

        <div class="table-card">
            <x-table :headers="['Ảnh', 'Tên sản phẩm', 'Thương hiệu', 'Giá', 'Tồn kho', 'Trạng thái', 'Đã bán', 'Hành động']">
                @forelse ($products as $product)
                    @php
                        $productImage = trim((string) ($product->image ?? ''));
                        $normalizedImage = str_replace('\\', '/', $productImage);
                        $imageUrl = '';

                        if ($normalizedImage !== '') {
                            if (preg_match('/^https?:\/\//i', $normalizedImage) === 1 || str_starts_with($normalizedImage, '/')) {
                                $imageUrl = $normalizedImage;
                            } else {
                                if (str_starts_with($normalizedImage, 'public/')) {
                                    $normalizedImage = substr($normalizedImage, 7);
                                }

                                if (str_starts_with($normalizedImage, 'storage/')) {
                                    $imageUrl = asset($normalizedImage);
                                } else {
                                    $imageUrl = asset('storage/' . ltrim($normalizedImage, '/'));
                                }
                            }
                        }
                    @endphp
                    <tr>
                        <td>
                            @if ($imageUrl !== '')
                                <img src="{{ $imageUrl }}" alt="{{ $product->name }}" style="width:64px;height:64px;object-fit:cover;border-radius:14px;">
                            @else
                                -
                            @endif
                        </td>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->brand?->name ?? '-' }}</td>
                        <td>{{ number_format($product->price, 0, ',', '.') }} đ</td>
                        <td>{{ (int) $product->stock }}</td>
                        <td><x-status-badge :status="$product->status" /></td>
                        <td>{{ $product->order_items_count }}</td>
                        <td>
                            <div class="admin-inline-actions">
                                @if ($product->trashed())
                                    <form method="POST" action="{{ route('products.restore', $product->id) }}">
                                        @csrf
                                        <button class="ghost-btn" type="submit">Khôi phục</button>
                                    </form>
                                @else
                                    <a class="ghost-btn" href="{{ route('products.edit', $product) }}">Sửa</a>
                                    <form method="POST" action="{{ route('products.destroy', $product) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="danger-btn" type="submit">Xóa</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8">Không có sản phẩm phù hợp.</td></tr>
                @endforelse
            </x-table>
        </div>
    @else
        <div class="products">
            @forelse ($products as $index => $product)
                @php
                    $accents = ['accent-gold', 'accent-blue', 'accent-emerald', 'accent-coral'];
                    $accent = $accents[$index % count($accents)];
                    $normalizedStatus = strtolower(trim((string) $product->status));
                    $statusTranslations = [
                        'draft' => 'Bản nháp',
                        'pending' => 'Chờ xử lý',
                        'processing' => 'Đang xử lý',
                        'completed' => 'Hoàn thành',
                        'cancelled' => 'Đã hủy',
                        'paid' => 'Đã thanh toán',
                        'unpaid' => 'Chưa thanh toán',
                        'active' => 'Đang hoạt động',
                    ];
                    $statusLabel = (int) $product->stock <= 0
                        ? 'Hết hàng'
                        : (($normalizedStatus === 'published' || $normalizedStatus === '' || $normalizedStatus === 'active')
                            ? ((int) $product->stock < 5 ? 'Sắp hết' : 'Đang bán')
                            : ($statusTranslations[$normalizedStatus] ?? ucfirst(str_replace('_', ' ', (string) $product->status))));
                    $productImage = trim((string) ($product->image ?? ''));
                    $normalizedImage = str_replace('\\', '/', $productImage);
                    $imageUrl = '';

                    if ($normalizedImage !== '') {
                        if (preg_match('/^https?:\/\//i', $normalizedImage) === 1 || str_starts_with($normalizedImage, '/')) {
                            $imageUrl = $normalizedImage;
                        } else {
                            if (str_starts_with($normalizedImage, 'public/')) {
                                $normalizedImage = substr($normalizedImage, 7);
                            }

                            if (str_starts_with($normalizedImage, 'storage/')) {
                                $imageUrl = asset($normalizedImage);
                            } else {
                                $imageUrl = asset('storage/' . ltrim($normalizedImage, '/'));
                            }
                        }
                    }

                    $avgRating = (float) ($product->avg_rating ?? 0);
                    $reviewsCount = (int) ($product->reviews_count ?? 0);
                    $ratingLabel = $reviewsCount > 0
                        ? '★ ' . number_format($avgRating, 1) . ' (' . $reviewsCount . ' đánh giá)'
                        : 'Chưa có đánh giá';
                @endphp
                <a class="product-card product-link" href="{{ route('products.show', $product->slug) }}" aria-label="Xem chi tiết {{ $product->name }}">
                    <div class="swatch {{ $accent }} {{ $product->image ? 'has-image' : '' }}">
                        @if ($imageUrl !== '')
                            <img class="product-thumb" src="{{ $imageUrl }}" alt="{{ $product->name }}" loading="lazy">
                        @else
                            <strong>⌚</strong>
                        @endif
                        <div class="badge">{{ $statusLabel }}</div>
                    </div>
                    <div class="product-body">
                        <h4>{{ $product->name }}</h4>
                        <p>{{ $product->brand?->name ?? 'Thương hiệu' }} - {{ $product->category?->name ?? 'Danh mục' }}.</p>
                        <p style="margin:6px 0 0;font-size:13px;color:#415273;font-weight:700;">{{ $ratingLabel }}</p>
                    </div>
                    <div class="product-footer">
                        <div class="price">{{ number_format($product->price, 0, ',', '.') }} VND</div>
                        <div class="pill">Kho: {{ $product->stock }}</div>
                    </div>
                </a>
            @empty
                <div class="page-panel">
                    <p class="muted-note">Không có sản phẩm phù hợp.</p>
                </div>
            @endforelse
        </div>
    @endif

    <div class="pagination">
        {{ $products->links() }}
    </div>
@endsection