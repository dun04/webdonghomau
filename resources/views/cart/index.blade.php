@extends('layouts.landing_master')

@section('title', 'Giỏ hàng của bạn')
@section('subtitle', 'Kiểm tra lại các kiệt tác thời gian bạn đã chọn.')

@section('content')
<style>
    .cart-layout {
        display: grid;
        grid-template-columns: 1fr 350px;
        gap: 40px;
        align-items: start;
    }

    .cart-items {
        background: var(--panel-solid);
        border: 1px solid var(--line);
        overflow: hidden; /* Ngăn nội dung trượt lòi ra ngoài */
    }

    .cart-item {
        position: relative;
        background: #ff4d4f; /* Màu nền xóa khi trượt */
        border-bottom: 1px solid var(--line);
        overflow: hidden;
    }

    .cart-item:last-child {
        border-bottom: none;
    }

    .swipe-delete-bg {
        position: absolute;
        top: 0;
        right: 0;
        height: 100%;
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: flex-end;
        padding-right: 30px;
        color: #fff;
        font-weight: 800;
        font-size: 14px;
        z-index: 1;
    }

    .cart-item-content {
        display: grid;
        grid-template-columns: 100px 1fr 140px 120px;
        align-items: center;
        padding: 20px;
        background: var(--panel-solid);
        position: relative;
        z-index: 2;
        transition: transform 0.2s ease-out;
        user-select: none;
        cursor: grab;
    }

    .cart-item-content:active {
        cursor: grabbing;
    }

    .cart-item-img {
        width: 80px;
        height: 80px;
        background: #111;
        border: 1px solid var(--line);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .cart-item-img img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        padding: 5px;
    }

    .cart-item-info {
        padding: 0 20px;
    }

    .cart-item-info h4 {
        font-size: 16px;
        font-weight: 600;
        margin-bottom: 4px;
        color: #fff;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .cart-item-info p {
        font-size: 14px;
        color: var(--primary);
        font-weight: 500;
    }

    .cart-item-qty {
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(255,255,255,0.05);
        border-radius: 4px;
        padding: 2px;
        width: fit-content;
        margin: 0 auto;
    }

    .qty-btn {
        width: 30px;
        height: 30px;
        border: none;
        background: transparent;
        color: #fff;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        transition: background 0.2s;
    }

    .qty-btn:hover {
        background: rgba(255,255,255,0.1);
    }

    .qty-input {
        width: 40px;
        height: 30px;
        background: transparent;
        border: none;
        color: #fff;
        text-align: center;
        font-weight: 700;
        font-size: 14px;
        -moz-appearance: textfield;
    }

    .qty-input::-webkit-outer-spin-button,
    .qty-input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    .cart-item-price {
        font-size: 16px;
        font-weight: 700;
        color: #fff;
        text-align: right;
    }

    .cart-sidebar {
        background: var(--panel-solid);
        border: 1px solid var(--line);
        padding: 30px;
        position: sticky;
        top: 120px;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 20px;
        font-size: 14px;
    }

    .summary-total {
        border-top: 1px solid var(--line);
        padding-top: 20px;
        margin-top: 20px;
        font-size: 18px;
        font-weight: 800;
        color: var(--primary);
    }

    .btn-checkout {
        display: block;
        width: 100%;
        background: var(--primary);
        color: #000;
        text-align: center;
        padding: 15px;
        margin-top: 30px;
        font-weight: 800;
        text-transform: uppercase;
    }

    @media (max-width: 992px) {
        .cart-layout { grid-template-columns: 1fr; }
        .cart-item-content { grid-template-columns: 80px 1fr 100px; }
    }

    /* Flash Message Styles */
    .flash-message {
        background: rgba(0, 255, 0, 0.1);
        color: #00ff00;
        padding: 15px 20px;
        border: 1px solid rgba(0, 255, 0, 0.3);
        margin-bottom: 30px;
        border-radius: 4px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: opacity 0.5s ease, transform 0.5s ease;
    }

    .flash-message.hiding {
        opacity: 0;
        transform: translateY(-20px);
    }
</style>

@if(session('success'))
    <div class="flash-message" id="cart-flash">
        <span>{{ session('success') }}</span>
        <button onclick="this.parentElement.remove()" style="background:none; border:none; color:#00ff00; cursor:pointer; font-size:20px;">&times;</button>
    </div>
@endif

<div class="cart-layout">
    <div class="cart-items">
        @forelse ($cart_items as $index => $item)
            <div class="cart-item" data-slug="{{ $item['slug'] }}">
                <div class="swipe-delete-bg">XÓA SẢN PHẨM</div>

                <div class="cart-item-content"
                     onmousedown="startSwipe(event, this)"
                     ontouchstart="startSwipe(event, this)">
                    <div class="cart-item-img">
                        <img src="{{ $item['image_url'] ?: '/images/no-image.png' }}" alt="{{ $item['name'] }}">
                    </div>
                    <div class="cart-item-info">
                        <h4>{{ $item['name'] }}</h4>
                        <p>{{ number_format($item['unit_price'], 0, ',', '.') }} đ</p>
                    </div>
                    <div class="cart-item-qty">
                        <form action="{{ route('cart.update') }}" method="POST">
                            @csrf
                            <input type="hidden" name="action" value="adjust_cart_quantity">
                            <input type="hidden" name="slug" value="{{ $item['slug'] }}">
                            <input type="hidden" name="direction" value="decrease">
                            <button type="submit" class="qty-btn" {{ $item['quantity'] <= 1 ? 'disabled' : '' }}>-</button>
                        </form>

                        <form action="{{ route('cart.update') }}" method="POST">
                            @csrf
                            <input type="hidden" name="action" value="set_cart_quantity">
                            <input type="hidden" name="slug" value="{{ $item['slug'] }}">
                            <input type="number" name="quantity" value="{{ $item['quantity'] }}"
                                   class="qty-input" onchange="this.form.submit()" min="1">
                        </form>

                        <form action="{{ route('cart.update') }}" method="POST">
                            @csrf
                            <input type="hidden" name="action" value="adjust_cart_quantity">
                            <input type="hidden" name="slug" value="{{ $item['slug'] }}">
                            <input type="hidden" name="direction" value="increase">
                            <button type="submit" class="qty-btn">+</button>
                        </form>
                    </div>
                    <div class="cart-item-price">
                        {{ number_format($item['unit_price'] * $item['quantity'], 0, ',', '.') }} đ
                    </div>
                </div>

                <!-- Form xóa thực sự -->
                <form action="{{ route('cart.update') }}" method="POST" class="form-remove-item" style="display:none;">
                    @csrf
                    <input type="hidden" name="action" value="adjust_cart_quantity">
                    <input type="hidden" name="slug" value="{{ $item['slug'] }}">
                    <input type="hidden" name="direction" value="remove_all">
                </form>
            </div>
        @empty
            <div style="padding: 60px; text-align: center;">
                <p style="color: var(--muted); margin-bottom: 30px;">Giỏ hàng của bạn đang trống.</p>
                <a href="{{ route('products.index') }}" class="btn-auth btn-register">Tiếp tục mua hàng</a>
            </div>
        @endforelse
    </div>

    @if (!empty($cart_items))
    <div class="cart-sidebar">
        <h4 style="margin-bottom: 25px; text-transform: uppercase;">Tổng đơn hàng</h4>
        <div class="summary-row">
            <span>Tạm tính</span>
            <span>{{ number_format($cart_subtotal, 0, ',', '.') }} đ</span>
        </div>
        <div class="summary-row">
            <span>Phí vận chuyển</span>
            <span>{{ number_format($cart_shipping_fee, 0, ',', '.') }} đ</span>
        </div>
        <div class="summary-total">
            <span>TỔNG CỘNG {{ number_format($cart_total, 0, ',', '.') }} đ</span>
        </div>
        <a href="{{ route('cart.checkout') }}" class="btn-checkout">Thanh toán ngay</a>
    </div>
    @endif
</div>

<script>
    let isDragging = false;
    let startX = 0;
    let currentContent = null;
    let currentItem = null;

    function startSwipe(e, content) {
        if (e.target.closest('.cart-item-qty') || e.target.closest('form')) return;

        isDragging = true;
        startX = e.type === 'mousedown' ? e.pageX : e.touches[0].pageX;
        currentContent = content;
        currentItem = content.closest('.cart-item');
        currentContent.style.transition = 'none';
    }

    document.addEventListener('mousemove', handleMove);
    document.addEventListener('touchmove', handleMove, { passive: false });

    function handleMove(e) {
        if (!isDragging || !currentContent) return;

        const x = e.type === 'mousemove' ? e.pageX : e.touches[0].pageX;
        const walk = x - startX;

        // Chỉ cho phép trượt sang trái
        if (walk < 0) {
            // Ngăn cuộn trang khi đang trượt thẻ
            if (e.type === 'touchmove') e.preventDefault();
            currentContent.style.transform = `translateX(${walk}px)`;
        }
    }

    document.addEventListener('mouseup', endSwipe);
    document.addEventListener('touchend', endSwipe);

    function endSwipe() {
        if (!isDragging || !currentContent) return;
        isDragging = false;

        const style = window.getComputedStyle(currentContent);
        const matrix = new WebKitCSSMatrix(style.transform);
        const move = matrix.m41;
        const threshold = -currentItem.offsetWidth * 0.5; // Trượt 2/4 (50%) để xóa

        currentContent.style.transition = 'transform 0.3s ease-out';

        if (move < threshold) {
            // XÓA
            currentContent.style.transform = 'translateX(-100%)';
            setTimeout(() => {
                currentItem.querySelector('.form-remove-item').submit();
            }, 200);
        } else {
            // QUAY LẠI
            currentContent.style.transform = 'translateX(0)';
        }

        currentContent = null;
    }

    // Auto-hide flash message
    document.addEventListener('DOMContentLoaded', function() {
        const flash = document.getElementById('cart-flash');
        if (flash) {
            setTimeout(() => {
                flash.classList.add('hiding');
                setTimeout(() => {
                    flash.remove();
                }, 500);
            }, 3000);
        }
    });
</script>
@endsection
