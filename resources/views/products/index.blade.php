@extends('layouts.master')

@php
    $isAdmin = (bool) ($is_admin ?? false);
    $selectedBrand = $selected_brand ?? null;
    $selectedCategory = $selected_category ?? null;
    $userSubtitle = 'Danh sách đồng hồ hiện có trong cửa hàng';

    if ($selectedBrand && $selectedCategory) {
        $userSubtitle = 'Sản phẩm thương hiệu ' . $selectedBrand->name . ' trong danh mục ' . $selectedCategory->name;
    } elseif ($selectedBrand) {
        $userSubtitle = 'Sản phẩm thuộc thương hiệu ' . $selectedBrand->name;
    } elseif ($selectedCategory) {
        $userSubtitle = 'Sản phẩm thuộc danh mục ' . $selectedCategory->name;
    }
@endphp

@section('title', $isAdmin ? 'Quản lý sản phẩm' : 'Sản phẩm')
@section('subtitle', $isAdmin ? 'Quản lý danh sách đồng hồ' : $userSubtitle)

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
        @if (request()->boolean('apply_filter') && ($selectedBrand || $selectedCategory))
            <div class="page-panel" style="margin-bottom: 12px;">
                <p class="muted-note" style="margin-top: 0;">Đang hiển thị theo bộ lọc bạn chọn từ trang thương hiệu hoặc danh mục.</p>
                <div class="summary-actions" style="margin-top: 10px;">
                    @if ($selectedBrand)
                        <span class="pill">Thương hiệu: {{ $selectedBrand->name }}</span>
                    @endif
                    @if ($selectedCategory)
                        <span class="pill">Danh mục: {{ $selectedCategory->name }}</span>
                    @endif
                    <a class="ghost-btn" href="{{ route('products.index') }}">Xóa bộ lọc</a>
                </div>
            </div>
        @endif

        @include('products.partials.card-grid', ['products' => $products])
    @endif

    <div class="pagination">
        {{ $products->links() }}
    </div>
@endsection