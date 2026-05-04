@php
    $isAdmin = (bool) ($is_admin ?? false);
@endphp

@extends($isAdmin ? 'layouts.master' : 'layouts.landing_master')

@section('title', 'Chi tiết đơn hàng')
@section('subtitle', $order->order_number)

@section('content')
@php
    $paymentMethod = strtolower(trim((string) ($order->payment_method ?? 'cod')));
    $paymentLabel = $paymentMethod === 'bank_transfer' ? 'Chuyển khoản ngân hàng' : 'Thanh toán khi nhận hàng';
    $orderStatus = strtolower(trim((string) $order->status));
@endphp

<style>
    .order-detail-container {
        max-width: 1200px;
        margin: 0 auto;
    }
    .status-banner {
        background: var(--panel-solid);
        border: 1px solid var(--line);
        padding: 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
    }
    .status-text h3 {
        font-family: 'Space Grotesk', sans-serif;
        font-size: 24px;
        color: var(--primary);
        margin-bottom: 5px;
    }
    .status-text p {
        color: var(--muted);
        font-size: 14px;
    }
    .info-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-bottom: 30px;
    }
    .info-box {
        background: var(--panel-solid);
        border: 1px solid var(--line);
        padding: 25px;
    }
    .info-box h4 {
        font-family: 'Space Grotesk', sans-serif;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        color: var(--primary);
        margin-bottom: 15px;
        border-bottom: 1px solid var(--line);
        padding-bottom: 10px;
    }
    .info-box p {
        font-size: 14px;
        margin-bottom: 8px;
        color: #ddd;
    }
    .order-items-table {
        width: 100%;
        border-collapse: collapse;
        background: var(--panel-solid);
        border: 1px solid var(--line);
    }
    .order-items-table th {
        background: rgba(255,255,255,0.03);
        padding: 15px 20px;
        text-align: left;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        color: var(--muted);
        border-bottom: 1px solid var(--line);
    }
    .order-items-table td {
        padding: 20px;
        border-bottom: 1px solid var(--line);
        vertical-align: middle;
    }
    .item-product {
        display: flex;
        align-items: center;
        gap: 15px;
    }
    .item-product img {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border: 1px solid var(--line);
    }
    .item-name {
        font-weight: 700;
        color: #fff;
    }
    .total-section {
        margin-top: 30px;
        padding: 30px;
        background: var(--panel-solid);
        border: 1px solid var(--line);
        text-align: right;
    }
    .total-row {
        display: flex;
        justify-content: flex-end;
        gap: 50px;
        margin-bottom: 10px;
    }
    .total-label { color: var(--muted); }
    .total-value { font-weight: 700; min-width: 150px; }
    .grand-total {
        font-size: 24px;
        color: var(--primary);
        font-family: 'Space Grotesk', sans-serif;
    }
    .btn-action {
        background: transparent;
        border: 1px solid var(--line);
        color: #fff;
        padding: 12px 25px;
        font-size: 13px;
        font-weight: 700;
        text-transform: uppercase;
        cursor: pointer;
        transition: all 0.3s;
    }
    .btn-action:hover {
        border-color: #fff;
        background: rgba(255,255,255,0.05);
    }
    .btn-cancel {
        border-color: #ff4d4f;
        color: #ff4d4f;
    }
    .btn-cancel:hover {
        background: rgba(255, 77, 79, 0.1);
        border-color: #ff4d4f;
    }
    .review-form {
        display: flex;
        flex-direction: column;
        gap: 10px;
        min-width: 250px;
    }
    .review-form select, .review-form textarea {
        background: rgba(0,0,0,0.2);
        border: 1px solid var(--line);
        color: #fff;
        padding: 8px;
        border-radius: 2px;
    }
    .btn-review {
        background: var(--primary);
        color: #000;
        border: none;
        padding: 8px;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 11px;
    }
</style>

<div class="order-detail-container">
    <div class="status-banner">
        <div class="status-text">
            <h3>Trạng thái:
                @switch($orderStatus)
                    @case('pending') Chờ xử lý @break
                    @case('processing') Đang xử lý @break
                    @case('shipped') Đang giao @break
                    @case('completed') Hoàn tất @break
                    @case('cancelled') Đã hủy @break
                    @default {{ $order->status }}
                @endswitch
            </h3>
            <p>Mã đơn hàng: {{ $order->order_number }} | Ngày đặt: {{ $order->created_at->format('d/m/Y H:i') }}</p>
        </div>
        <div style="display: flex; gap: 15px;">
            @if (!$isAdmin && in_array($orderStatus, ['pending', 'processing']))
                <form action="{{ route('orders.cancel', $order) }}" method="POST" onsubmit="return confirm('Hủy đơn hàng này?')">
                    @csrf
                    <button type="submit" class="btn-action btn-cancel">Hủy đơn hàng</button>
                </form>
            @endif
            <a href="{{ route('orders.index') }}" class="btn-action">Quay lại</a>
        </div>
    </div>

    <div class="info-grid">
        <div class="info-box">
            <h4>Khách hàng</h4>
            <p><strong>{{ $order->customer?->name }}</strong></p>
            <p>{{ $order->customer?->email }}</p>
            <p>{{ $order->customer?->phone }}</p>
        </div>
        <div class="info-box">
            <h4>Địa chỉ nhận hàng</h4>
            <p>{{ $order->shipping_street }}</p>
            <p>{{ $order->shipping_ward }}, {{ $order->shipping_city }}</p>
            @if($order->shipping_note)
                <p style="font-style: italic; color: var(--muted);">"{{ $order->shipping_note }}"</p>
            @endif
        </div>
        <div class="info-box">
            <h4>Thanh toán</h4>
            <p>Phương thức: {{ $paymentLabel }}</p>
            <p>Trạng thái: <span style="color: var(--primary);">
                @if($order->payment_status === 'paid' || $orderStatus === 'completed' || $orderStatus === 'processing' || $orderStatus === 'shipped')
                    Đã thanh toán
                @else
                    Chờ thanh toán
                @endif
            </span></p>
        </div>
    </div>

    <table class="order-items-table">
        <thead>
            <tr>
                <th>Sản phẩm</th>
                <th>Đơn giá</th>
                <th>Số lượng</th>
                <th>Thành tiền</th>
                @if($orderStatus === 'completed') <th>Đánh giá</th> @endif
            </tr>
        </thead>
        <tbody>
            @foreach ($order->items as $item)
            <tr>
                <td>
                    <div class="item-product">
                        @php
                            $img = $item->product?->image;
                            $url = $img ? (str_starts_with($img, 'http') ? $img : asset('storage/'.$img)) : asset('images/no-image.png');
                        @endphp
                        <img src="{{ $url }}" alt="">
                        <span class="item-name">{{ $item->product?->name }}</span>
                    </div>
                </td>
                <td>{{ number_format($item->unit_price, 0, ',', '.') }} đ</td>
                <td>{{ $item->quantity }}</td>
                <td style="font-weight: 700;">{{ number_format($item->total_price, 0, ',', '.') }} đ</td>
                @if($orderStatus === 'completed')
                <td>
                    @if($item->review)
                        <div style="color: var(--primary);">{{ str_repeat('★', $item->review->rating) }}</div>
                        <div style="font-size: 12px; color: var(--muted);">{{ $item->review->comment }}</div>
                    @elseif(!$isAdmin)
                        <form method="POST" action="{{ route('orders.items.review', [$order, $item]) }}" class="review-form">
                            @csrf
                            <select name="rating">
                                <option value="5">5 Sao</option>
                                <option value="4">4 Sao</option>
                                <option value="3">3 Sao</option>
                                <option value="2">2 Sao</option>
                                <option value="1">1 Sao</option>
                            </select>
                            <textarea name="comment" rows="2" placeholder="Cảm nhận của bạn..."></textarea>
                            <button type="submit" class="btn-review">Gửi đánh giá</button>
                        </form>
                    @endif
                </td>
                @endif
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total-section">
        <div class="total-row">
            <span class="total-label">Tổng tiền hàng:</span>
            <span class="total-value">{{ number_format($order->total, 0, ',', '.') }} đ</span>
        </div>
        <div class="total-row">
            <span class="total-label">Phí vận chuyển:</span>
            <span class="total-value">0 đ</span>
        </div>
        <div class="total-row" style="margin-top: 15px; padding-top: 15px; border-top: 1px solid var(--line);">
            <span class="total-label grand-total">Tổng thanh toán:</span>
            <span class="total-value grand-total">{{ number_format($order->total, 0, ',', '.') }} đ</span>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const initialStatus = '{{ $order->status }}';
        const initialPaymentStatus = '{{ $order->payment_status }}';

        // Tự động cập nhật trang khi có thay đổi từ Admin
        function syncOrderStatus() {
            fetch('{{ route('orders.check-status', $order) }}')
                .then(response => response.json())
                .then(data => {
                    // Nếu trạng thái hoặc thanh toán thay đổi, làm mới trang ngay lập tức
                    if (data.status !== initialStatus || data.payment_status !== initialPaymentStatus) {
                        window.location.reload();
                    }
                })
                .catch(err => console.error('Sync error:', err));
        }

        // Kiểm tra mỗi 3 giây để đảm bảo độ nhạy cao nhất
        setInterval(syncOrderStatus, 3000);
    });
</script>
@endsection
