@extends('layouts.master')

@php
    $isAdmin = (bool) ($is_admin ?? false);
@endphp

@section('title', $isAdmin ? 'Quản lý danh mục' : 'Danh mục')
@section('subtitle', $isAdmin ? 'Quản lý danh mục đồng hồ' : 'Khám phá các danh mục sản phẩm hiện có')

@section('header_actions')
    @if ($isAdmin)
        <a class="ghost-btn" href="{{ route('categories.create') }}">Thêm danh mục</a>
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
    @else
        <div class="category-grid">
            @forelse ($categories as $category)
                <article class="note-card">
                    <h4>{{ $category->name }}</h4>
                    <p>{{ $category->description ?: 'Danh mục đồng hồ chính hãng đang được cập nhật.' }}</p>
                    <p><strong>Sản phẩm:</strong> {{ $category->products_count }}</p>
                </article>
            @empty
                <div class="page-panel">
                    <p class="muted-note">Chưa có danh mục phù hợp.</p>
                </div>
            @endforelse
        </div>
    @endif

    <div class="pagination">
        {{ $categories->links() }}
    </div>
@endsection