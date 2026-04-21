

<?php $__env->startSection('title', 'Cập nhật danh mục'); ?>
<?php $__env->startSection('subtitle', 'Cập nhật danh mục'); ?>

<?php $__env->startSection('header_actions'); ?>
    <a class="ghost-btn" href="<?php echo e(route('categories.index')); ?>">Quay lại danh sách</a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-panel">
        <form method="POST" action="<?php echo e(route('categories.update', $category)); ?>" class="admin-form">
            <?php echo method_field('PUT'); ?>
            <?php echo $__env->make('categories.form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </form>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\duyih\Downloads\chuyên đề 1\Webbandongho moi\resources\views\categories\edit.blade.php ENDPATH**/ ?>