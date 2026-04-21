

<?php $__env->startSection('title', 'Thêm thương hiệu'); ?>
<?php $__env->startSection('subtitle', 'Tạo thương hiệu mới'); ?>

<?php $__env->startSection('header_actions'); ?>
    <a class="ghost-btn" href="<?php echo e(route('brands.index')); ?>">Quay lại danh sách</a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-panel">
        <form method="POST" action="<?php echo e(route('brands.store')); ?>" class="admin-form">
            <?php echo $__env->make('brands.form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </form>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\duyih\Downloads\chuyên đề 1\Webbandongho moi\resources\views\brands\create.blade.php ENDPATH**/ ?>