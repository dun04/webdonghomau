

<?php
    $isAdmin = (bool) ($is_admin ?? false);
?>

<?php $__env->startSection('title', $isAdmin ? 'Quản lý đơn hàng' : 'Đơn hàng của tôi'); ?>
<?php $__env->startSection('subtitle', $isAdmin ? 'Quản lý đơn hàng' : 'Theo dõi trạng thái các đơn hàng theo tài khoản hiện tại'); ?>

<?php $__env->startSection('header_actions'); ?>
    <?php if($isAdmin): ?>
        <a class="ghost-btn" href="<?php echo e(route('orders.create')); ?>">Tạo đơn hàng</a>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <?php if($isAdmin): ?>
        <div class="page-panel" style="margin-bottom: 12px;">
            <form method="GET" action="<?php echo e(route('orders.index')); ?>" class="admin-form">
                <div class="admin-form-columns">
                    <div class="form-group">
                        <label for="search">Tìm kiếm đơn hàng</label>
                        <input
                            id="search"
                            type="text"
                            name="search"
                            value="<?php echo e(request('search')); ?>"
                            placeholder="Mã đơn, khách hàng, email, số điện thoại, trạng thái, sản phẩm"
                        >
                    </div>
                    <div class="form-group" style="display: flex; align-items: end; gap: 8px;">
                        <button class="ghost-btn" type="submit">Tìm</button>
                        <a class="ghost-btn" href="<?php echo e(route('orders.index')); ?>">Xóa lọc</a>
                    </div>
                </div>
            </form>
        </div>
    <?php endif; ?>

    <div class="table-card">
        <?php if (isset($component)) { $__componentOriginal163c8ba6efb795223894d5ffef5034f5 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal163c8ba6efb795223894d5ffef5034f5 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table','data' => ['headers' => ['Mã đơn', 'Khách hàng', 'Tổng tiền', 'Thanh toán', 'Trạng thái', 'Sản phẩm', 'Chi tiết']]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['headers' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['Mã đơn', 'Khách hàng', 'Tổng tiền', 'Thanh toán', 'Trạng thái', 'Sản phẩm', 'Chi tiết'])]); ?>
            <?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $paymentMethod = strtolower(trim((string) ($order->payment_method ?? 'cod')));
                    $paymentLabel = $paymentMethod === 'bank_transfer' ? 'Chuyển khoản' : 'Thanh toán khi nhận hàng';
                ?>
                <tr>
                    <td><?php echo e($order->order_number); ?></td>
                    <td><?php echo e($order->customer?->name); ?></td>
                    <td><?php echo e(number_format($order->total, 0, ',', '.')); ?> đ</td>
                    <td><?php echo e($paymentLabel); ?></td>
                    <td><?php if (isset($component)) { $__componentOriginal8c81617a70e11bcf247c4db924ab1b62 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-badge','data' => ['status' => $order->status]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($order->status)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8c81617a70e11bcf247c4db924ab1b62)): ?>
<?php $attributes = $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62; ?>
<?php unset($__attributesOriginal8c81617a70e11bcf247c4db924ab1b62); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8c81617a70e11bcf247c4db924ab1b62)): ?>
<?php $component = $__componentOriginal8c81617a70e11bcf247c4db924ab1b62; ?>
<?php unset($__componentOriginal8c81617a70e11bcf247c4db924ab1b62); ?>
<?php endif; ?></td>
                    <td><?php echo e($order->items->count()); ?></td>
                    <td>
                        <div class="admin-inline-actions">
                            <a class="ghost-btn" href="<?php echo e(route('orders.show', $order)); ?>">Xem</a>
                            <?php if($isAdmin): ?>
                                <a class="ghost-btn" href="<?php echo e(route('orders.edit', $order)); ?>">Sửa</a>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal163c8ba6efb795223894d5ffef5034f5)): ?>
<?php $attributes = $__attributesOriginal163c8ba6efb795223894d5ffef5034f5; ?>
<?php unset($__attributesOriginal163c8ba6efb795223894d5ffef5034f5); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal163c8ba6efb795223894d5ffef5034f5)): ?>
<?php $component = $__componentOriginal163c8ba6efb795223894d5ffef5034f5; ?>
<?php unset($__componentOriginal163c8ba6efb795223894d5ffef5034f5); ?>
<?php endif; ?>
    </div>

    <div class="pagination">
        <?php echo e($orders->links()); ?>

    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\duyih\Downloads\chuyên đề 1\Webbandongho moi\resources\views/orders/index.blade.php ENDPATH**/ ?>