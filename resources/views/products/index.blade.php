@php
    $isAdmin = (bool) ($is_admin ?? false);
@endphp

@extends($isAdmin ? 'layouts.master' : 'layouts.landing_master')

@php
    $selectedBrand = $selected_brand ?? null;
    $selectedCategory = $selected_category ?? null;
    $userSubtitle = 'Khám phá bộ sưu tập đồng hồ cao cấp.';
    $statusFilter = (string) request('status', '');

    if ($selectedBrand && $selectedCategory) {
        $userSubtitle = 'Sản phẩm ' . $selectedBrand->name . ' - ' . $selectedCategory->name;
    } elseif ($selectedBrand) {
        $userSubtitle = 'Thương hiệu ' . $selectedBrand->name;
    } elseif ($selectedCategory) {
        $userSubtitle = 'Danh mục ' . $selectedCategory->name;
    }
@endphp

@section('title', $isAdmin ? 'Quản lý sản phẩm' : 'Bộ sưu tập sản phẩm')
@section('subtitle', $isAdmin ? 'Quản lý danh sách đồng hồ' : $userSubtitle)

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
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Nhập tên sản phẩm hoặc mã SKU...">
                    </div>
                    <div class="form-group">
                        <label>Trạng thái</label>
                        <select name="status">
                            <option value="" @selected($statusFilter === '')>Tất cả</option>
                            <option value="published" @selected($statusFilter === 'published')>Đang bán</option>
                            <option value="draft" @selected($statusFilter === 'draft')>Bản nháp</option>
                        </select>
                    </div>
                </div>
                <div class="summary-actions"><button class="btn-primary" type="submit">Lọc</button></div>
            </form>
        </div>

        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>Ảnh</th>
                        <th>Tên sản phẩm</th>
                        <th>Thương hiệu</th>
                        <th>Danh mục</th>
                        <th>Giá</th>
                        <th>Kho</th>
                        <th>Trạng thái</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td>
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
                                @endphp
                                @if ($imageUrl)
                                    <img src="{{ $imageUrl }}" alt="{{ $product->name }}" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;">
                                @else
                                    <div style="width: 50px; height: 50px; background: #eee; display: flex; align-items: center; justify-content: center; border-radius: 4px;">⌚</div>
                                @endif
                            </td>
                            <td><strong>{{ $product->name }}</strong></td>
                            <td>{{ $product->brand?->name ?? '-' }}</td>
                            <td>{{ $product->category?->name ?? '-' }}</td>
                            <td>{{ number_format($product->price, 0, ',', '.') }} đ</td>
                            <td>{{ $product->stock }}</td>
                            <td>
                                <span class="badge {{ $product->status === 'published' ? 'is-success' : 'is-warning' }}">
                                    {{ $product->status === 'published' ? 'Đang bán' : 'Bản nháp' }}
                                </span>
                            </td>
                            <td>
                                <div class="table-actions">
                                    @if($product->trashed())
                                        <form action="{{ route('products.restore', $product->id) }}" method="POST" style="display: inline;">
                                            @csrf
                                            <button type="submit" class="btn-icon" title="Khôi phục" style="font-size: 1.2rem; background: none; border: none; cursor: pointer;">🔄</button>
                                        </form>
                                    @else
                                        <a href="{{ route('products.edit', $product) }}" class="btn-icon" title="Sửa">✏️</a>
                                        <form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('Xác nhận xóa?')" style="display: inline;">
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
                            <td colspan="8" style="text-align: center; padding: 40px; color: var(--muted);">Không có sản phẩm nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $products->links() }}
        </div>
    @else
        <div class="products-grid">
            @forelse ($products as $product)
                <x-product-card :product="$product" />
            @empty
                <p style="color: var(--muted); grid-column: 1/-1; text-align: center;">Không tìm thấy sản phẩm nào.</p>
            @endforelse
        </div>

        <div class="pagination">
            {{ $products->links() }}
        </div>
    @endif
@endsection
