

<?php $__env->startSection('title', 'Giỏ hàng'); ?>
<?php $__env->startSection('subtitle', 'Danh sách sản phẩm bạn đã chọn trước khi tạo đơn'); ?>

<?php $__env->startSection('header_actions'); ?>
    <a class="ghost-btn" href="<?php echo e(route('products.index')); ?>">Tiếp tục mua hàng</a>
    <?php if(!empty($cart_items)): ?>
        <a class="ghost-btn" href="<?php echo e(route('cart.checkout')); ?>">Thanh toán</a>
    <?php else: ?>
        <button class="ghost-btn" type="button" disabled>Thanh toán</button>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="table-card">
        <?php if(empty($cart_items)): ?>
            <div class="page-panel">
                <p class="muted-note">Giỏ hàng của bạn đang trống.</p>
            </div>
        <?php else: ?>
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
                    <?php $__currentLoopData = $cart_items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td>
                                <div class="cart-product-cell">
                                    <span class="cart-product-media">
                                        <?php if(($item['image_url'] ?? '') !== ''): ?>
                                            <img class="cart-product-thumb" src="<?php echo e($item['image_url']); ?>" alt="<?php echo e($item['name']); ?>" loading="lazy">
                                        <?php else: ?>
                                            <span class="cart-product-fallback">SP</span>
                                        <?php endif; ?>
                                    </span>
                                    <p class="cart-product-name"><?php echo e($item['name']); ?></p>
                                </div>
                            </td>
                            <td>
                                <form class="cart-qty-control" method="POST" action="<?php echo e(route('cart.update')); ?>">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="action" value="adjust_cart_quantity">
                                    <input type="hidden" name="slug" value="<?php echo e($item['slug']); ?>">
                                    <button class="cart-qty-btn" type="submit" name="direction" value="decrease" aria-label="Giảm số lượng">-</button>
                                    <span class="cart-qty-value"><?php echo e($item['quantity']); ?></span>
                                    <button class="cart-qty-btn" type="submit" name="direction" value="increase" aria-label="Tăng số lượng">+</button>
                                </form>
                            </td>
                            <td><?php echo e(number_format((float) $item['unit_price'], 0, ',', '.')); ?> VND</td>
                            <td><?php echo e(number_format((float) $item['unit_price'] * (int) $item['quantity'], 0, ',', '.')); ?> VND</td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>

    <div class="cart-summary">
        <div class="summary-item">
            <p class="label">Tạm tính</p>
            <p class="value"><?php echo e(number_format((float) $cart_subtotal, 0, ',', '.')); ?> VND</p>
        </div>
        <div class="summary-item">
            <p class="label">Phí vận chuyển</p>
            <p class="value"><?php echo e(number_format((float) $cart_shipping_fee, 0, ',', '.')); ?> VND</p>
        </div>
        <div class="summary-item">
            <p class="label">Tổng cộng</p>
            <p class="value"><?php echo e(number_format((float) $cart_total, 0, ',', '.')); ?> VND</p>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\duyih\Downloads\chuyên đề 1\Webbandongho moi\resources\views\cart\index.blade.php ENDPATH**/ ?>