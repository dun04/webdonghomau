

<?php $__env->startSection('title', 'Cập nhật sản phẩm'); ?>
<?php $__env->startSection('subtitle', 'Cập nhật thông tin sản phẩm'); ?>

<?php $__env->startSection('header_actions'); ?>
    <a class="ghost-btn" href="<?php echo e(route('products.index')); ?>">Quay lại danh sách</a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-panel">
        <form method="POST" action="<?php echo e(route('products.update', $product)); ?>" enctype="multipart/form-data" class="admin-form">
            <?php echo method_field('PUT'); ?>
            <?php echo $__env->make('products.form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </form>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\duyih\Downloads\chuyên đề 1\Webbandongho moi\resources\views/products/edit.blade.php ENDPATH**/ ?>