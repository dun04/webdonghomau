

<?php
    $isAdmin = (bool) ($is_admin ?? false);
    $selectedBrand = $selected_brand ?? null;
    $selectedCategory = $selected_category ?? null;
    $userSubtitle = 'Danh sách đồng hồ hiện có trong cửa hàng';

    if ($selectedBrand && $selectedCategory) {
        $userSubtitle = 'Sản phẩm thương hiệu ' . $selectedBrand->name . ' trong danh mục ' . $selectedCategory->name;
    } elseif ($selectedBrand) {
        $userSubtitle = 'Sản phẩm thuộc thương hiệu ' . $selectedBrand->name;
    } elseif ($selectedCategory) {
        $userSubtitle = 'Sản phẩm thuộc danh mục ' . $selectedCategory->name;
    }
?>

<?php $__env->startSection('title', $isAdmin ? 'Quản lý sản phẩm' : 'Sản phẩm'); ?>
<?php $__env->startSection('subtitle', $isAdmin ? 'Quản lý danh sách đồng hồ' : $userSubtitle); ?>

<?php $__env->startSection('header_actions'); ?>
    <?php if($isAdmin): ?>
        <a class="ghost-btn" href="<?php echo e(route('products.create')); ?>">Thêm sản phẩm</a>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <?php if($isAdmin): ?>
        <div class="page-panel">
            <div class="summary-actions" style="margin-bottom: 14px;">
                <a class="ghost-btn" href="<?php echo e(route('products.index')); ?>">Đang bán</a>
                <a class="ghost-btn" href="<?php echo e(route('products.index', ['trashed' => 1])); ?>">Đã xóa mềm</a>
            </div>

            <form method="GET" action="<?php echo e(route('products.index')); ?>" class="admin-form">
                <div class="admin-form-columns">
                <div class="form-group">
                    <label>Tìm kiếm</label>
                    <input type="text" name="search" value="<?php echo e(request('search', request('q'))); ?>" placeholder="Tên hoặc slug">
                </div>
                <div class="form-group">
                    <label>Trạng thái</label>
                    <select name="status">
                        <option value="">Tất cả</option>
                        <option value="draft" <?php if(request('status') === 'draft'): echo 'selected'; endif; ?>>Bản nháp</option>
                        <option value="published" <?php if(request('status') === 'published'): echo 'selected'; endif; ?>>Đang bán</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Giá từ</label>
                    <input type="number" name="price_min" value="<?php echo e(request('price_min')); ?>">
                </div>
                <div class="form-group">
                    <label>Giá đến</label>
                    <input type="number" name="price_max" value="<?php echo e(request('price_max')); ?>">
                </div>
                <div class="form-group">
                    <label>Sắp xếp</label>
                    <select name="sort">
                        <option value="latest" <?php if(request('sort', 'latest') === 'latest'): echo 'selected'; endif; ?>>Mới nhất</option>
                        <option value="price_asc" <?php if(request('sort') === 'price_asc'): echo 'selected'; endif; ?>>Giá tăng dần</option>
                        <option value="price_desc" <?php if(request('sort') === 'price_desc'): echo 'selected'; endif; ?>>Giá giảm dần</option>
                        <option value="sold_desc" <?php if(request('sort') === 'sold_desc'): echo 'selected'; endif; ?>>Bán chạy</option>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table','data' => ['headers' => ['Ảnh', 'Tên sản phẩm', 'Thương hiệu', 'Giá', 'Tồn kho', 'Trạng thái', 'Đã bán', 'Hành động']]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['headers' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['Ảnh', 'Tên sản phẩm', 'Thương hiệu', 'Giá', 'Tồn kho', 'Trạng thái', 'Đã bán', 'Hành động'])]); ?>
                <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        $productImage = trim((string) ($product->image ?? ''));
                        $normalizedImage = str_replace('\\', '/', $productImage);
                        $imageUrl = '';

                        if ($normalizedImage !== '') {
                            if (preg_match('/^https?:\/\//i', $normalizedImage) === 1 || str_starts_with($normalizedImage, '/')) {
                                $imageUrl = $normalizedImage;
                            } else {
                                if (str_starts_with($normalizedImage, 'public/')) {
                                    $normalizedImage = substr($normalizedImage, 7);
                                }

                                if (str_starts_with($normalizedImage, 'storage/')) {
                                    $imageUrl = asset($normalizedImage);
                                } else {
                                    $imageUrl = asset('storage/' . ltrim($normalizedImage, '/'));
                                }
                            }
                        }
                    ?>
                    <tr>
                        <td>
                            <?php if($imageUrl !== ''): ?>
                                <img src="<?php echo e($imageUrl); ?>" alt="<?php echo e($product->name); ?>" style="width:64px;height:64px;object-fit:cover;border-radius:14px;">
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                        <td><?php echo e($product->name); ?></td>
                        <td><?php echo e($product->brand?->name ?? '-'); ?></td>
                        <td><?php echo e(number_format($product->price, 0, ',', '.')); ?> đ</td>
                        <td><?php echo e((int) $product->stock); ?></td>
                        <td><?php if (isset($component)) { $__componentOriginal8c81617a70e11bcf247c4db924ab1b62 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-badge','data' => ['status' => $product->status]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($product->status)]); ?>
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
                        <td><?php echo e($product->order_items_count); ?></td>
                        <td>
                            <div class="admin-inline-actions">
                                <?php if($product->trashed()): ?>
                                    <form method="POST" action="<?php echo e(route('products.restore', $product->id)); ?>">
                                        <?php echo csrf_field(); ?>
                                        <button class="ghost-btn" type="submit">Khôi phục</button>
                                    </form>
                                <?php else: ?>
                                    <a class="ghost-btn" href="<?php echo e(route('products.edit', $product)); ?>">Sửa</a>
                                    <form method="POST" action="<?php echo e(route('products.destroy', $product)); ?>">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button class="danger-btn" type="submit">Xóa</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="8">Không có sản phẩm phù hợp.</td></tr>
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
    <?php else: ?>
        <?php if(request()->boolean('apply_filter') && ($selectedBrand || $selectedCategory)): ?>
            <div class="page-panel" style="margin-bottom: 12px;">
                <p class="muted-note" style="margin-top: 0;">Đang hiển thị theo bộ lọc bạn chọn từ trang thương hiệu hoặc danh mục.</p>
                <div class="summary-actions" style="margin-top: 10px;">
                    <?php if($selectedBrand): ?>
                        <span class="pill">Thương hiệu: <?php echo e($selectedBrand->name); ?></span>
                    <?php endif; ?>
                    <?php if($selectedCategory): ?>
                        <span class="pill">Danh mục: <?php echo e($selectedCategory->name); ?></span>
                    <?php endif; ?>
                    <a class="ghost-btn" href="<?php echo e(route('products.index')); ?>">Xóa bộ lọc</a>
                </div>
            </div>
        <?php endif; ?>

        <?php echo $__env->make('products.partials.card-grid', ['products' => $products], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php endif; ?>

    <div class="pagination">
        <?php echo e($products->links()); ?>

    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\duyih\Downloads\chuyên đề 1\Webbandongho moi\resources\views/products/index.blade.php ENDPATH**/ ?>