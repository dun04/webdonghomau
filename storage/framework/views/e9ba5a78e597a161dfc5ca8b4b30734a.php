

<?php $__env->startSection('title', 'Trang thanh toán'); ?>
<?php $__env->startSection('subtitle', 'Xác nhận lại sản phẩm và tổng tiền trước khi hoàn tất thanh toán'); ?>

<?php $__env->startSection('header_actions'); ?>
    <a class="ghost-btn" href="<?php echo e(route('cart.index')); ?>">Quay lại giỏ hàng</a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <style>
        .checkout-shell {
            max-width: 860px;
            margin: 0 auto;
        }

        .checkout-card {
            background: #fff;
            border: 1px solid #e3e6ee;
            border-radius: 10px;
            padding: 12px;
            box-shadow: 0 6px 16px rgba(15, 24, 45, 0.06);
        }

        .checkout-back {
            color: var(--primary-strong);
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
        }

        .checkout-product-list {
            display: grid;
            gap: 10px;
            margin-top: 10px;
            margin-bottom: 12px;
        }

        .checkout-product-row {
            display: grid;
            grid-template-columns: 72px minmax(0, 1fr) auto;
            gap: 10px;
            align-items: start;
        }

        .checkout-thumb {
            width: 72px;
            height: 72px;
            border-radius: 8px;
            border: 1px solid #dde3ef;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            background: #f8f9fc;
        }

        .checkout-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .checkout-thumb-fallback {
            font-size: 12px;
            color: #6a7284;
            font-weight: 700;
        }

        .checkout-product-name {
            margin: 0;
            color: #0f1728;
            font-size: 13px;
            font-weight: 700;
            line-height: 1.35;
        }

        .checkout-product-meta {
            margin: 2px 0 6px;
            font-size: 12px;
            color: #4f5b70;
        }

        .checkout-price-line {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 6px;
        }

        .checkout-price-line strong {
            color: var(--primary-strong);
            font-size: 20px;
            line-height: 1;
        }

        .checkout-qty {
            display: inline-flex;
            align-items: center;
            border: 1px solid #d6dbe8;
            border-radius: 4px;
            overflow: hidden;
            font-size: 12px;
            color: #344158;
        }

        .checkout-qty span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 22px;
            height: 22px;
        }

        .checkout-remove {
            width: 28px;
            height: 28px;
            border: 1px solid #d7dce8;
            border-radius: 6px;
            color: #8b93a6;
            background: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: not-allowed;
        }

        .checkout-form {
            border-top: 1px solid #e9edf5;
            padding-top: 12px;
            display: grid;
            gap: 14px;
        }

        .checkout-form input[type="radio"],
        .checkout-form input[type="checkbox"] {
            accent-color: var(--primary);
        }

        .checkout-section {
            border-top: 1px solid #eceff6;
            padding-top: 12px;
        }

        .checkout-section:first-of-type {
            border-top: 0;
            padding-top: 0;
        }

        .checkout-section-title {
            margin: 0 0 10px;
            font-size: 14px;
            font-weight: 800;
            color: #111a2b;
            text-transform: uppercase;
        }

        .checkout-radio-inline {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 14px;
            margin-bottom: 8px;
            font-size: 13px;
            color: #22314a;
            font-weight: 600;
        }

        .checkout-grid-2 {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 8px;
        }

        .checkout-field label {
            display: block;
            margin: 0 0 6px;
            font-size: 13px;
            color: #1e2b43;
            font-weight: 700;
        }

        .checkout-field input,
        .checkout-field select,
        .checkout-field textarea {
            width: 100%;
            border: 1px solid #d2d8e6;
            border-radius: 4px;
            height: 38px;
            padding: 0 10px;
            font-size: 13px;
            color: #1a2740;
            background: #fff;
        }

        .checkout-field textarea {
            min-height: 64px;
            resize: vertical;
            padding-top: 8px;
            padding-bottom: 8px;
        }

        .checkout-field input:focus,
        .checkout-field select:focus,
        .checkout-field textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(36, 87, 245, 0.12);
        }

        .checkout-note {
            margin-top: 4px;
            color: #677389;
            font-size: 12px;
        }

        .checkout-check-list {
            display: grid;
            gap: 6px;
            margin-top: 8px;
            font-size: 13px;
            color: #22314a;
            font-weight: 600;
        }

        .checkout-other-receiver {
            margin-top: 10px;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid rgba(36, 87, 245, 0.22);
            background: rgba(36, 87, 245, 0.06);
        }

        .checkout-other-receiver[hidden] {
            display: none;
        }

        .checkout-other-receiver .checkout-radio-inline {
            margin-bottom: 10px;
        }

        .checkout-payment-option {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            padding: 8px;
            border: 1px solid #d6dce9;
            border-radius: 6px;
            background: #fafbff;
            margin-bottom: 8px;
            color: #1b2a43;
        }

        .checkout-payment-option small {
            color: #5d6b83;
            display: block;
            margin-top: 2px;
        }

        .checkout-summary-box {
            background: #f4f6fb;
            border: 1px solid #e3e8f4;
            border-radius: 8px;
            padding: 10px;
        }

        .checkout-summary-title {
            margin: 0 0 10px;
            font-size: 15px;
            font-weight: 800;
            color: #101a2e;
            text-transform: uppercase;
        }

        .checkout-summary-row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            font-size: 14px;
            color: #1f2d46;
            margin-bottom: 8px;
        }

        .checkout-summary-row strong {
            color: var(--primary-strong);
        }

        .checkout-delivery-fields[hidden],
        .checkout-pickup-fields[hidden] {
            display: none;
        }

        .checkout-pickup-fields {
            margin-top: 8px;
        }

        .checkout-pickup-list {
            margin-top: 8px;
            border: 1px solid #d2d8e6;
            border-radius: 6px;
            background: #fff;
            max-height: 220px;
            overflow-y: auto;
            padding: 6px 8px;
            display: grid;
            gap: 4px;
        }

        .checkout-pickup-item {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            padding: 4px 0;
            color: #1a2740;
            font-size: 14px;
            line-height: 1.4;
            font-weight: 600;
        }

        .checkout-pickup-item input {
            margin-top: 3px;
            flex: none;
        }

        .checkout-pickup-empty {
            color: #66758f;
            font-size: 13px;
            padding: 8px 2px;
        }

        .checkout-coupon {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 6px;
            margin: 8px 0;
        }

        .checkout-coupon input {
            width: 100%;
            height: 36px;
            border: 1px solid #ccd3e3;
            border-radius: 4px;
            padding: 0 10px;
            font-size: 13px;
        }

        .checkout-coupon button {
            border: 0;
            border-radius: 4px;
            background: linear-gradient(135deg, var(--primary), var(--primary-strong));
            color: #fff;
            font-weight: 700;
            padding: 0 14px;
            cursor: pointer;
            height: 36px;
        }

        .checkout-policy {
            margin: 8px 0 0;
            font-size: 12px;
            color: #26354f;
            line-height: 1.45;
        }

        .checkout-policy a {
            color: var(--primary-strong);
            text-decoration: underline;
            text-underline-offset: 2px;
        }

        .checkout-submit {
            width: 100%;
            height: 44px;
            border: 0;
            border-radius: 4px;
            background: linear-gradient(135deg, var(--primary), var(--primary-strong));
            color: #fff;
            font-size: 16px;
            font-weight: 800;
            cursor: pointer;
        }

        .checkout-submit:hover {
            filter: brightness(1.04);
        }

        @media (max-width: 760px) {
            .checkout-grid-2 {
                grid-template-columns: 1fr;
            }

            .checkout-price-line strong {
                font-size: 18px;
            }
        }
    </style>

    <?php if(empty($cart_items)): ?>
        <div class="page-panel">
            <p class="muted-note">Giỏ hàng của bạn đang trống, chưa thể thanh toán.</p>
            <div class="summary-actions">
                <a class="ghost-btn" href="<?php echo e(route('products.index')); ?>">Mua sắm ngay</a>
            </div>
        </div>
    <?php else: ?>
        <div class="checkout-shell">
            <div class="checkout-card">
                <a class="checkout-back" href="<?php echo e(route('cart.index')); ?>">&lt; Tiếp tục mua hàng</a>

                <div class="checkout-product-list">
                    <?php $__currentLoopData = $cart_items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <article class="checkout-product-row">
                            <div class="checkout-thumb">
                                <?php if(($item['image_url'] ?? '') !== ''): ?>
                                    <img src="<?php echo e($item['image_url']); ?>" alt="<?php echo e($item['name']); ?>" loading="lazy">
                                <?php else: ?>
                                    <span class="checkout-thumb-fallback">SP</span>
                                <?php endif; ?>
                            </div>

                            <div>
                                <p class="checkout-product-name"><?php echo e($item['name']); ?></p>
                                <p class="checkout-product-meta">- Sản phẩm chính hãng</p>
                                <div class="checkout-price-line">
                                    <strong><?php echo e(number_format((float) $item['unit_price'], 0, ',', '.')); ?> đ</strong>
                                </div>
                                <div class="checkout-qty">
                                    <span>-</span>
                                    <span><?php echo e($item['quantity']); ?></span>
                                    <span>+</span>
                                </div>
                            </div>

                            <button class="checkout-remove" type="button" aria-label="Xóa" disabled>
                                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M3 6h18"></path>
                                    <path d="M8 6V4h8v2"></path>
                                    <path d="M19 6l-1 14H6L5 6"></path>
                                </svg>
                            </button>
                        </article>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                <form method="POST" action="<?php echo e(route('cart.place-order')); ?>" class="checkout-form">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="customer_email" value="<?php echo e($checkout_email ?? ''); ?>">

                    <?php $__errorArgs = ['checkout'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="alert alert-danger" style="margin-top:0;"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                    <section class="checkout-section">
                        <h4 class="checkout-section-title">Thông tin khách hàng</h4>

                        <div class="checkout-radio-inline">
                            <label><input type="radio" name="salutation" value="anh" <?php if(old('salutation', 'anh') === 'anh'): echo 'checked'; endif; ?>> Anh</label>
                            <label><input type="radio" name="salutation" value="chi" <?php if(old('salutation') === 'chi'): echo 'checked'; endif; ?>> Chị</label>
                        </div>

                        <div class="checkout-grid-2">
                            <div class="checkout-field">
                                <label for="checkout-customer-name">Họ và tên *</label>
                                <input id="checkout-customer-name" type="text" name="customer_name" value="<?php echo e(old('customer_name', $checkout_name ?? '')); ?>" placeholder="Nhập họ và tên" required>
                                <?php $__errorArgs = ['customer_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="alert alert-danger" style="margin-top:8px;"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            <div class="checkout-field">
                                <label for="checkout-customer-phone">Số điện thoại *</label>
                                <input id="checkout-customer-phone" type="text" name="customer_phone" value="<?php echo e(old('customer_phone', $checkout_phone ?? '')); ?>" placeholder="Số điện thoại" required>
                                <?php $__errorArgs = ['customer_phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="alert alert-danger" style="margin-top:8px;"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                        </div>

                        <p class="checkout-note">Email đăng nhập: <?php echo e($checkout_email ?? ''); ?></p>
                    </section>

                    <?php
                        $shippingMethod = old('shipping_method', $checkout_shipping_method ?? 'delivery');
                    ?>

                    <section class="checkout-section">
                        <h4 class="checkout-section-title">Hình thức giao hàng</h4>

                        <div class="checkout-radio-inline">
                            <label><input type="radio" name="shipping_method" value="delivery" <?php if($shippingMethod === 'delivery'): echo 'checked'; endif; ?>> Giao hàng tận nơi</label>
                            <label><input type="radio" name="shipping_method" value="pickup" <?php if($shippingMethod === 'pickup'): echo 'checked'; endif; ?>> Nhận hàng tại cửa hàng</label>
                        </div>

                        <div class="checkout-delivery-fields" data-delivery-fields <?php if($shippingMethod !== 'delivery'): ?> hidden <?php endif; ?>>
                            <div class="checkout-grid-2">
                                <div class="checkout-field">
                                    <label for="checkout-city">Tỉnh thành *</label>
                                    <select id="checkout-city" name="shipping_city">
                                        <option value="">Chọn tỉnh thành</option>
                                        <option value="ha_noi" <?php if(old('shipping_city', $checkout_shipping_city ?? '') === 'ha_noi'): echo 'selected'; endif; ?>>Hà Nội</option>
                                        <option value="ho_chi_minh" <?php if(old('shipping_city', $checkout_shipping_city ?? '') === 'ho_chi_minh'): echo 'selected'; endif; ?>>Thành phố Hồ Chí Minh</option>
                                        <option value="da_nang" <?php if(old('shipping_city', $checkout_shipping_city ?? '') === 'da_nang'): echo 'selected'; endif; ?>>Đà Nẵng</option>
                                    </select>
                                </div>

                                <div class="checkout-field">
                                    <label for="checkout-ward">Phường xã *</label>
                                    <input id="checkout-ward" type="text" name="shipping_ward" value="<?php echo e(old('shipping_ward', $checkout_shipping_ward ?? '')); ?>" placeholder="Chọn phường / xã">
                                </div>
                            </div>

                            <div class="checkout-field" style="margin-top:8px;">
                                <label for="checkout-street">Tên đường số nhà *</label>
                                <input id="checkout-street" type="text" name="shipping_street" value="<?php echo e(old('shipping_street', $checkout_shipping_street ?? '')); ?>" placeholder="Nhập tên đường / số nhà">
                            </div>

                            <div class="checkout-field" style="margin-top:8px;">
                                <label for="checkout-note">Yêu cầu khác (nếu có)</label>
                                <textarea id="checkout-note" name="shipping_note" placeholder="Nhập yêu cầu"><?php echo e(old('shipping_note', $checkout_shipping_note ?? '')); ?></textarea>
                            </div>

                            <div class="checkout-check-list">
                                <label><input id="other-receiver-toggle" data-other-receiver-toggle type="checkbox" name="other_receiver" value="1" <?php if(old('other_receiver')): echo 'checked'; endif; ?>> Gọi người khác nhận hàng (nếu có)</label>
                                <label><input type="checkbox" name="vat_invoice" value="1" <?php if(old('vat_invoice')): echo 'checked'; endif; ?>> Xuất hóa đơn công ty</label>
                            </div>

                            <div class="checkout-other-receiver" data-other-receiver-block <?php if(! old('other_receiver')): ?> hidden <?php endif; ?>>
                                <div class="checkout-radio-inline">
                                    <label><input type="radio" name="other_receiver_salutation" value="anh" <?php if(old('other_receiver_salutation', 'anh') === 'anh'): echo 'checked'; endif; ?>> Anh</label>
                                    <label><input type="radio" name="other_receiver_salutation" value="chi" <?php if(old('other_receiver_salutation') === 'chi'): echo 'checked'; endif; ?>> Chị</label>
                                </div>

                                <div class="checkout-grid-2">
                                    <div class="checkout-field">
                                        <label for="other-receiver-name">Họ và tên người nhận *</label>
                                        <input id="other-receiver-name" type="text" name="other_receiver_name" value="<?php echo e(old('other_receiver_name')); ?>" placeholder="Nhập họ và tên">
                                        <?php $__errorArgs = ['other_receiver_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <div class="alert alert-danger" style="margin-top:8px;"><?php echo e($message); ?></div>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>
                                    <div class="checkout-field">
                                        <label for="other-receiver-phone">Số điện thoại *</label>
                                        <input id="other-receiver-phone" type="text" name="other_receiver_phone" value="<?php echo e(old('other_receiver_phone')); ?>" placeholder="Nhập số điện thoại">
                                        <?php $__errorArgs = ['other_receiver_phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <div class="alert alert-danger" style="margin-top:8px;"><?php echo e($message); ?></div>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="checkout-pickup-fields" data-pickup-fields <?php if($shippingMethod !== 'pickup'): ?> hidden <?php endif; ?>>
                            <div class="checkout-grid-2">
                                <div class="checkout-field">
                                    <label for="pickup-city">Tỉnh thành</label>
                                    <select id="pickup-city" data-pickup-city name="pickup_city">
                                        <option value="ho_chi_minh" <?php if(old('pickup_city', 'ho_chi_minh') === 'ho_chi_minh'): echo 'selected'; endif; ?>>Thành phố Hồ Chí Minh</option>
                                        <option value="ha_noi" <?php if(old('pickup_city') === 'ha_noi'): echo 'selected'; endif; ?>>Hà Nội</option>
                                        <option value="da_nang" <?php if(old('pickup_city') === 'da_nang'): echo 'selected'; endif; ?>>Đà Nẵng</option>
                                    </select>
                                </div>
                                <div class="checkout-field">
                                    <label for="pickup-ward">Phường xã</label>
                                    <select id="pickup-ward" data-pickup-ward name="pickup_ward">
                                        <option value="">Tìm phường / xã</option>
                                    </select>
                                </div>
                            </div>

                            <div class="checkout-field" style="margin-top:8px;">
                                <input id="pickup-store-search" data-pickup-search type="text" placeholder="Tìm địa chỉ cửa hàng">
                            </div>

                            <div class="checkout-pickup-list" data-pickup-list></div>

                            <?php $__errorArgs = ['pickup_store_choice'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="alert alert-danger" style="margin-top:8px;"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    </section>

                    <section class="checkout-section">
                        <h4 class="checkout-section-title">Phương thức thanh toán</h4>

                        <label class="checkout-payment-option">
                            <input type="radio" name="payment_method" value="cod" <?php if(($checkout_payment_method ?? 'cod') === 'cod'): echo 'checked'; endif; ?>>
                            <span>
                                <strong>Thanh toán khi nhận hàng</strong>
                                <small>Thanh toán trực tiếp cho nhân viên giao hàng.</small>
                            </span>
                        </label>

                        <label class="checkout-payment-option">
                            <input type="radio" name="payment_method" value="bank_transfer" <?php if(($checkout_payment_method ?? 'cod') === 'bank_transfer'): echo 'checked'; endif; ?>>
                            <span>
                                <strong>Chuyển khoản ngân hàng</strong>
                                <small>Sau khi đặt hàng, chuyển khoản để xác nhận đơn.</small>
                            </span>
                        </label>

                        <?php $__errorArgs = ['payment_method'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="alert alert-danger" style="margin-top:8px;"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </section>

                    <section class="checkout-section">
                        <div class="checkout-summary-box">
                            <h4 class="checkout-summary-title">Chi tiết thanh toán</h4>

                            <div class="checkout-summary-row">
                                <span>Tiền hàng:</span>
                                <span><?php echo e(number_format((float) $cart_subtotal, 0, ',', '.')); ?> đ</span>
                            </div>
                            <div class="checkout-summary-row">
                                <span>Phí vận chuyển:</span>
                                <span><?php echo e(number_format((float) $cart_shipping_fee, 0, ',', '.')); ?> đ</span>
                            </div>
                            <div class="checkout-summary-row">
                                <span>Khuyến mãi:</span>
                                <span>0 đ</span>
                            </div>

                            <div class="checkout-coupon">
                                <input type="text" name="coupon_code" value="<?php echo e(old('coupon_code')); ?>" placeholder="Nhập mã khuyến mãi">
                                <button type="button">Áp dụng</button>
                            </div>

                            <div class="checkout-summary-row" style="padding-top:8px;border-top:1px solid #dce2f0;">
                                <span><strong>Tổng cộng:</strong></span>
                                <strong><?php echo e(number_format((float) $cart_total, 0, ',', '.')); ?> đ</strong>
                            </div>
                        </div>

                        <p class="checkout-policy">
                            Bằng việc tiến hành đặt mua hàng, bạn đồng ý với
                            <a href="#">Điều khoản sử dụng</a> và
                            <a href="#">Chính sách xử lý dữ liệu cá nhân</a> của Watch Store.
                        </p>

                        <button class="checkout-submit" type="submit">Thanh toán</button>
                    </section>
                </form>
            </div>
        </div>
    <?php endif; ?>

    <script>
        (() => {
            const toggle = document.querySelector('[data-other-receiver-toggle]');
            const block = document.querySelector('[data-other-receiver-block]');

            if (!toggle || !block) {
                return;
            }

            const fields = Array.from(block.querySelectorAll('input[type="text"]'));

            const syncState = () => {
                const isEnabled = toggle.checked;
                block.hidden = !isEnabled;

                fields.forEach((field) => {
                    field.disabled = !isEnabled;
                    field.required = isEnabled;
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

            if (
                shippingRadios.length === 0 ||
                !deliveryFields ||
                !pickupFields ||
                !pickupList ||
                !pickupCity ||
                !pickupWard ||
                !pickupSearch
            ) {
                return;
            }

            const pickupStores = [
                { city: 'ho_chi_minh', ward: 'an_khanh', wardLabel: 'Phường An Khánh', address: '11 Trần Não, Thủ Đức, Phường An Khánh, Thành phố Hồ Chí Minh' },
                { city: 'ho_chi_minh', ward: 'sai_gon', wardLabel: 'Phường Sài Gòn', address: '19 Đồng Khởi, Phường Sài Gòn, Thành phố Hồ Chí Minh' },
                { city: 'ho_chi_minh', ward: 'gia_dinh', wardLabel: 'Phường Gia Định', address: '3 Phan Đăng Lưu, Phường Gia Định, Thành phố Hồ Chí Minh' },
                { city: 'ho_chi_minh', ward: 'vinh_hoi', wardLabel: 'Phường Vĩnh Hội', address: '237 Khánh Hội, Phường Vĩnh Hội, Thành phố Hồ Chí Minh' },
                { city: 'ho_chi_minh', ward: 'tan_son_nhat', wardLabel: 'Phường Tân Sơn Nhất', address: '196 Hoàng Văn Thụ, Phường Tân Sơn Nhất, Thành phố Hồ Chí Minh' },
                { city: 'ho_chi_minh', ward: 'di_an', wardLabel: 'Phường Dĩ An', address: '16A Nguyễn An Ninh, Phường Dĩ An, Thành phố Hồ Chí Minh' },
                { city: 'ho_chi_minh', ward: 'vuon_lai', wardLabel: 'Phường Vườn Lài', address: '307 Đường 3/2, Phường Vườn Lài, Thành phố Hồ Chí Minh' },
                { city: 'ha_noi', ward: 'dong_da', wardLabel: 'Phường Đống Đa', address: '55 Xã Đàn, Phường Đống Đa, Hà Nội' },
                { city: 'ha_noi', ward: 'cau_giay', wardLabel: 'Phường Cầu Giấy', address: '122 Cầu Giấy, Phường Cầu Giấy, Hà Nội' },
                { city: 'da_nang', ward: 'hai_chau', wardLabel: 'Phường Hải Châu', address: '99 Lê Duẩn, Phường Hải Châu, Đà Nẵng' },
            ];

            const initialPickupStore = <?php echo json_encode(old('pickup_store_choice', $checkout_pickup_store_choice ?? ''), 512) ?>;
            let selectedPickupStore = typeof initialPickupStore === 'string' ? initialPickupStore : '';

            const normalizeText = (value) =>
                String(value || '')
                    .normalize('NFD')
                    .replace(/[\u0300-\u036f]/g, '')
                    .toLowerCase();

            const setFieldsDisabled = (container, disabled) => {
                Array.from(container.querySelectorAll('input, select, textarea')).forEach((field) => {
                    field.disabled = disabled;
                });
            };

            const currentShippingMethod = () => {
                const checked = shippingRadios.find((radio) => radio.checked);

                return checked ? checked.value : 'delivery';
            };

            const getStoresByCity = () => {
                const cityValue = pickupCity.value;

                return pickupStores.filter((store) => store.city === cityValue);
            };

            const refreshPickupWardOptions = () => {
                const cityStores = getStoresByCity();
                const uniqueWards = [];
                const seen = new Set();

                cityStores.forEach((store) => {
                    if (seen.has(store.ward)) {
                        return;
                    }

                    seen.add(store.ward);
                    uniqueWards.push({ value: store.ward, label: store.wardLabel });
                });

                const previousWard = pickupWard.value;
                pickupWard.innerHTML = '';

                const defaultOption = document.createElement('option');
                defaultOption.value = '';
                defaultOption.textContent = 'Tìm phường / xã';
                pickupWard.appendChild(defaultOption);

                uniqueWards.forEach((ward) => {
                    const option = document.createElement('option');
                    option.value = ward.value;
                    option.textContent = ward.label;
                    pickupWard.appendChild(option);
                });

                if (Array.from(pickupWard.options).some((option) => option.value === previousWard)) {
                    pickupWard.value = previousWard;
                } else {
                    pickupWard.value = '';
                }
            };

            const getFilteredStores = () => {
                const keyword = normalizeText(pickupSearch.value);
                const wardValue = pickupWard.value;

                return getStoresByCity().filter((store) => {
                    if (wardValue !== '' && store.ward !== wardValue) {
                        return false;
                    }

                    if (keyword !== '' && !normalizeText(store.address).includes(keyword)) {
                        return false;
                    }

                    return true;
                });
            };

            const renderPickupStores = () => {
                pickupList.innerHTML = '';
                const filteredStores = getFilteredStores();

                if (filteredStores.length === 0) {
                    const emptyState = document.createElement('div');
                    emptyState.className = 'checkout-pickup-empty';
                    emptyState.textContent = 'Không tìm thấy cửa hàng phù hợp.';
                    pickupList.appendChild(emptyState);
                    return;
                }

                filteredStores.forEach((store) => {
                    const label = document.createElement('label');
                    label.className = 'checkout-pickup-item';

                    const input = document.createElement('input');
                    input.type = 'radio';
                    input.name = 'pickup_store_choice';
                    input.value = store.address;
                    input.checked = selectedPickupStore === store.address;

                    input.addEventListener('change', () => {
                        selectedPickupStore = store.address;
                    });

                    const text = document.createElement('span');
                    text.textContent = store.address;

                    label.appendChild(input);
                    label.appendChild(text);
                    pickupList.appendChild(label);
                });
            };

            const syncShippingUI = () => {
                const isPickup = currentShippingMethod() === 'pickup';

                deliveryFields.hidden = isPickup;
                pickupFields.hidden = !isPickup;

                setFieldsDisabled(deliveryFields, isPickup);
                setFieldsDisabled(pickupFields, !isPickup);

                const otherReceiverToggle = document.querySelector('[data-other-receiver-toggle]');
                if (otherReceiverToggle instanceof HTMLInputElement) {
                    otherReceiverToggle.dispatchEvent(new Event('change'));
                }
            };

            refreshPickupWardOptions();
            renderPickupStores();
            syncShippingUI();

            shippingRadios.forEach((radio) => {
                radio.addEventListener('change', syncShippingUI);
            });

            pickupCity.addEventListener('change', () => {
                refreshPickupWardOptions();
                renderPickupStores();
            });

            pickupWard.addEventListener('change', () => {
                renderPickupStores();
            });

            pickupSearch.addEventListener('input', () => {
                renderPickupStores();
            });
        })();
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\duyih\Downloads\chuyên đề 1\Webbandongho moi\resources\views\cart\checkout.blade.php ENDPATH**/ ?>