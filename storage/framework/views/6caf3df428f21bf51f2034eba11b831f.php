<?php
    $emptyMessage = $emptyMessage ?? 'Không có sản phẩm phù hợp.';
?>

<div class="products">
    <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <?php
            $accents = ['accent-gold', 'accent-blue', 'accent-emerald', 'accent-coral'];
            $accent = $accents[$index % count($accents)];
            $normalizedStatus = strtolower(trim((string) $product->status));
            $statusTranslations = [
                'draft' => 'Bản nháp',
                'pending' => 'Chờ xử lý',
                'processing' => 'Đang xử lý',
                'completed' => 'Hoàn thành',
                'cancelled' => 'Đã hủy',
                'paid' => 'Đã thanh toán',
                'unpaid' => 'Chưa thanh toán',
                'active' => 'Đang hoạt động',
            ];
            $statusLabel = (int) $product->stock <= 0
                ? 'Hết hàng'
                : (($normalizedStatus === 'published' || $normalizedStatus === '' || $normalizedStatus === 'active')
                    ? ((int) $product->stock < 5 ? 'Sắp hết' : 'Đang bán')
                    : ($statusTranslations[$normalizedStatus] ?? ucfirst(str_replace('_', ' ', (string) $product->status))));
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

            $avgRating = (float) ($product->avg_rating ?? 0);
            $reviewsCount = (int) ($product->reviews_count ?? 0);
            $ratingLabel = $reviewsCount > 0
                ? '★ ' . number_format($avgRating, 1) . ' (' . $reviewsCount . ' đánh giá)'
                : 'Chưa có đánh giá';
        ?>
        <a class="product-card product-link" href="<?php echo e(route('products.show', $product->slug)); ?>" aria-label="Xem chi tiết <?php echo e($product->name); ?>">
            <div class="swatch <?php echo e($accent); ?> <?php echo e($product->image ? 'has-image' : ''); ?>">
                <?php if($imageUrl !== ''): ?>
                    <img class="product-thumb" src="<?php echo e($imageUrl); ?>" alt="<?php echo e($product->name); ?>" loading="lazy">
                <?php else: ?>
                    <strong>⌚</strong>
                <?php endif; ?>
                <div class="badge"><?php echo e($statusLabel); ?></div>
            </div>
            <div class="product-body">
                <h4><?php echo e($product->name); ?></h4>
                <p><?php echo e($product->brand?->name ?? 'Thương hiệu'); ?> - <?php echo e($product->category?->name ?? 'Danh mục'); ?>.</p>
                <p style="margin:6px 0 0;font-size:13px;color:#415273;font-weight:700;"><?php echo e($ratingLabel); ?></p>
            </div>
            <div class="product-footer">
                <div class="price"><?php echo e(number_format($product->price, 0, ',', '.')); ?> VND</div>
                <div class="pill">Kho: <?php echo e($product->stock); ?></div>
            </div>
        </a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="page-panel">
            <p class="muted-note"><?php echo e($emptyMessage); ?></p>
        </div>
    <?php endif; ?>
</div><?php /**PATH C:\Users\duyih\Downloads\chuyên đề 1\Webbandongho moi\resources\views\products\partials\card-grid.blade.php ENDPATH**/ ?>