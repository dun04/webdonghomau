@extends('layouts.master')

@php
    $isAdmin = (bool) ($is_admin ?? false);
    $selectedCategory = $selected_category ?? null;
@endphp

@section('title', $isAdmin ? 'Quản lý danh mục' : 'Danh mục')
@section('subtitle', $isAdmin ? 'Quản lý danh mục đồng hồ' : 'Khám phá các danh mục sản phẩm hiện có')

@section('header_actions')
    @if ($isAdmin)
        <a class="ghost-btn" href="{{ route('categories.create') }}">Thêm danh mục</a>
    @else
        <a class="ghost-btn" href="{{ route('categories.index') }}">Xem tất cả sản phẩm</a>
    @endif
@endsection

@section('content')
    @if ($isAdmin)
        <div class="summary-actions" style="margin-bottom: 12px;">
            <a class="ghost-btn" href="{{ route('categories.index') }}">Đang hiển thị</a>
            <a class="ghost-btn" href="{{ route('categories.index', ['trashed' => 1]) }}">Đã xóa mềm</a>
        </div>

        <div class="table-card">
            <x-table :headers="['Tên danh mục', 'Trạng thái', 'Số sản phẩm', 'Hành động']">
                @foreach ($categories as $category)
                    <tr>
                        <td>{{ $category->name }}</td>
                        <td><x-status-badge :status="$category->status" /></td>
                        <td>{{ $category->products_count }}</td>
                        <td>
                            <div class="admin-inline-actions">
                                @if ($category->trashed())
                                    <form method="POST" action="{{ route('categories.restore', $category->id) }}">
                                        @csrf
                                        <button class="ghost-btn" type="submit">Khôi phục</button>
                                    </form>
                                @else
                                    <a class="ghost-btn" href="{{ route('categories.edit', $category) }}">Sửa</a>
                                    <form method="POST" action="{{ route('categories.destroy', $category) }}">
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
            {{ $categories->links() }}
        </div>
    @else
        <div class="category-grid">
            @forelse ($categories as $category)
                <article class="note-card">
                    <h4>{{ $category->name }}</h4>
                    <p>{{ $category->description ?: 'Danh mục đồng hồ chính hãng đang được cập nhật.' }}</p>
                    <p><strong>Hiện có:</strong> {{ $category->products_count }} sản phẩm</p>
                    <div class="summary-actions" style="margin-top: 12px;">
                        <a class="ghost-btn" href="{{ route('categories.index', ['category' => $category->slug, 'apply_filter' => 1]) }}">Lọc theo danh mục</a>
                    </div>
                </article>
            @empty
                <div class="page-panel">
                    <p class="muted-note">Chưa có danh mục phù hợp.</p>
                </div>
            @endforelse
        </div>

        <div class="pagination">
            {{ $categories->links() }}
        </div>

        @if (request()->boolean('apply_filter') && $selectedCategory)
            <div class="page-panel" style="margin-bottom: 12px;">
                <p class="muted-note" style="margin-top: 0;">Đang hiển thị sản phẩm của danh mục bạn chọn.</p>
                <div class="summary-actions" style="margin-top: 10px;">
                    <span class="pill">Danh mục: {{ $selectedCategory->name }}</span>
                    <a class="ghost-btn" href="{{ route('categories.index') }}">Xóa bộ lọc</a>
                </div>
            </div>
        @endif

        <div class="section-head" style="margin-top: 2px;">
            <div>
                <h3 style="font-size: 22px;">Sản phẩm</h3>
                <p>
                    @if (request()->boolean('apply_filter') && $selectedCategory)
                        Danh sách sản phẩm theo danh mục {{ $selectedCategory->name }}.
                    @else
                        Hiển thị tất cả sản phẩm như trang sản phẩm.
                    @endif
                </p>
            </div>
        </div>

        @if ($products)
            @include('products.partials.card-grid', [
                'products' => $products,
                'emptyMessage' => 'Không có sản phẩm phù hợp với bộ lọc danh mục.',
            ])

            <div class="pagination">
                {{ $products->links() }}
            </div>
        @endif
    @endif
@endsection