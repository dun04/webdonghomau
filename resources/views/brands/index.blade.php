@php
    $isAdmin = (bool) ($is_admin ?? false);
@endphp

@extends($isAdmin ? 'layouts.master' : 'layouts.landing_master')

@section('title', $isAdmin ? 'Quản lý thương hiệu' : 'Thương hiệu đối tác')
@section('subtitle', $isAdmin ? 'Quản lý thương hiệu đồng hồ' : 'Những tên tuổi hàng đầu trong ngành chế tác đồng hồ.')

@section('content')
    @if ($isAdmin)
        <div class="page-panel">
            <div class="summary-actions" style="margin-bottom: 14px;">
                <a class="ghost-btn" href="{{ route('brands.index') }}">Tất cả</a>
                <a class="ghost-btn" href="{{ route('brands.index', ['trashed' => 1]) }}">Đã xóa mềm</a>
            </div>
        </div>

        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>Ảnh</th>
                        <th>Tên thương hiệu</th>
                        <th>Số sản phẩm</th>
                        <th>Trạng thái</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($brands as $brand)
                        <tr>
                            <td>
                                @php
                                    $brandImage = trim((string) ($brand->image ?? ''));
                                    $normalizedBrandImage = str_replace('\\', '/', $brandImage);
                                    $brandImageUrl = '';
                                    if ($normalizedBrandImage !== '') {
                                        if (preg_match('/^https?:\/\//i', $normalizedBrandImage) === 1 || str_starts_with($normalizedBrandImage, '/')) {
                                            $brandImageUrl = $normalizedBrandImage;
                                        } else {
                                            $brandImageUrl = asset('storage/' . ltrim(str_replace('public/', '', $normalizedBrandImage), '/'));
                                        }
                                    }
                                @endphp
                                @if ($brandImageUrl)
                                    <img src="{{ $brandImageUrl }}" alt="{{ $brand->name }}" style="width: 50px; height: 50px; object-fit: contain; border-radius: 4px;">
                                @else
                                    <div style="width: 50px; height: 50px; background: #eee; display: flex; align-items: center; justify-content: center; border-radius: 4px;">🏷️</div>
                                @endif
                            </td>
                            <td><strong>{{ $brand->name }}</strong></td>
                            <td>{{ $brand->products_count }} sản phẩm</td>
                            <td>
                                <span class="badge {{ $brand->status === 'published' ? 'is-success' : 'is-warning' }}">
                                    {{ $brand->status === 'published' ? 'Hiển thị' : 'Ẩn' }}
                                </span>
                            </td>
                            <td>
                                <div class="table-actions">
                                    @if($brand->trashed())
                                        <form action="{{ route('brands.restore', $brand->id) }}" method="POST" style="display: inline;">
                                            @csrf
                                            <button type="submit" class="btn-icon" title="Khôi phục" style="font-size: 1.2rem; background: none; border: none; cursor: pointer;">🔄</button>
                                        </form>
                                    @else
                                        <a href="{{ route('brands.edit', $brand) }}" class="btn-icon" title="Sửa">✏️</a>
                                        <form action="{{ route('brands.destroy', $brand) }}" method="POST" onsubmit="return confirm('Xác nhận xóa?')" style="display: inline;">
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
                            <td colspan="5" style="text-align: center; padding: 40px; color: var(--muted);">Không có thương hiệu nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $brands->links() }}
        </div>
    @else
        <div class="generic-grid">
            @forelse ($brands as $brand)
                @php
                    $brandImage = trim((string) ($brand->image ?? ''));
                    $normalizedBrandImage = str_replace('\\', '/', $brandImage);
                    $brandImageUrl = '';
                    if ($normalizedBrandImage !== '') {
                        if (preg_match('/^https?:\/\//i', $normalizedBrandImage) === 1 || str_starts_with($normalizedBrandImage, '/')) {
                            $brandImageUrl = $normalizedBrandImage;
                        } else {
                            $brandImageUrl = asset('storage/' . ltrim(str_replace('public/', '', $normalizedBrandImage), '/'));
                        }
                    }
                @endphp
                <a href="{{ route('brands.index', ['brand' => $brand->slug, 'apply_filter' => 1]) }}" class="item-card">
                    @if ($brandImageUrl)
                        <img src="{{ $brandImageUrl }}" alt="{{ $brand->name }}">
                    @else
                        <div style="font-size: 30px; margin-bottom: 10px;">🏷️</div>
                    @endif
                    <span class="item-name">{{ $brand->name }}</span>
                </a>
            @empty
                <p style="color: var(--muted); grid-column: 1/-1; text-align: center;">Chưa có dữ liệu thương hiệu.</p>
            @endforelse
        </div>

        <div class="pagination">
            {{ $brands->links() }}
        </div>

        @if (request()->boolean('apply_filter') && isset($selected_brand))
             <div style="margin-top: 60px; border-top: 1px solid var(--line); padding-top: 60px;">
                <h3 style="font-family: 'Space Grotesk', sans-serif; font-size: 32px; margin-bottom: 30px;">Sản phẩm từ {{ $selected_brand->name }}</h3>
                <div class="products-grid">
                    @foreach ($products as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>
                <div class="pagination" style="margin-top: 40px;">
                    {{ $products->appends(['apply_filter' => 1, 'brand' => $selected_brand->slug])->links() }}
                </div>
             </div>
        @endif
    @endif
@endsection
