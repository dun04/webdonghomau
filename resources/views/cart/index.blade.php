@extends('layouts.master')

@section('title', 'Giỏ hàng')
@section('subtitle', 'Danh sách sản phẩm bạn đã chọn trước khi tạo đơn')

@section('header_actions')
    <a class="ghost-btn" href="{{ route('products.index') }}">Tiếp tục mua hàng</a>
    @if (!empty($cart_items))
        <a class="ghost-btn" href="{{ route('cart.checkout') }}">Thanh toán</a>
    @else
        <button class="ghost-btn" type="button" disabled>Thanh toán</button>
    @endif
@endsection

@section('content')
    <div class="table-card">
        @if (empty($cart_items))
            <div class="page-panel">
                <p class="muted-note">Giỏ hàng của bạn đang trống.</p>
            </div>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Sản phẩm</th>
                        <th>Số lượng</th>
                        <th>Đơn giá</th>
                        <th>Thành tiền</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($cart_items as $item)
                        <tr>
                            <td>
                                <div class="cart-product-cell">
                                    <span class="cart-product-media">
                                        @if (($item['image_url'] ?? '') !== '')
                                            <img class="cart-product-thumb" src="{{ $item['image_url'] }}" alt="{{ $item['name'] }}" loading="lazy">
                                        @else
                                            <span class="cart-product-fallback">SP</span>
                                        @endif
                                    </span>
                                    <p class="cart-product-name">{{ $item['name'] }}</p>
                                </div>
                            </td>
                            <td>
                                <form class="cart-qty-control" method="POST" action="{{ route('cart.update') }}">
                                    @csrf
                                    <input type="hidden" name="action" value="adjust_cart_quantity">
                                    <input type="hidden" name="slug" value="{{ $item['slug'] }}">
                                    <button class="cart-qty-btn" type="submit" name="direction" value="decrease" aria-label="Giảm số lượng">-</button>
                                    <span class="cart-qty-value">{{ $item['quantity'] }}</span>
                                    <button class="cart-qty-btn" type="submit" name="direction" value="increase" aria-label="Tăng số lượng">+</button>
                                </form>
                            </td>
                            <td>{{ number_format((float) $item['unit_price'], 0, ',', '.') }} VND</td>
                            <td>{{ number_format((float) $item['unit_price'] * (int) $item['quantity'], 0, ',', '.') }} VND</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    <div class="cart-summary">
        <div class="summary-item">
            <p class="label">Tạm tính</p>
            <p class="value">{{ number_format((float) $cart_subtotal, 0, ',', '.') }} VND</p>
        </div>
        <div class="summary-item">
            <p class="label">Phí vận chuyển</p>
            <p class="value">{{ number_format((float) $cart_shipping_fee, 0, ',', '.') }} VND</p>
        </div>
        <div class="summary-item">
            <p class="label">Tổng cộng</p>
            <p class="value">{{ number_format((float) $cart_total, 0, ',', '.') }} VND</p>
        </div>
    </div>
@endsection
