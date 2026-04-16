@extends('layouts.master')

@php
    $isAdmin = (bool) ($is_admin ?? false);
    $selectedBrand = $selected_brand ?? null;
@endphp

@section('title', $isAdmin ? 'Quản lý thương hiệu' : 'Thương hiệu')
@section('subtitle', $isAdmin ? 'Quản lý danh sách thương hiệu đồng hồ' : 'Thông tin nhanh về các hãng đồng hồ đang có tại cửa hàng')

@section('header_actions')
    @if ($isAdmin)
        <a class="ghost-btn" href="{{ route('brands.create') }}">Thêm thương hiệu</a>
    @else
        <a class="ghost-btn" href="{{ route('brands.index') }}">Xem tất cả sản phẩm</a>
    @endif
@endsection

@section('content')
    @if ($isAdmin)
        <div class="summary-actions" style="margin-bottom: 12px;">
            <a class="ghost-btn" href="{{ route('brands.index') }}">Đang hiển thị</a>
            <a class="ghost-btn" href="{{ route('brands.index', ['trashed' => 1]) }}">Đã xóa mềm</a>
        </div>

        <div class="table-card">
            <x-table :headers="['Tên thương hiệu', 'Ảnh', 'Quốc gia', 'Dòng chính', 'Trạng thái', 'Số sản phẩm', 'Hành động']">
                @foreach ($brands as $brand)
                    <tr>
                        <td>{{ $brand->name }}</td>
                        <td>
                            @if ($brand->image_url !== '')
                                <img src="{{ $brand->image_url }}" alt="{{ $brand->name }}" style="width:48px;height:48px;border-radius:10px;object-fit:cover;border:1px solid rgba(36,87,245,.22);background:#fff;">
                            @else
                                <span class="pill">Chưa có ảnh</span>
                            @endif
                        </td>
                        <td>{{ $brand->country ?: '-' }}</td>
                        <td>{{ $brand->line ?: '-' }}</td>
                        <td><x-status-badge :status="$brand->status" /></td>
                        <td>{{ $brand->products_count }}</td>
                        <td>
                            <div class="admin-inline-actions">
                                @if ($brand->trashed())
                                    <form method="POST" action="{{ route('brands.restore', $brand->id) }}">
                                        @csrf
                                        <button class="ghost-btn" type="submit">Khôi phục</button>
                                    </form>
                                @else
                                    <a class="ghost-btn" href="{{ route('brands.edit', $brand) }}">Sửa</a>
                                    <form method="POST" action="{{ route('brands.destroy', $brand) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="danger-btn" type="submit">Xóa</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </x-table>
        </div>

        <div class="pagination">
            {{ $brands->links() }}
        </div>
    @else
        <div class="category-grid">
            @forelse ($brands as $brand)
                <article class="note-card">
                    <div style="margin-bottom: 12px;">
                        @if ($brand->image_url !== '')
                            <img src="{{ $brand->image_url }}" alt="{{ $brand->name }}" style="width:100%;max-width:180px;height:110px;border-radius:12px;object-fit:contain;border:1px solid rgba(36,87,245,.2);background:#fff;padding:8px;">
                        @else
                            <div style="width:100%;max-width:180px;height:110px;border-radius:12px;border:1px dashed rgba(36,87,245,.35);display:flex;align-items:center;justify-content:center;font-size:34px;font-weight:800;color:#2457f5;background:rgba(255,255,255,.7);">
                                {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($brand->name, 0, 1)) }}
                            </div>
                        @endif
                    </div>
                    <h4>{{ $brand->name }}</h4>
                    <p><strong>Quốc gia:</strong> {{ $brand->country ?: 'Đang cập nhật' }}</p>
                    <p>{{ $brand->line ?: 'Watch Collection' }}. {{ $brand->note ?: 'Thông tin thương hiệu đang được cập nhật.' }}</p>
                    <p><strong>Hiện có:</strong> {{ $brand->products_count }} mẫu thuộc thương hiệu {{ $brand->name }}</p>
                    <div class="summary-actions" style="margin-top: 12px;">
                        <a class="ghost-btn" href="{{ route('brands.index', ['brand' => $brand->slug, 'apply_filter' => 1]) }}">Lọc theo thương hiệu</a>
                    </div>
                </article>
            @empty
                <div class="page-panel">
                    <p class="muted-note">Chưa có thương hiệu phù hợp.</p>
                </div>
            @endforelse
        </div>

        <div class="pagination">
            {{ $brands->links() }}
        </div>

        @if (request()->boolean('apply_filter') && $selectedBrand)
            <div class="page-panel" style="margin-bottom: 12px;">
                <p class="muted-note" style="margin-top: 0;">Đang hiển thị sản phẩm của thương hiệu bạn chọn.</p>
                <div class="summary-actions" style="margin-top: 10px;">
                    <span class="pill">Thương hiệu: {{ $selectedBrand->name }}</span>
                    <a class="ghost-btn" href="{{ route('brands.index') }}">Xóa bộ lọc</a>
                </div>
            </div>
        @endif

        <div class="section-head" style="margin-top: 2px;">
            <div>
                <h3 style="font-size: 22px;">Sản phẩm</h3>
                <p>
                    @if (request()->boolean('apply_filter') && $selectedBrand)
                        Danh sách sản phẩm theo thương hiệu {{ $selectedBrand->name }}.
                    @else
                        Hiển thị tất cả sản phẩm như trang sản phẩm.
                    @endif
                </p>
            </div>
        </div>

        @if ($products)
            @include('products.partials.card-grid', [
                'products' => $products,
                'emptyMessage' => 'Không có sản phẩm phù hợp với bộ lọc thương hiệu.',
            ])

            <div class="pagination">
                {{ $products->links() }}
            </div>
        @endif
    @endif
@endsection
