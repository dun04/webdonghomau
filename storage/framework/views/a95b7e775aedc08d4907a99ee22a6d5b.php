

<?php $__env->startSection('title', 'Quản lý đánh giá'); ?>
<?php $__env->startSection('subtitle', 'Theo dõi và quản lý đánh giá sản phẩm từ khách hàng'); ?>

<?php $__env->startSection('header_actions'); ?>
    <a class="ghost-btn" href="<?php echo e(route('products.index')); ?>">Xem sản phẩm</a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-panel">
        <form method="GET" action="<?php echo e(route('reviews.index')); ?>" class="admin-form">
            <div class="admin-form-columns">
                <div class="form-group">
                    <label>Tìm kiếm</label>
                    <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Nội dung, sản phẩm, khách hàng, mã đơn">
                </div>
                <div class="form-group">
                    <label>Số sao</label>
                    <select name="rating">
                        <option value="">Tất cả</option>
                        <?php for($i = 5; $i >= 1; $i--): ?>
                            <option value="<?php echo e($i); ?>" <?php if((string) request('rating') === (string) $i): echo 'selected'; endif; ?>><?php echo e($i); ?> sao</option>
                        <?php endfor; ?>
                    </select>
                </div>
            </div>

            <div class="summary-actions">
                <button class="ghost-btn" type="submit">Lọc dữ liệu</button>
            </div>
        </form>
    </div>

    <div class="table-card">
        <?php if (isset($component)) { $__componentOriginal163c8ba6efb795223894d5ffef5034f5 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal163c8ba6efb795223894d5ffef5034f5 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table','data' => ['headers' => ['Đơn hàng', 'Sản phẩm', 'Khách hàng', 'Đánh giá', 'Nội dung', 'Ngày tạo', 'Hành động']]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['headers' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['Đơn hàng', 'Sản phẩm', 'Khách hàng', 'Đánh giá', 'Nội dung', 'Ngày tạo', 'Hành động'])]); ?>
            <?php $__empty_1 = true; $__currentLoopData = $reviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $review): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($review->order?->order_number ?? '-'); ?></td>
                    <td><?php echo e($review->product?->name ?? '-'); ?></td>
                    <td><?php echo e($review->customer?->name ?? ($review->customer?->email ?? '-')); ?></td>
                    <td>
                        <span style="color:#d4a63f;font-weight:700;"><?php echo e(str_repeat('★', max(1, min(5, (int) $review->rating)))); ?></span>
                    </td>
                    <td><?php echo e(trim((string) $review->comment) !== '' ? $review->comment : '-'); ?></td>
                    <td><?php echo e(optional($review->created_at)->format('d/m/Y H:i')); ?></td>
                    <td>
                        <form method="POST" action="<?php echo e(route('reviews.destroy', $review)); ?>" onsubmit="return confirm('Bạn có chắc muốn xóa đánh giá này?');">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button class="danger-btn" type="submit">Xóa</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="7">Chưa có đánh giá nào.</td>
                </tr>
            <?php endif; ?>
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
        <?php echo e($reviews->links()); ?>

    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\duyih\Downloads\chuyên đề 1\Webbandongho moi\resources\views\reviews\index.blade.php ENDPATH**/ ?>