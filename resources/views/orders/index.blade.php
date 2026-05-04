@php
    $isAdmin = (bool) ($is_admin ?? false);
@endphp

@extends($isAdmin ? 'layouts.master' : 'layouts.landing_master')

@section('title', $isAdmin ? 'Quản lý đơn hàng' : 'Đơn hàng của tôi')
@section('subtitle', $isAdmin ? 'Quản lý đơn hàng' : 'Theo dõi trạng thái các đơn hàng theo tài khoản hiện tại')

@section('content')
<style>
    .orders-container {
        width: 100%;
        max-width: 1200px;
        margin: 0 auto;
    }
    .orders-container.is-admin {
        max-width: none;
    }
    .orders-toolbar {
        margin-bottom: 30px;
    }
    .orders-search-form {
        display: flex;
        gap: 10px;
        align-items: stretch;
        width: min(100%, 780px);
    }
    .orders-search-input {
        flex: 1 1 auto;
        min-height: 44px;
        padding: 10px 16px;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid var(--line);
        color: #fff;
        border-radius: 10px;
        outline: none;
        transition: all 0.2s ease;
    }
    .orders-search-input:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(212, 166, 63, 0.2);
        background: rgba(255, 255, 255, 0.08);
    }
    .orders-search-submit {
        min-width: 120px;
        white-space: nowrap;
    }
    .order-card {
        background: var(--panel-solid);
        border: 1px solid var(--line);
        margin-bottom: 20px;
        transition: all 0.3s ease;
    }
    .order-card:hover {
        border-color: var(--primary);
    }
    .order-header {
        padding: 20px 25px;
        border-bottom: 1px solid var(--line);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .order-number {
        font-family: 'Space Grotesk', sans-serif;
        font-weight: 700;
        font-size: 18px;
        color: var(--primary);
    }
    .order-date {
        font-size: 13px;
        color: var(--muted);
    }
    .order-body {
        padding: 25px;
    }
    .order-info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 20px;
    }
    .orders-container.is-admin .order-info-grid {
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 18px 24px;
    }
    .info-item label {
        display: block;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        color: var(--muted);
        margin-bottom: 5px;
    }
    .info-item span {
        font-size: 15px;
        font-weight: 600;
    }
    .order-actions {
        padding: 15px 25px;
        background: rgba(255,255,255,0.02);
        display: flex;
        justify-content: flex-end;
        gap: 15px;
    }
    .btn-view {
        background: transparent;
        border: 1px solid var(--primary);
        color: var(--primary);
        padding: 8px 20px;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        transition: all 0.3s;
    }
    .btn-view:hover {
        background: var(--primary);
        color: #000;
    }
    .status-pill {
        padding: 4px 12px;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        border-radius: 2px;
    }
    /* Status Colors */
    .status-pending { background: rgba(255, 193, 7, 0.1); color: #ffc107; border: 1px solid rgba(255, 193, 7, 0.3); }
    .status-processing { background: rgba(0, 123, 255, 0.1); color: #007bff; border: 1px solid rgba(0, 123, 255, 0.3); }
    .status-shipped { background: rgba(23, 162, 184, 0.1); color: #17a2b8; border: 1px solid rgba(23, 162, 184, 0.3); }
    .status-completed { background: rgba(40, 167, 69, 0.1); color: #28a745; border: 1px solid rgba(40, 167, 69, 0.3); }
    .status-cancelled { background: rgba(220, 53, 69, 0.1); color: #dc3545; border: 1px solid rgba(220, 53, 69, 0.3); }

    @media (max-width: 1200px) {
        .orders-container.is-admin .order-info-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 720px) {
        .orders-search-form {
            width: 100%;
            flex-direction: column;
        }

        .orders-search-submit {
            width: 100%;
        }

        .orders-container.is-admin .order-info-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="orders-container {{ $isAdmin ? 'is-admin' : '' }}">
    @if ($isAdmin)
        <div class="orders-toolbar">
             <form method="GET" action="{{ route('orders.index') }}" class="orders-search-form">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Tìm kiếm đơn hàng..." class="orders-search-input">
                <button type="submit" class="btn-view orders-search-submit">Tìm kiếm</button>
            </form>
        </div>
    @endif

    @foreach ($orders as $order)
        @php
            $paymentMethod = strtolower(trim((string) ($order->payment_method ?? 'cod')));
            $paymentLabel = $paymentMethod === 'bank_transfer' ? 'Chuyển khoản' : 'Thanh toán khi nhận hàng';
        @endphp
        <div class="order-card">
            <div class="order-header">
                <div>
                    <span class="order-number">#{{ $order->order_number }}</span>
                    <span class="order-date" style="margin-left: 15px;">{{ $order->created_at->format('d/m/Y H:i') }}</span>
                </div>
                <span class="status-pill status-{{ strtolower($order->status) }}">
                    @switch(strtolower($order->status))
                        @case('pending') Chờ xử lý @break
                        @case('processing') Đang xử lý @break
                        @case('shipped') Đang giao @break
                        @case('completed') Hoàn tất @break
                        @case('cancelled') Đã hủy @break
                        @default {{ $order->status }}
                    @endswitch
                </span>
            </div>
            <div class="order-body">
                <div class="order-info-grid">
                    <div class="info-item">
                        <label>Khách hàng</label>
                        <span>{{ $order->customer?->name ?? 'N/A' }}</span>
                    </div>
                    <div class="info-item">
                        <label>Tổng thanh toán</label>
                        <span style="color: var(--primary);">{{ number_format($order->total, 0, ',', '.') }} đ</span>
                    </div>
                    <div class="info-item">
                        <label>Hình thức</label>
                        <span>{{ $paymentLabel }}</span>
                    </div>
                    <div class="info-item">
                        <label>Sản phẩm</label>
                        <span>{{ $order->items->count() }} mặt hàng</span>
                    </div>
                </div>
            </div>
            <div class="order-actions">
                <a href="{{ route('orders.show', $order) }}" class="btn-view">Chi tiết đơn hàng</a>
                @if ($isAdmin)
                    <a href="{{ route('orders.edit', $order) }}" class="btn-view">Chỉnh sửa</a>
                @endif
            </div>
        </div>
    @endforeach

    <div class="pagination">
        {{ $orders->links() }}
    </div>
</div>
@endsection
