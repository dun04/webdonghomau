

<?php
    $isAdminView = ($mode ?? 'user') === 'admin';
?>

<?php $__env->startSection('title', $isAdminView ? 'Trang quản trị' : 'Trang chủ'); ?>
<?php $__env->startSection('subtitle', $isAdminView ? 'Tổng quan hoạt động cửa hàng đồng hồ' : 'Khám phá sản phẩm và danh mục nổi bật'); ?>

<?php $__env->startSection('header_actions'); ?>
    <?php if($isAdminView): ?>
        <a class="ghost-btn" href="<?php echo e(route('products.index')); ?>">Quản lý sản phẩm</a>
    <?php else: ?>
        <a class="ghost-btn" href="<?php echo e(route('products.index')); ?>">Mua sắm ngay</a>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <?php if($isAdminView): ?>
        <div class="grid-4">
            <article class="stat-card">
                <div class="label">Sản phẩm</div>
                <div class="value"><?php echo e($total_products); ?></div>
                <div class="note">Số lượng sản phẩm hiện có trong hệ thống.</div>
            </article>
            <article class="stat-card">
                <div class="label">Đơn hàng</div>
                <div class="value"><?php echo e($total_orders); ?></div>
                <div class="note">Tổng số đơn hàng đã được ghi nhận.</div>
            </article>
            <article class="stat-card">
                <div class="label">Doanh thu</div>
                <div class="value"><?php echo e(number_format($total_revenue, 0, ',', '.')); ?> đ</div>
                <div class="note">Tổng doanh thu tính theo đơn hàng.</div>
            </article>
            <article class="stat-card">
                <div class="label">Sản phẩm bán chạy</div>
                <div class="value"><?php echo e($top_product?->name ?? 'N/A'); ?></div>
                <div class="note"><?php echo e($top_product?->order_items_count ?? 0); ?> lượt bán</div>
            </article>
        </div>

        <div class="section-head" style="margin-top: 12px;">
            <div>
                <h3><?php echo e($new_products->count()); ?> sản phẩm mới</h3>
                <p>Danh sách sản phẩm vừa được thêm gần đây.</p>
            </div>
        </div>

        <div class="table-card">
            <?php if (isset($component)) { $__componentOriginal163c8ba6efb795223894d5ffef5034f5 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal163c8ba6efb795223894d5ffef5034f5 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table','data' => ['headers' => ['Ảnh', 'Tên sản phẩm', 'Danh mục', 'Giá', 'Trạng thái']]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['headers' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['Ảnh', 'Tên sản phẩm', 'Danh mục', 'Giá', 'Trạng thái'])]); ?>
                <?php $__currentLoopData = $new_products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $productImage = trim((string) ($product->image_url ?? ''));
                    ?>
                    <tr>
                        <td>
                            <?php if($productImage !== ''): ?>
                                <img src="<?php echo e($productImage); ?>" alt="<?php echo e($product->name); ?>" style="width:56px;height:56px;object-fit:cover;border-radius:12px;">
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                        <td><?php echo e($product->name); ?></td>
                        <td><?php echo e($product->category?->name ?? '-'); ?></td>
                        <td><?php echo e(number_format($product->price, 0, ',', '.')); ?> đ</td>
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
    <?php else: ?>
        <section id="overview" class="hero">
            <div class="hero-banner" data-hero-banner>
                <div class="hero-track" data-hero-track>
                    <?php $__currentLoopData = ($hero_banners ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $banner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <article class="hero-slide" data-hero-slide>
                            <img src="<?php echo e($banner['src']); ?>" alt="<?php echo e($banner['alt']); ?>" loading="<?php echo e($index === 0 ? 'eager' : 'lazy'); ?>">
                        </article>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                <div class="hero-caption">
                    <strong>Bộ sưu tập đồng hồ nổi bật</strong>
                    <span>Hãy mua ngay</span>
                </div>

                <button class="hero-nav-btn prev" type="button" data-hero-prev aria-label="Ảnh trước">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M15 18l-6-6 6-6"></path>
                    </svg>
                </button>
                <button class="hero-nav-btn next" type="button" data-hero-next aria-label="Ảnh tiếp theo">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M9 18l6-6-6-6"></path>
                    </svg>
                </button>

                <div class="hero-dots" aria-label="Điều hướng banner">
                    <?php $__currentLoopData = ($hero_banners ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $banner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <button class="hero-dot <?php echo e($index === 0 ? 'is-active' : ''); ?>" type="button" data-hero-dot="<?php echo e($index); ?>" aria-label="Đến ảnh <?php echo e($index + 1); ?>"></button>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </section>

        <section class="section">
            <div class="section-head">
                <div>
                    <h3>Sản phẩm nổi bật</h3>
                    <p>Top 6 sản phẩm bán chạy nhất hiện tại.</p>
                </div>
                <a class="ghost-btn" href="<?php echo e(route('products.index')); ?>">Xem tất cả sản phẩm</a>
            </div>

            <div class="products">
                <?php $__currentLoopData = ($dashboard_products ?? collect()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $avgRating = (float) ($product['avg_rating'] ?? 0);
                        $reviewsCount = (int) ($product['reviews_count'] ?? 0);
                        $ratingLabel = $reviewsCount > 0
                            ? '★ ' . number_format($avgRating, 1) . ' (' . $reviewsCount . ' đánh giá)'
                            : 'Chưa có đánh giá';
                    ?>
                    <a class="product-card product-link" href="<?php echo e(route('products.show', $product['slug'])); ?>" aria-label="Xem chi tiết <?php echo e($product['name']); ?>">
                        <div class="swatch <?php echo e($product['accent']); ?> <?php echo e($product['image'] !== '' ? 'has-image' : ''); ?>">
                            <?php if($product['image'] !== ''): ?>
                                <img class="product-thumb" src="<?php echo e($product['image']); ?>" alt="<?php echo e($product['name']); ?>" loading="lazy">
                            <?php else: ?>
                                <strong>⌚</strong>
                            <?php endif; ?>
                            <div class="badge"><?php echo e($product['status']); ?></div>
                        </div>
                        <div class="product-body">
                            <h4><?php echo e($product['name']); ?></h4>
                            <p><?php echo e($product['category']); ?> - hàng chính hãng, bảo hành 24 tháng.</p>
                            <p style="margin:6px 0 0;font-size:13px;color:#415273;font-weight:700;"><?php echo e($ratingLabel); ?></p>
                        </div>
                        <div class="product-footer">
                            <div class="price"><?php echo e(number_format((float) $product['price'], 0, ',', '.')); ?> VND</div>
                            <div class="pill">Đã bán: <?php echo e((int) ($product['sold_quantity'] ?? 0)); ?></div>
                        </div>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </section>

        <section class="section">
            <div class="section-head">
                <div>
                    <h3>Thương hiệu nổi bật</h3>
                    <p>Top 6 thương hiệu bán chạy nhất.</p>
                </div>
                <a class="ghost-btn" href="<?php echo e(route('brands.index')); ?>">Xem tất cả thương hiệu</a>
            </div>

            <div class="category-grid">
                <?php $__currentLoopData = ($brand_highlights ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $brand): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="note-card">
                        <div style="margin-bottom: 12px;">
                            <?php if(($brand['image'] ?? '') !== ''): ?>
                                <img src="<?php echo e($brand['image']); ?>" alt="<?php echo e($brand['name']); ?>" style="width:100%;max-width:180px;height:110px;border-radius:12px;object-fit:contain;border:1px solid rgba(36,87,245,.2);background:#fff;padding:8px;">
                            <?php else: ?>
                                <div style="width:100%;max-width:180px;height:110px;border-radius:12px;border:1px dashed rgba(36,87,245,.35);display:flex;align-items:center;justify-content:center;font-size:34px;font-weight:800;color:#2457f5;background:rgba(255,255,255,.7);">
                                    <?php echo e(\Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($brand['name'], 0, 1))); ?>

                                </div>
                            <?php endif; ?>
                        </div>
                        <h4><?php echo e($brand['name']); ?> - <?php echo e($brand['country']); ?></h4>
                        <p><?php echo e($brand['line']); ?>. <?php echo e($brand['note']); ?></p>
                        <p><strong>Đã bán:</strong> <?php echo e((int) ($brand['sold_quantity'] ?? 0)); ?> sản phẩm</p>
                        <div class="summary-actions" style="margin-top: 12px;">
                            <a class="ghost-btn" href="<?php echo e(route('brands.index', ['brand' => $brand['slug'], 'apply_filter' => 1])); ?>">Lọc theo thương hiệu</a>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </section>
    <?php endif; ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\duyih\Downloads\chuyên đề 1\Webbandongho moi\resources\views/dashboard/index.blade.php ENDPATH**/ ?>