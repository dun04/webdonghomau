<x-mail::message>
# 🔔 Có đơn hàng mới!

Chào Admin, hệ thống vừa ghi nhận một đơn hàng mới cần được xử lý.

**Thông tin đơn hàng:**
- **Mã đơn:** #{{ $order->order_number }}
- **Khách hàng:** {{ $order->customer->name }}
- **Số điện thoại:** {{ $order->customer->phone }}
- **Tổng tiền:** {{ number_format($order->total, 0, ',', '.') }} VND
- **Phương thức thanh toán:** {{ $order->payment_method }}

<x-mail::button :url="route('orders.show', $order->id)">
Xem và Xử lý đơn hàng
</x-mail::button>

Nếu bạn muốn thay đổi trạng thái nhanh, hãy nhấn vào nút phía trên để truy cập trang quản trị.

Cảm ơn,<br>
{{ config('app.name') }}
</x-mail::message>
