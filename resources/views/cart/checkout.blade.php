@extends('layouts.landing_master')

@section('title', 'Thanh toán')
@section('subtitle', 'Hoàn tất thông tin để sở hữu tuyệt tác thời gian')

@section('content')
    <style>
        .checkout-shell {
            max-width: 1000px;
            margin: 0 auto;
        }

        .checkout-card {
            background: var(--panel-solid);
            border: 1px solid var(--line);
            padding: 40px;
            border-radius: 4px;
        }

        .checkout-back {
            color: var(--muted);
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 30px;
            text-transform: uppercase;
            letter-spacing: 0.1em;
        }

        .checkout-back:hover {
            color: var(--primary);
        }

        .checkout-product-list {
            display: grid;
            gap: 20px;
            margin-bottom: 40px;
            padding-bottom: 30px;
            border-bottom: 1px solid var(--line);
        }

        .checkout-product-row {
            display: grid;
            grid-template-columns: 100px minmax(0, 1fr) auto;
            gap: 25px;
            align-items: center;
        }

        .checkout-thumb {
            width: 100px;
            height: 100px;
            border: 1px solid var(--line);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            background: #000;
        }

        .checkout-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .checkout-product-name {
            margin: 0 0 5px;
            color: #fff;
            font-family: 'Space Grotesk', sans-serif;
            font-size: 18px;
            font-weight: 700;
        }

        .checkout-product-meta {
            margin: 0;
            font-size: 12px;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .checkout-price-line {
            margin-top: 10px;
        }

        .checkout-price-line strong {
            color: var(--primary);
            font-size: 18px;
            font-weight: 700;
        }

        .checkout-qty {
            display: inline-flex;
            align-items: center;
            color: var(--muted);
            font-size: 13px;
            margin-top: 8px;
        }

        .checkout-qty span:nth-child(2) {
            color: #fff;
            font-weight: 700;
            margin: 0 10px;
        }

        .checkout-form {
            display: grid;
            gap: 40px;
        }

        .checkout-section-title {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 20px;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 25px;
            padding-bottom: 10px;
            border-bottom: 1px solid var(--line);
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .checkout-radio-inline {
            display: flex;
            align-items: center;
            gap: 30px;
            margin-bottom: 20px;
        }

        .checkout-radio-inline label {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            color: #fff;
        }

        .checkout-radio-inline input[type="radio"] {
            accent-color: var(--primary);
            width: 18px;
            height: 18px;
        }

        .checkout-grid-2 {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 25px;
        }

        .checkout-field label {
            display: block;
            margin-bottom: 8px;
            font-size: 13px;
            color: var(--muted);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
        }

        .checkout-field input,
        .checkout-field select,
        .checkout-field textarea {
            width: 100%;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--line);
            border-radius: 2px;
            height: 50px;
            padding: 0 15px;
            font-size: 14px;
            color: #fff;
            transition: all 0.3s;
        }

        .checkout-field textarea {
            min-height: 100px;
            padding-top: 15px;
            resize: vertical;
        }

        .checkout-field input:focus,
        .checkout-field select:focus,
        .checkout-field textarea:focus {
            outline: none;
            border-color: var(--primary);
            background: rgba(255, 255, 255, 0.08);
        }

        .checkout-note {
            margin-top: 10px;
            color: var(--muted);
            font-size: 13px;
        }

        .checkout-check-list {
            display: grid;
            gap: 15px;
            margin-top: 20px;
        }

        .checkout-check-list label {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 14px;
            color: #fff;
            cursor: pointer;
        }

        .checkout-check-list input[type="checkbox"] {
            accent-color: var(--primary);
            width: 18px;
            height: 18px;
        }

        .checkout-other-receiver {
            margin-top: 20px;
            padding: 25px;
            background: rgba(212, 166, 63, 0.05);
            border: 1px solid var(--line);
        }

        .checkout-payment-option {
            display: flex;
            align-items: flex-start;
            gap: 15px;
            padding: 20px;
            border: 1px solid var(--line);
            background: rgba(255,255,255,0.02);
            margin-bottom: 15px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .checkout-payment-option:hover {
            background: rgba(255,255,255,0.05);
            border-color: var(--primary);
        }

        .checkout-payment-option input {
            accent-color: var(--primary);
            margin-top: 4px;
        }

        .checkout-payment-option strong {
            display: block;
            color: #fff;
            margin-bottom: 4px;
        }

        .checkout-payment-option small {
            color: var(--muted);
            font-size: 12px;
        }

        .checkout-summary-box {
            background: rgba(255,255,255,0.03);
            border: 1px solid var(--line);
            padding: 30px;
            margin-bottom: 30px;
        }

        .checkout-summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            font-size: 15px;
            color: var(--muted);
        }

        .checkout-summary-row.total {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid var(--line);
            color: #fff;
            font-family: 'Space Grotesk', sans-serif;
            font-size: 20px;
            font-weight: 700;
        }

        .checkout-summary-row.total strong {
            color: var(--primary);
        }

        .checkout-policy {
            font-size: 12px;
            color: var(--muted);
            margin-bottom: 25px;
            line-height: 1.6;
        }

        .checkout-policy a {
            color: var(--primary);
            text-decoration: underline;
        }

        .checkout-submit {
            width: 100%;
            height: 60px;
            background: var(--primary);
            color: #000;
            border: none;
            font-family: 'Space Grotesk', sans-serif;
            font-size: 16px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.2em;
            cursor: pointer;
            transition: all 0.3s;
        }

        .checkout-submit:hover {
            background: #fff;
            transform: translateY(-2px);
        }

        .checkout-pickup-list {
            margin-top: 15px;
            border: 1px solid var(--line);
            background: rgba(0,0,0,0.2);
            max-height: 300px;
            overflow-y: auto;
            padding: 10px;
        }

        .checkout-pickup-item {
            display: flex;
            gap: 12px;
            padding: 12px;
            border-bottom: 1px solid var(--line);
            cursor: pointer;
        }

        .checkout-pickup-item:last-child {
            border-bottom: none;
        }

        .checkout-pickup-item input {
            accent-color: var(--primary);
        }

        .checkout-pickup-item span {
            font-size: 14px;
            color: #fff;
        }

        [hidden] {
            display: none !important;
        }

        .alert-danger {
            background: rgba(255, 77, 79, 0.1);
            border: 1px solid rgba(255, 77, 79, 0.3);
            color: #ff4d4f;
            padding: 15px;
            font-size: 14px;
            margin-bottom: 20px;
        }

        @media (max-width: 768px) {
            .checkout-grid-2 {
                grid-template-columns: 1fr;
            }
            .checkout-card {
                padding: 20px;
            }
            .checkout-product-row {
                grid-template-columns: 80px 1fr;
            }
        }
    </style>

    @if (empty($cart_items))
        <div class="checkout-card" style="text-align: center;">
            <p style="color: var(--muted); margin-bottom: 20px;">Giỏ hàng của bạn đang trống.</p>
            <a class="checkout-submit" href="{{ route('products.index') }}" style="display: inline-flex; align-items: center; justify-content: center; width: auto; padding: 0 40px;">Mua sắm ngay</a>
        </div>
    @else
        <div class="checkout-shell">
            <div class="checkout-card">
                <a class="checkout-back" href="{{ route('cart.index') }}">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                    Quay lại giỏ hàng
                </a>

                <div class="checkout-product-list">
                    @foreach ($cart_items as $item)
                        <article class="checkout-product-row">
                            <div class="checkout-thumb">
                                @if (($item['image_url'] ?? '') !== '')
                                    <img src="{{ $item['image_url'] }}" alt="{{ $item['name'] }}" loading="lazy">
                                @else
                                    <div style="color: var(--muted); font-size: 10px; font-weight: 800;">WATCH</div>
                                @endif
                            </div>

                            <div>
                                <p class="checkout-product-name">{{ $item['name'] }}</p>
                                <p class="checkout-product-meta">Sản phẩm chính hãng</p>
                                <div class="checkout-price-line">
                                    <strong>{{ number_format((float) $item['unit_price'], 0, ',', '.') }} đ</strong>
                                </div>
                                <div class="checkout-qty">
                                    <span>Số lượng:</span>
                                    <span>{{ $item['quantity'] }}</span>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <form method="POST" action="{{ route('cart.place-order') }}" class="checkout-form">
                    @csrf
                    <input type="hidden" name="customer_email" value="{{ $checkout_email ?? '' }}">

                    @error('checkout')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror

                    <div class="checkout-sections-wrapper">
                        <section class="checkout-section">
                            <h4 class="checkout-section-title">Thông tin người nhận</h4>

                            <div class="checkout-radio-inline">
                                <label><input type="radio" name="salutation" value="anh" @checked(old('salutation', 'anh') === 'anh')> Anh</label>
                                <label><input type="radio" name="salutation" value="chi" @checked(old('salutation') === 'chi')> Chị</label>
                            </div>

                            <div class="checkout-grid-2">
                                <div class="checkout-field">
                                    <label for="checkout-customer-name">Họ và tên *</label>
                                    <input id="checkout-customer-name" type="text" name="customer_name" value="{{ old('customer_name', $checkout_name ?? '') }}" placeholder="Nhập họ và tên" required>
                                    @error('customer_name')
                                        <div class="alert alert-danger" style="margin-top:8px;">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="checkout-field">
                                    <label for="checkout-customer-phone">Số điện thoại *</label>
                                    <input id="checkout-customer-phone" type="text" name="customer_phone" value="{{ old('customer_phone', $checkout_phone ?? '') }}" placeholder="Số điện thoại" required>
                                    @error('customer_phone')
                                        <div class="alert alert-danger" style="margin-top:8px;">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <p class="checkout-note">Email xác nhận: {{ $checkout_email ?? '' }}</p>
                        </section>

                        @php
                            $shippingMethod = old('shipping_method', $checkout_shipping_method ?? 'delivery');
                        @endphp

                        <section class="checkout-section" style="margin-top: 40px;">
                            <h4 class="checkout-section-title">Phương thức nhận hàng</h4>

                            <div class="checkout-radio-inline">
                                <label><input type="radio" name="shipping_method" value="delivery" @checked($shippingMethod === 'delivery')> Giao hàng tận nơi</label>
                                <label><input type="radio" name="shipping_method" value="pickup" @checked($shippingMethod === 'pickup')> Tại cửa hàng</label>
                            </div>

                            <div class="checkout-delivery-fields" data-delivery-fields @if ($shippingMethod !== 'delivery') hidden @endif>
                                <div class="checkout-grid-2">
                                    <div class="checkout-field">
                                        <label for="checkout-city">Tỉnh thành *</label>
                                        <select id="checkout-city" name="shipping_city">
                                            <option value="">Chọn tỉnh thành</option>
                                            <option value="ha_noi" @selected(old('shipping_city', $checkout_shipping_city ?? '') === 'ha_noi')>Hà Nội</option>
                                            <option value="tp_ho_chi_minh" @selected(old('shipping_city', $checkout_shipping_city ?? '') === 'tp_ho_chi_minh' || old('shipping_city', $checkout_shipping_city ?? '') === 'ho_chi_minh')>Thành phố Hồ Chí Minh</option>
                                            <option value="da_nang" @selected(old('shipping_city', $checkout_shipping_city ?? '') === 'da_nang')>Đà Nẵng</option>
                                            {{-- Các tỉnh khác --}}
                                        </select>
                                    </div>

                                    <div class="checkout-field">
                                        <label for="checkout-ward">Phường xã *</label>
                                        <input id="checkout-ward" type="text" name="shipping_ward" value="{{ old('shipping_ward', $checkout_shipping_ward ?? '') }}" placeholder="Nhập phường / xã">
                                    </div>
                                </div>

                                <div class="checkout-field" style="margin-top:20px;">
                                    <label for="checkout-street">Địa chỉ cụ thể *</label>
                                    <input id="checkout-street" type="text" name="shipping_street" value="{{ old('shipping_street', $checkout_shipping_street ?? '') }}" placeholder="Số nhà, tên đường">
                                </div>

                                <div class="checkout-field" style="margin-top:20px;">
                                    <label for="checkout-note-field">Yêu cầu khác</label>
                                    <textarea id="checkout-note-field" name="shipping_note" placeholder="Ví dụ: Giao giờ hành chính">{{ old('shipping_note', $checkout_shipping_note ?? '') }}</textarea>
                                </div>

                                <div class="checkout-check-list">
                                    <label><input id="other-receiver-toggle" data-other-receiver-toggle type="checkbox" name="other_receiver" value="1" @checked(old('other_receiver'))> Người khác nhận hàng thay</label>
                                    <label><input type="checkbox" name="vat_invoice" value="1" @checked(old('vat_invoice'))> Yêu cầu xuất hóa đơn VAT</label>
                                </div>

                                <div class="checkout-other-receiver" data-other-receiver-block @if (! old('other_receiver')) hidden @endif>
                                    <div class="checkout-radio-inline">
                                        <label><input type="radio" name="other_receiver_salutation" value="anh" @checked(old('other_receiver_salutation', 'anh') === 'anh')> Anh</label>
                                        <label><input type="radio" name="other_receiver_salutation" value="chi" @checked(old('other_receiver_salutation') === 'chi')> Chị</label>
                                    </div>

                                    <div class="checkout-grid-2">
                                        <div class="checkout-field">
                                            <label for="other-receiver-name">Họ tên người nhận *</label>
                                            <input id="other-receiver-name" type="text" name="other_receiver_name" value="{{ old('other_receiver_name') }}" placeholder="Nhập họ và tên">
                                        </div>
                                        <div class="checkout-field">
                                            <label for="other-receiver-phone">Số điện thoại *</label>
                                            <input id="other-receiver-phone" type="text" name="other_receiver_phone" value="{{ old('other_receiver_phone') }}" placeholder="Nhập số điện thoại">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="checkout-pickup-fields" data-pickup-fields @if ($shippingMethod !== 'pickup') hidden @endif>
                                <div class="checkout-grid-2">
                                    <div class="checkout-field">
                                        <label for="pickup-city">Tỉnh thành</label>
                                        <select id="pickup-city" data-pickup-city name="pickup_city">
                                            <option value="ho_chi_minh" @selected(old('pickup_city', 'ho_chi_minh') === 'ho_chi_minh')>Hồ Chí Minh</option>
                                            <option value="ha_noi" @selected(old('pickup_city') === 'ha_noi')>Hà Nội</option>
                                            <option value="da_nang" @selected(old('pickup_city') === 'da_nang')>Đà Nẵng</option>
                                        </select>
                                    </div>
                                    <div class="checkout-field">
                                        <label for="pickup-ward">Quận huyện</label>
                                        <select id="pickup-ward" data-pickup-ward name="pickup_ward">
                                            <option value="">Tất cả quận huyện</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="checkout-field" style="margin-top:20px;">
                                    <input id="pickup-store-search" data-pickup-search type="text" placeholder="Tìm kiếm địa chỉ cửa hàng...">
                                </div>

                                <div class="checkout-pickup-list" data-pickup-list></div>
                            </div>
                        </section>

                        <section class="checkout-section" style="margin-top: 40px;">
                            <h4 class="checkout-section-title">Thanh toán</h4>

                            <label class="checkout-payment-option">
                                <input type="radio" name="payment_method" value="cod" @checked(($checkout_payment_method ?? 'cod') === 'cod')>
                                <span>
                                    <strong>Thanh toán khi nhận hàng (COD)</strong>
                                    <small>Giao dịch an toàn, thanh toán trực tiếp khi nhận sản phẩm.</small>
                                </span>
                            </label>

                            <label class="checkout-payment-option">
                                <input type="radio" name="payment_method" value="bank_transfer" @checked(($checkout_payment_method ?? 'cod') === 'bank_transfer')>
                                <span>
                                    <strong>Chuyển khoản qua mã QR</strong>
                                    <small>Xác nhận đơn hàng nhanh chóng qua hệ thống ngân hàng.</small>
                                </span>
                            </label>

                            @error('payment_method')
                                <div class="alert alert-danger" style="margin-top:8px;">{{ $message }}</div>
                            @enderror
                        </section>

                        <section class="checkout-section" style="margin-top: 40px;">
                            <div class="checkout-summary-box">
                                <h4 class="checkout-section-title" style="border:0; margin-bottom:15px;">Chi tiết đơn hàng</h4>

                                <div class="checkout-summary-row">
                                    <span>Tạm tính:</span>
                                    <span>{{ number_format((float) $cart_subtotal, 0, ',', '.') }} đ</span>
                                </div>
                                <div class="checkout-summary-row">
                                    <span>Phí vận chuyển:</span>
                                    <span>{{ number_format((float) $cart_shipping_fee, 0, ',', '.') }} đ</span>
                                </div>
                                <div class="checkout-summary-row total">
                                    <span>Tổng thanh toán:</span>
                                    <strong>{{ number_format((float) $cart_total, 0, ',', '.') }} đ</strong>
                                </div>
                            </div>

                            <p class="checkout-policy">
                                Nhấn "Đặt hàng" đồng nghĩa với việc bạn đồng ý tuân thủ
                                <a href="#">Điều khoản dịch vụ</a> và
                                <a href="#">Chính sách bảo mật</a> của chúng tôi.
                            </p>

                            <button class="checkout-submit" type="submit">Xác nhận đặt hàng</button>
                        </section>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <script>
        (() => {
            const toggle = document.querySelector('[data-other-receiver-toggle]');
            const block = document.querySelector('[data-other-receiver-block]');

            if (!toggle || !block) return;

            const fields = Array.from(block.querySelectorAll('input[type="text"]'));

            const syncState = () => {
                const isEnabled = toggle.checked;
                block.hidden = !isEnabled;
                fields.forEach(f => {
                    f.disabled = !isEnabled;
                    f.required = isEnabled;
                });
            };

            syncState();
            toggle.addEventListener('change', syncState);
        })();

        (() => {
            const shippingRadios = Array.from(document.querySelectorAll('input[name="shipping_method"]'));
            const deliveryFields = document.querySelector('[data-delivery-fields]');
            const pickupFields = document.querySelector('[data-pickup-fields]');
            const pickupList = document.querySelector('[data-pickup-list]');
            const pickupCity = document.querySelector('[data-pickup-city]');
            const pickupWard = document.querySelector('[data-pickup-ward]');
            const pickupSearch = document.querySelector('[data-pickup-search]');

            if (!deliveryFields || !pickupFields) return;

            const pickupStores = [
                { city: 'ho_chi_minh', ward: 'thu_duc', wardLabel: 'TP. Thủ Đức', address: '11 Trần Não, Phường An Khánh, TP. Thủ Đức, HCM' },
                { city: 'ho_chi_minh', ward: 'q1', wardLabel: 'Quận 1', address: '19 Đồng Khởi, Phường Bến Nghé, Quận 1, HCM' },
                { city: 'ha_noi', ward: 'dong_da', wardLabel: 'Quận Đống Đa', address: '55 Xã Đàn, Phường Phương Liên, Quận Đống Đa, Hà Nội' },
                { city: 'da_nang', ward: 'hai_chau', wardLabel: 'Quận Hải Châu', address: '99 Lê Duẩn, Quận Hải Châu, Đà Nẵng' },
            ];

            const initialStore = @json(old('pickup_store_choice', $checkout_pickup_store_choice ?? ''));
            let selectedStore = typeof initialStore === 'string' ? initialStore : '';

            const renderStores = () => {
                const cityValue = pickupCity.value;
                const wardValue = pickupWard.value;
                const keyword = pickupSearch.value.toLowerCase();

                const filtered = pickupStores.filter(s => {
                    if (cityValue && s.city !== cityValue) return false;
                    if (wardValue && s.ward !== wardValue) return false;
                    if (keyword && !s.address.toLowerCase().includes(keyword)) return false;
                    return true;
                });

                pickupList.innerHTML = '';
                if (filtered.length === 0) {
                    pickupList.innerHTML = '<div style="padding:20px; color:var(--muted); text-align:center; font-size:13px;">Không tìm thấy cửa hàng phù hợp</div>';
                    return;
                }

                filtered.forEach(s => {
                    const label = document.createElement('label');
                    label.className = 'checkout-pickup-item';
                    label.innerHTML = `
                        <input type="radio" name="pickup_store_choice" value="${s.address}" ${selectedStore === s.address ? 'checked' : ''}>
                        <span>${s.address}</span>
                    `;
                    label.querySelector('input').addEventListener('change', () => selectedStore = s.address);
                    pickupList.appendChild(label);
                });
            };

            const syncUI = () => {
                const isPickup = document.querySelector('input[name="shipping_method"]:checked').value === 'pickup';
                deliveryFields.hidden = isPickup;
                pickupFields.hidden = !isPickup;

                deliveryFields.querySelectorAll('input, select, textarea').forEach(f => f.disabled = isPickup);
                pickupFields.querySelectorAll('input, select, textarea').forEach(f => f.disabled = !isPickup);
            };

            shippingRadios.forEach(r => r.addEventListener('change', syncUI));
            pickupCity.addEventListener('change', renderStores);
            pickupWard.addEventListener('change', renderStores);
            pickupSearch.addEventListener('input', renderStores);

            syncUI();
            renderStores();
        })();
    </script>
@endsection
