

<?php $__env->startSection('title', 'Quản lý người dùng'); ?>
<?php $__env->startSection('subtitle', 'Danh sách tài khoản và trạng thái hoạt động'); ?>

<?php $__env->startSection('content'); ?>
    <?php
        $isTrashedView = request()->boolean('trashed');
    ?>

    <div class="summary-actions" style="margin-bottom: 12px;">
        <a class="ghost-btn" href="<?php echo e(route('users.index')); ?>">Đang hiển thị</a>
        <a class="ghost-btn" href="<?php echo e(route('users.index', ['trashed' => 1])); ?>">Đã xóa mềm</a>
    </div>

    <div class="page-panel" style="margin-bottom: 12px;">
        <form method="GET" action="<?php echo e(route('users.index')); ?>" class="admin-form">
            <?php if($isTrashedView): ?>
                <input type="hidden" name="trashed" value="1">
            <?php endif; ?>
            <div class="admin-form-columns">
                <div class="field">
                    <label for="search">Tìm kiếm người dùng</label>
                    <input id="search" type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Tên, username, email, số điện thoại">
                </div>
                <div class="field" style="display: flex; align-items: end; gap: 8px;">
                    <button class="ghost-btn" type="submit">Tìm</button>
                    <a class="ghost-btn" href="<?php echo e($isTrashedView ? route('users.index', ['trashed' => 1]) : route('users.index')); ?>">Xóa lọc</a>
                </div>
            </div>
        </form>
    </div>

    <div class="table-card">
        <?php if (isset($component)) { $__componentOriginal163c8ba6efb795223894d5ffef5034f5 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal163c8ba6efb795223894d5ffef5034f5 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table','data' => ['headers' => ['Họ tên', 'Username', 'Email', 'Số điện thoại', 'Vai trò', 'Trạng thái', 'Hành động']]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['headers' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['Họ tên', 'Username', 'Email', 'Số điện thoại', 'Vai trò', 'Trạng thái', 'Hành động'])]); ?>
            <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($user->name); ?></td>
                    <td><?php echo e($user->username); ?></td>
                    <td><?php echo e($user->email); ?></td>
                    <td><?php echo e($user->phone ?: '-'); ?></td>
                    <td><?php echo e($user->isAdmin() ? 'Quản trị viên' : 'Người dùng'); ?></td>
                    <td><?php echo e($user->trashed() ? 'Đã xóa mềm' : 'Đang hoạt động'); ?></td>
                    <td>
                        <div class="admin-inline-actions">
                            <?php if($user->trashed()): ?>
                                <form method="POST" action="<?php echo e(route('users.restore', $user->id)); ?>">
                                    <?php echo csrf_field(); ?>
                                    <button class="ghost-btn" type="submit">Khôi phục</button>
                                </form>
                            <?php else: ?>
                                <a class="ghost-btn" href="<?php echo e(route('users.edit', $user)); ?>">Sửa</a>
                                <form method="POST" action="<?php echo e(route('users.destroy', $user)); ?>" onsubmit="return confirm('Xóa mềm người dùng này?');">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button class="danger-btn" type="submit">Xóa</button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="7" class="muted-note">Không có người dùng phù hợp.</td>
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
        <?php echo e($users->links()); ?>

    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\duyih\Downloads\chuyên đề 1\Webbandongho moi\resources\views\users\index.blade.php ENDPATH**/ ?>