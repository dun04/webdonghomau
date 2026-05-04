@extends('layouts.master')

@section('title', 'Sửa đơn hàng')
@section('subtitle', $order->order_number)

@section('header_actions')
    <a class="ghost-btn" href="{{ route('orders.index') }}">Quay lại danh sách</a>
@endsection

@section('content')
    <div class="page-panel">
        <form method="POST" action="{{ route('orders.update', $order) }}" class="admin-form">
            @csrf
            @method('PUT')

            <div class="admin-form-columns">
                <x-form-input label="Tên khách hàng" name="customer_name" :value="$order->customer?->name" />
                <x-form-input label="Email khách hàng" name="customer_email" type="email" :value="$order->customer?->email" />
                <x-form-input label="Số điện thoại" name="customer_phone" :value="$order->customer?->phone" />
                <x-form-input label="Phí vận chuyển" name="shipping_fee" type="number" step="1000" min="0" :value="(string) ((float) $order->shipping_fee)" />
                <div class="form-group">
                    <label for="status">Trạng thái</label>
                    <select id="status" name="status">
                        @foreach ([
                            'pending' => 'Chờ xử lý',
                            'processing' => 'Đang xử lý',
                            'shipping' => 'Đang giao hàng',
                            'completed' => 'Hoàn thành',
                            'cancelled' => 'Đã hủy'
                        ] as $value => $label)
                            <option value="{{ $value }}" @selected(old('status', $order->status) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('status')
                        <div class="alert alert-danger" style="margin-top:10px;">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="admin-grid" style="margin-top: 4px;">
                <article class="page-panel">
                    <h4 class="admin-panel-title">Tạm tính</h4>
                    <p class="muted-note">{{ number_format((float) $order->subtotal, 0, ',', '.') }} đ</p>
                </article>
                <article class="page-panel">
                    <h4 class="admin-panel-title">Tổng hiện tại</h4>
                    <p class="muted-note">{{ number_format((float) $order->total, 0, ',', '.') }} đ</p>
                </article>
            </div>

            <div class="summary-actions">
                <button class="ghost-btn" type="submit">Cập nhật đơn hàng</button>
            </div>
        </form>
    </div>
@endsection