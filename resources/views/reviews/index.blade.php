@extends('layouts.master')

@section('title', 'Quản lý đánh giá')
@section('subtitle', 'Theo dõi và quản lý đánh giá sản phẩm từ khách hàng')

@section('header_actions')
    <a class="ghost-btn" href="{{ route('products.index') }}">Xem sản phẩm</a>
@endsection

@section('content')
    <div class="page-panel">
        <form method="GET" action="{{ route('reviews.index') }}" class="admin-form">
            <div class="admin-form-columns">
                <div class="form-group">
                    <label>Tìm kiếm</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Nội dung, sản phẩm, khách hàng, mã đơn">
                </div>
                <div class="form-group">
                    <label>Số sao</label>
                    <select name="rating">
                        <option value="">Tất cả</option>
                        @for ($i = 5; $i >= 1; $i--)
                            <option value="{{ $i }}" @selected((string) request('rating') === (string) $i)>{{ $i }} sao</option>
                        @endfor
                    </select>
                </div>
            </div>

            <div class="summary-actions">
                <button class="ghost-btn" type="submit">Lọc dữ liệu</button>
            </div>
        </form>
    </div>

    <div class="table-card">
        <x-table :headers="['Đơn hàng', 'Sản phẩm', 'Khách hàng', 'Đánh giá', 'Nội dung', 'Ngày tạo', 'Hành động']">
            @forelse ($reviews as $review)
                <tr>
                    <td>{{ $review->order?->order_number ?? '-' }}</td>
                    <td>{{ $review->product?->name ?? '-' }}</td>
                    <td>{{ $review->customer?->name ?? ($review->customer?->email ?? '-') }}</td>
                    <td>
                        <span style="color:#d4a63f;font-weight:700;">{{ str_repeat('★', max(1, min(5, (int) $review->rating))) }}</span>
                    </td>
                    <td>{{ trim((string) $review->comment) !== '' ? $review->comment : '-' }}</td>
                    <td>{{ optional($review->created_at)->format('d/m/Y H:i') }}</td>
                    <td>
                        <form method="POST" action="{{ route('reviews.destroy', $review) }}" onsubmit="return confirm('Bạn có chắc muốn xóa đánh giá này?');">
                            @csrf
                            @method('DELETE')
                            <button class="danger-btn" type="submit">Xóa</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Chưa có đánh giá nào.</td>
                </tr>
            @endforelse
        </x-table>
    </div>

    <div class="pagination">
        {{ $reviews->links() }}
    </div>
@endsection
