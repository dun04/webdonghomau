@extends('layouts.master')

@php
    $isAdmin = (bool) ($is_admin ?? false);
@endphp

@section('title', $isAdmin ? 'Quản lý đơn hàng' : 'Đơn hàng của tôi')
@section('subtitle', $isAdmin ? 'Quản lý đơn hàng' : 'Theo dõi trạng thái các đơn hàng theo tài khoản hiện tại')

@section('header_actions')
    @if ($isAdmin)
        <a class="ghost-btn" href="{{ route('orders.create') }}">Tạo đơn hàng</a>
    @endif
@endsection

@section('content')
    @if ($isAdmin)
        <div class="page-panel" style="margin-bottom: 12px;">
            <form method="GET" action="{{ route('orders.index') }}" class="admin-form">
                <div class="admin-form-columns">
                    <div class="form-group">
                        <label for="search">Tìm kiếm đơn hàng</label>
                        <input
                            id="search"
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Mã đơn, khách hàng, email, số điện thoại, trạng thái, sản phẩm"
                        >
                    </div>
                    <div class="form-group" style="display: flex; align-items: end; gap: 8px;">
                        <button class="ghost-btn" type="submit">Tìm</button>
                        <a class="ghost-btn" href="{{ route('orders.index') }}">Xóa lọc</a>
                    </div>
                </div>
            </form>
        </div>
    @endif

    <div class="table-card">
        <x-table :headers="['Mã đơn', 'Khách hàng', 'Tổng tiền', 'Thanh toán', 'Trạng thái', 'Sản phẩm', 'Chi tiết']">
            @foreach ($orders as $order)
                @php
                    $paymentMethod = strtolower(trim((string) ($order->payment_method ?? 'cod')));
                    $paymentLabel = $paymentMethod === 'bank_transfer' ? 'Chuyển khoản' : 'Thanh toán khi nhận hàng';
                @endphp
                <tr>
                    <td>{{ $order->order_number }}</td>
                    <td>{{ $order->customer?->name }}</td>
                    <td>{{ number_format($order->total, 0, ',', '.') }} đ</td>
                    <td>{{ $paymentLabel }}</td>
                    <td><x-status-badge :status="$order->status" /></td>
                    <td>{{ $order->items->count() }}</td>
                    <td>
                        <div class="admin-inline-actions">
                            <a class="ghost-btn" href="{{ route('orders.show', $order) }}">Xem</a>
                            @if ($isAdmin)
                                <a class="ghost-btn" href="{{ route('orders.edit', $order) }}">Sửa</a>
                            @endif
                        </div>
                    </td>
                </tr>
            @endforeach
        </x-table>
    </div>

    <div class="pagination">
        {{ $orders->links() }}
    </div>
@endsection