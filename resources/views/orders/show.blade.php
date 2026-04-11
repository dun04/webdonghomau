@extends('layouts.master')

@section('title', 'Chi tiết đơn hàng')
@section('subtitle', $order->order_number)

@section('header_actions')
    <a class="ghost-btn" href="{{ route('orders.index') }}">Quay lại danh sách</a>
@endsection

@section('content')
    @php
        $isAdmin = (bool) ($is_admin ?? false);
        $paymentMethod = strtolower(trim((string) ($order->payment_method ?? 'cod')));
        $paymentLabel = $paymentMethod === 'bank_transfer' ? 'Chuyển khoản ngân hàng' : 'Thanh toán khi nhận hàng';

        $shippingMethod = strtolower(trim((string) ($order->shipping_method ?? 'delivery')));
        $shippingLabel = $shippingMethod === 'pickup' ? 'Nhận hàng tại cửa hàng' : 'Giao hàng tận nơi';

        $shippingCityMap = [
            'ha_noi' => 'Hà Nội',
            'ho_chi_minh' => 'Thành phố Hồ Chí Minh',
            'da_nang' => 'Đà Nẵng',
        ];

        $shippingCityCode = strtolower(trim((string) ($order->shipping_city ?? '')));
        $shippingCityLabel = $shippingCityMap[$shippingCityCode] ?? trim((string) ($order->shipping_city ?? ''));
        $shippingAddress = trim(implode(', ', array_filter([
            trim((string) ($order->shipping_street ?? '')),
            trim((string) ($order->shipping_ward ?? '')),
            $shippingCityLabel,
        ], static fn (string $value): bool => $value !== '')));

        $otherReceiverName = trim((string) ($order->other_receiver_name ?? ''));
        $otherReceiverPhone = trim((string) ($order->other_receiver_phone ?? ''));
        $otherReceiverSalutation = strtolower(trim((string) ($order->other_receiver_salutation ?? '')));
        $otherReceiverPrefix = $otherReceiverSalutation === 'chi' ? 'Chị' : ($otherReceiverSalutation === 'anh' ? 'Anh' : '');
        $orderStatus = strtolower(trim((string) $order->status));
    @endphp

    <div class="admin-grid">
        <article class="page-panel">
            <h4 class="admin-panel-title">Khách hàng</h4>
            <p class="muted-note">{{ $order->customer?->name }}</p>
            <p class="muted-note">{{ $order->customer?->email }}</p>
            @if ($order->customer?->phone)
                <p class="muted-note">{{ $order->customer?->phone }}</p>
            @endif
        </article>
        <article class="page-panel">
            <h4 class="admin-panel-title">Tổng thanh toán</h4>
            <p class="muted-note">{{ number_format($order->total, 0, ',', '.') }} đ</p>
            <p class="muted-note">Phương thức: {{ $paymentLabel }}</p>
            <p class="muted-note"><x-status-badge :status="$order->status" /></p>
        </article>
        <article class="page-panel">
            <h4 class="admin-panel-title">Địa chỉ nhận hàng</h4>
            <p class="muted-note">Hình thức: {{ $shippingLabel }}</p>

            @if ($shippingMethod === 'pickup')
                <p class="muted-note">
                    {{ trim((string) ($order->pickup_store_choice ?? '')) !== '' ? $order->pickup_store_choice : 'Chưa chọn địa điểm nhận hàng.' }}
                </p>
            @else
                <p class="muted-note">
                    {{ $shippingAddress !== '' ? $shippingAddress : 'Chưa có địa chỉ giao hàng.' }}
                </p>
                @if (trim((string) ($order->shipping_note ?? '')) !== '')
                    <p class="muted-note">Ghi chú: {{ $order->shipping_note }}</p>
                @endif
            @endif
        </article>

        @if ($otherReceiverName !== '' || $otherReceiverPhone !== '')
            <article class="page-panel">
                <h4 class="admin-panel-title">Người nhận hộ</h4>
                <p class="muted-note">
                    {{ trim($otherReceiverPrefix . ' ' . $otherReceiverName) !== '' ? trim($otherReceiverPrefix . ' ' . $otherReceiverName) : 'Có thông tin người nhận hộ.' }}
                </p>
                @if ($otherReceiverPhone !== '')
                    <p class="muted-note">{{ $otherReceiverPhone }}</p>
                @endif
            </article>
        @endif
    </div>

    <div class="table-card">
        <x-table :headers="['Ảnh', 'Sản phẩm', 'Số lượng', 'Đơn giá', 'Thành tiền', 'Đánh giá']">
            @foreach ($order->items as $item)
                @php
                    $productImage = trim((string) ($item->product?->image ?? ''));
                    $normalizedImage = str_replace('\\', '/', $productImage);
                    $imageUrl = '';
                    $itemReview = $item->review;
                    $ratingValue = (int) ($itemReview?->rating ?? 5);

                    if ($normalizedImage !== '') {
                        if (preg_match('/^https?:\/\//i', $normalizedImage) === 1 || str_starts_with($normalizedImage, '/')) {
                            $imageUrl = $normalizedImage;
                        } else {
                            if (str_starts_with($normalizedImage, 'public/')) {
                                $normalizedImage = substr($normalizedImage, 7);
                            }

                            if (str_starts_with($normalizedImage, 'storage/')) {
                                $imageUrl = asset($normalizedImage);
                            } else {
                                $imageUrl = asset('storage/' . ltrim($normalizedImage, '/'));
                            }
                        }
                    }
                @endphp
                <tr>
                    <td>
                        @if ($imageUrl !== '')
                            <img src="{{ $imageUrl }}" alt="{{ $item->product?->name ?? 'Sản phẩm' }}" style="width:56px;height:56px;object-fit:cover;border-radius:12px;">
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ $item->product?->name }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>{{ number_format($item->unit_price, 0, ',', '.') }} đ</td>
                    <td>{{ number_format($item->total_price, 0, ',', '.') }} đ</td>
                    <td>
                        @if ($itemReview)
                            <div style="display:grid;gap:6px;">
                                <strong style="color:#d4a63f;">{{ str_repeat('★', max(1, min(5, (int) $itemReview->rating))) }}</strong>
                                @if (trim((string) $itemReview->comment) !== '')
                                    <span style="font-size:13px;color:#4f5b70;">{{ $itemReview->comment }}</span>
                                @endif
                            </div>
                        @elseif (! $isAdmin && $orderStatus === 'completed')
                            <form method="POST" action="{{ route('orders.items.review', [$order, $item]) }}" style="display:grid;gap:6px;min-width:210px;">
                                @csrf
                                <select name="rating" style="height:34px;border:1px solid rgba(21, 32, 51, 0.18);border-radius:8px;padding:0 8px;">
                                    @for ($star = 5; $star >= 1; $star--)
                                        <option value="{{ $star }}" @selected($ratingValue === $star)>{{ $star }} sao</option>
                                    @endfor
                                </select>
                                <textarea name="comment" rows="2" placeholder="Chia sẻ cảm nhận (không bắt buộc)" style="border:1px solid rgba(21, 32, 51, 0.18);border-radius:8px;padding:6px 8px;resize:vertical;">{{ old('comment') }}</textarea>
                                <button class="ghost-btn" type="submit">Gửi đánh giá</button>
                            </form>
                        @else
                            <span class="muted-note">{{ $orderStatus === 'completed' ? 'Chưa có đánh giá' : 'Đơn chưa hoàn thành' }}</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </x-table>
    </div>
@endsection