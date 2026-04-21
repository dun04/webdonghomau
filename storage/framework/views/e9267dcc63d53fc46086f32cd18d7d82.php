

<?php
    $isAdmin = (bool) ($is_admin ?? false);
    $selectedBrand = $selected_brand ?? null;
?>

<?php $__env->startSection('title', $isAdmin ? 'Quản lý thương hiệu' : 'Thương hiệu'); ?>
<?php $__env->startSection('subtitle', $isAdmin ? 'Quản lý danh sách thương hiệu đồng hồ' : 'Thông tin nhanh về các hãng đồng hồ đang có tại cửa hàng'); ?>

<?php $__env->startSection('header_actions'); ?>
    <?php if($isAdmin): ?>
        <a class="ghost-btn" href="<?php echo e(route('brands.create')); ?>">Thêm thương hiệu</a>
    <?php else: ?>
        <a class="ghost-btn" href="<?php echo e(route('brands.index')); ?>">Xem tất cả sản phẩm</a>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <?php if($isAdmin): ?>
        <div class="summary-actions" style="margin-bottom: 12px;">
            <a class="ghost-btn" href="<?php echo e(route('brands.index')); ?>">Đang hiển thị</a>
            <a class="ghost-btn" href="<?php echo e(route('brands.index', ['trashed' => 1])); ?>">Đã xóa mềm</a>
        </div>

        <div class="table-card">
            <?php if (isset($component)) { $__componentOriginal163c8ba6efb795223894d5ffef5034f5 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal163c8ba6efb795223894d5ffef5034f5 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table','data' => ['headers' => ['Tên thương hiệu', 'Ảnh', 'Quốc gia', 'Dòng chính', 'Trạng thái', 'Số sản phẩm', 'Hành động']]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['headers' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['Tên thương hiệu', 'Ảnh', 'Quốc gia', 'Dòng chính', 'Trạng thái', 'Số sản phẩm', 'Hành động'])]); ?>
                <?php $__currentLoopData = $brands; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $brand): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($brand->name); ?></td>
                        <td>
                            <?php if($brand->image_url !== ''): ?>
                                <img src="<?php echo e($brand->image_url); ?>" alt="<?php echo e($brand->name); ?>" style="width:48px;height:48px;border-radius:10px;object-fit:cover;border:1px solid rgba(36,87,245,.22);background:#fff;">
                            <?php else: ?>
                                <span class="pill">Chưa có ảnh</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo e($brand->country ?: '-'); ?></td>
                        <td><?php echo e($brand->line ?: '-'); ?></td>
                        <td><?php if (isset($component)) { $__componentOriginal8c81617a70e11bcf247c4db924ab1b62 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-badge','data' => ['status' => $brand->status]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($brand->status)]); ?>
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
                        <td><?php echo e($brand->products_count); ?></td>
                        <td>
                            <div class="admin-inline-actions">
                                <?php if($brand->trashed()): ?>
                                    <form method="POST" action="<?php echo e(route('brands.restore', $brand->id)); ?>">
                                        <?php echo csrf_field(); ?>
                                        <button class="ghost-btn" type="submit">Khôi phục</button>
                                    </form>
                                <?php else: ?>
                                    <a class="ghost-btn" href="<?php echo e(route('brands.edit', $brand)); ?>">Sửa</a>
                                    <form method="POST" action="<?php echo e(route('brands.destroy', $brand)); ?>">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button class="danger-btn" type="submit">Xóa</button>
                                    </form>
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
            <?php echo e($brands->links()); ?>

        </div>
    <?php else: ?>
        <div class="category-grid">
            <?php $__empty_1 = true; $__currentLoopData = $brands; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $brand): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <article class="note-card">
                    <div style="margin-bottom: 12px;">
                        <?php if($brand->image_url !== ''): ?>
                            <img src="<?php echo e($brand->image_url); ?>" alt="<?php echo e($brand->name); ?>" style="width:100%;max-width:180px;height:110px;border-radius:12px;object-fit:contain;border:1px solid rgba(36,87,245,.2);background:#fff;padding:8px;">
                        <?php else: ?>
                            <div style="width:100%;max-width:180px;height:110px;border-radius:12px;border:1px dashed rgba(36,87,245,.35);display:flex;align-items:center;justify-content:center;font-size:34px;font-weight:800;color:#2457f5;background:rgba(255,255,255,.7);">
                                <?php echo e(\Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($brand->name, 0, 1))); ?>

                            </div>
                        <?php endif; ?>
                    </div>
                    <h4><?php echo e($brand->name); ?></h4>
                    <p><strong>Quốc gia:</strong> <?php echo e($brand->country ?: 'Đang cập nhật'); ?></p>
                    <p><?php echo e($brand->line ?: 'Watch Collection'); ?>. <?php echo e($brand->note ?: 'Thông tin thương hiệu đang được cập nhật.'); ?></p>
                    <p><strong>Hiện có:</strong> <?php echo e($brand->products_count); ?> mẫu thuộc thương hiệu <?php echo e($brand->name); ?></p>
                    <div class="summary-actions" style="margin-top: 12px;">
                        <a class="ghost-btn" href="<?php echo e(route('brands.index', ['brand' => $brand->slug, 'apply_filter' => 1])); ?>">Lọc theo thương hiệu</a>
                    </div>
                </article>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="page-panel">
                    <p class="muted-note">Chưa có thương hiệu phù hợp.</p>
                </div>
            <?php endif; ?>
        </div>

        <div class="pagination">
            <?php echo e($brands->links()); ?>

        </div>

        <?php if(request()->boolean('apply_filter') && $selectedBrand): ?>
            <div class="page-panel" style="margin-bottom: 12px;">
                <p class="muted-note" style="margin-top: 0;">Đang hiển thị sản phẩm của thương hiệu bạn chọn.</p>
                <div class="summary-actions" style="margin-top: 10px;">
                    <span class="pill">Thương hiệu: <?php echo e($selectedBrand->name); ?></span>
                    <a class="ghost-btn" href="<?php echo e(route('brands.index')); ?>">Xóa bộ lọc</a>
                </div>
            </div>
        <?php endif; ?>

        <div class="section-head" style="margin-top: 2px;">
            <div>
                <h3 style="font-size: 22px;">Sản phẩm</h3>
                <p>
                    <?php if(request()->boolean('apply_filter') && $selectedBrand): ?>
                        Danh sách sản phẩm theo thương hiệu <?php echo e($selectedBrand->name); ?>.
                    <?php else: ?>
                        Hiển thị tất cả sản phẩm như trang sản phẩm.
                    <?php endif; ?>
                </p>
            </div>
        </div>

        <?php if($products): ?>
            <?php echo $__env->make('products.partials.card-grid', [
                'products' => $products,
                'emptyMessage' => 'Không có sản phẩm phù hợp với bộ lọc thương hiệu.',
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <div class="pagination">
                <?php echo e($products->links()); ?>

            </div>
        <?php endif; ?>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\duyih\Downloads\chuyên đề 1\Webbandongho moi\resources\views/brands/index.blade.php ENDPATH**/ ?>