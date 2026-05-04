@php
    $isAdmin = (bool) ($is_admin ?? false);
@endphp

@extends($isAdmin ? 'layouts.master' : 'layouts.landing_master')

@section('title', $isAdmin ? 'Quản lý danh mục' : 'Danh mục sản phẩm')
@section('subtitle', $isAdmin ? 'Quản lý phân loại đồng hồ' : 'Tìm kiếm đồng hồ theo phong cách và nhu cầu.')

@section('content')
    @if ($isAdmin)
        <div class="page-panel">
            <div class="summary-actions" style="margin-bottom: 14px;">
                <a class="ghost-btn" href="{{ route('categories.index') }}">Tất cả</a>
                <a class="ghost-btn" href="{{ route('categories.index', ['trashed' => 1]) }}">Đã xóa mềm</a>
            </div>
        </div>

        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>Ảnh</th>
                        <th>Tên danh mục</th>
                        <th>Số sản phẩm</th>
                        <th>Trạng thái</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td>
                                @php
                                    $catImage = trim((string) ($category->image ?? ''));
                                    $normalizedCatImage = str_replace('\\', '/', $catImage);
                                    $catImageUrl = '';
                                    if ($normalizedCatImage !== '') {
                                        if (preg_match('/^https?:\/\//i', $normalizedCatImage) === 1 || str_starts_with($normalizedCatImage, '/')) {
                                            $catImageUrl = $normalizedCatImage;
                                        } else {
                                            $catImageUrl = asset('storage/' . ltrim(str_replace('public/', '', $normalizedCatImage), '/'));
                                        }
                                    }
                                @endphp
                                @if ($catImageUrl)
                                    <img src="{{ $catImageUrl }}" alt="{{ $category->name }}" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;">
                                @else
                                    <div style="width: 50px; height: 50px; background: #eee; display: flex; align-items: center; justify-content: center; border-radius: 4px;">📁</div>
                                @endif
                            </td>
                            <td><strong>{{ $category->name }}</strong></td>
                            <td>{{ $category->products_count }} sản phẩm</td>
                            <td>
                                <span class="badge {{ $category->status === 'published' ? 'is-success' : 'is-warning' }}">
                                    {{ $category->status === 'published' ? 'Hiển thị' : 'Ẩn' }}
                                </span>
                            </td>
                            <td>
                                <div class="table-actions">
                                    @if($category->trashed())
                                        <form action="{{ route('categories.restore', $category->id) }}" method="POST" style="display: inline;">
                                            @csrf
                                            <button type="submit" class="btn-icon" title="Khôi phục" style="font-size: 1.2rem; background: none; border: none; cursor: pointer;">🔄</button>
                                        </form>
                                    @else
                                        <a href="{{ route('categories.edit', $category) }}" class="btn-icon" title="Sửa">✏️</a>
                                        <form action="{{ route('categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Xác nhận xóa?')" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-icon is-danger" title="Xóa">🗑️</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 40px; color: var(--muted);">Không có danh mục nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $categories->links() }}
        </div>
    @else
        <div class="generic-grid">
            @forelse ($categories as $category)
                @php
                    $catImage = trim((string) ($category->image ?? ''));
                    $normalizedCatImage = str_replace('\\', '/', $catImage);
                    $catImageUrl = '';
                    if ($normalizedCatImage !== '') {
                        if (preg_match('/^https?:\/\//i', $normalizedCatImage) === 1 || str_starts_with($normalizedCatImage, '/')) {
                            $catImageUrl = $normalizedCatImage;
                        } else {
                            $catImageUrl = asset('storage/' . ltrim(str_replace('public/', '', $normalizedCatImage), '/'));
                        }
                    }
                @endphp
                <a href="{{ route('categories.index', ['category' => $category->slug, 'apply_filter' => 1]) }}" class="item-card">
                    @if($catImageUrl)
                        <img src="{{ $catImageUrl }}" alt="{{ $category->name }}">
                    @else
                        <div style="font-size: 30px; margin-bottom: 10px;">📁</div>
                    @endif
                    <span class="item-name">{{ $category->name }}</span>
                </a>
            @empty
                <p style="color: var(--muted); grid-column: 1/-1; text-align: center;">Chưa có dữ liệu danh mục.</p>
            @endforelse
        </div>

        <div class="pagination">
            {{ $categories->links() }}
        </div>

        @if (request()->boolean('apply_filter') && isset($selected_category))
             <div style="margin-top: 60px; border-top: 1px solid var(--line); padding-top: 60px;">
                @php
                    $catBanner = trim((string) ($selected_category->banner ?? ''));
                    $normalizedBanner = str_replace('\\', '/', $catBanner);
                    $bannerUrl = '';
                    if ($normalizedBanner !== '') {
                        if (preg_match('/^https?:\/\//i', $normalizedBanner) === 1 || str_starts_with($normalizedBanner, '/')) {
                            $bannerUrl = $normalizedBanner;
                        } else {
                            $bannerUrl = asset('storage/' . ltrim(str_replace('public/', '', $normalizedBanner), '/'));
                        }
                    }
                @endphp

                @if($bannerUrl)
                    <div class="category-banner" style="margin-bottom: 40px; border-radius: 8px; overflow: hidden; height: 300px;">
                        <img src="{{ $bannerUrl }}" alt="{{ $selected_category->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                @endif

                <h3 style="font-family: 'Space Grotesk', sans-serif; font-size: 32px; margin-bottom: 30px;">Sản phẩm thuộc {{ $selected_category->name }}</h3>
                <div class="products-grid">
                    @foreach ($products as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>
                <div class="pagination" style="margin-top: 40px;">
                    {{ $products->appends(['apply_filter' => 1, 'category' => $selected_category->slug])->links() }}
                </div>
             </div>
        @endif
    @endif
@endsection
