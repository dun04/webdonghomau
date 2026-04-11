@extends('layouts.master')

@php
    $isAdmin = (bool) ($is_admin ?? false);
@endphp

@section('title', $isAdmin ? 'Quản lý thương hiệu' : 'Thương hiệu')
@section('subtitle', $isAdmin ? 'Quản lý danh sách thương hiệu đồng hồ' : 'Thông tin nhanh về các hãng đồng hồ đang có tại cửa hàng')

@section('header_actions')
    @if ($isAdmin)
        <a class="ghost-btn" href="{{ route('brands.create') }}">Thêm thương hiệu</a>
    @else
        <a class="ghost-btn" href="{{ route('products.index') }}">Xem sản phẩm</a>
    @endif
@endsection

@section('content')
    @if ($isAdmin)
        <div class="summary-actions" style="margin-bottom: 12px;">
            <a class="ghost-btn" href="{{ route('brands.index') }}">Đang hiển thị</a>
            <a class="ghost-btn" href="{{ route('brands.index', ['trashed' => 1]) }}">Đã xóa mềm</a>
        </div>

        <div class="table-card">
            <x-table :headers="['Tên thương hiệu', 'Quốc gia', 'Dòng chính', 'Trạng thái', 'Số sản phẩm', 'Hành động']">
                @foreach ($brands as $brand)
                    <tr>
                        <td>{{ $brand->name }}</td>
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
    @else
        <div class="category-grid">
            @forelse ($brands as $brand)
                <div class="note-card">
                    <h4>{{ $brand->name }}</h4>
                    <p><strong>Quốc gia:</strong> {{ $brand->country ?: 'Đang cập nhật' }}</p>
                    <p>{{ $brand->line ?: 'Watch Collection' }}. {{ $brand->note ?: 'Thông tin thương hiệu đang được cập nhật.' }}</p>
                </div>
            @empty
                <div class="page-panel">
                    <p class="muted-note">Chưa có thương hiệu phù hợp.</p>
                </div>
            @endforelse
        </div>
    @endif

    <div class="pagination">
        {{ $brands->links() }}
    </div>
@endsection
