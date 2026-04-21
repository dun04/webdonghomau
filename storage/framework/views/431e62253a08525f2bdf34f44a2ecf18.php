

<?php
    $productName = (string) data_get($product, 'name', 'Sản phẩm');
    $productDescription = (string) data_get($product, 'description', '');
    $productCategory = (string) data_get($product, 'category.name', 'Chưa phân loại');
    $productBrand = (string) data_get($product, 'brand.name', 'Chưa có thương hiệu');
    $productPrice = (float) data_get($product, 'price', 0);
    $productStock = (int) data_get($product, 'stock', 0);
    $productSlug = (string) data_get($product, 'slug', '');
?>

<?php $__env->startSection('title', 'Chi tiết sản phẩm'); ?>
<?php $__env->startSection('subtitle', 'Thông tin đầy đủ để bạn đánh giá nhanh trước khi đặt mua'); ?>

<?php $__env->startSection('header_actions'); ?>
    <a class="ghost-btn" href="<?php echo e(route('products.index')); ?>">Quay lại danh sách sản phẩm</a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="detail-layout">
        <article class="detail-hero">
            <div class="detail-swatch <?php echo e($product_accent); ?> <?php echo e($product_image_url !== '' ? 'has-image' : ''); ?>">
                <?php if($product_image_url !== ''): ?>
                    <button class="detail-image-trigger" type="button" data-detail-image-open aria-label="Xem ảnh lớn sản phẩm">
                        <img class="detail-thumb" src="<?php echo e($product_image_url); ?>" alt="<?php echo e($productName); ?>" loading="eager">
                    </button>
                <?php else: ?>
                    <strong>⌚</strong>
                <?php endif; ?>
                <div class="badge"><?php echo e($product_status_label); ?></div>
            </div>
            <div class="detail-content">
                <h3><?php echo e($productName); ?></h3>
                <p><?php echo e($productDescription !== '' ? $productDescription : 'Sản phẩm chính hãng, thông tin chi tiết đang được cập nhật.'); ?></p>
                <div class="detail-meta">
                    <span class="detail-pill">Thương hiệu: <?php echo e($productBrand); ?></span>
                    <span class="detail-pill">Danh mục: <?php echo e($productCategory); ?></span>
                    <span class="detail-pill">Giá: <?php echo e(number_format($productPrice, 0, ',', '.')); ?> VND</span>
                    <span class="detail-pill">Kho: <?php echo e($productStock); ?> sản phẩm</span>
                </div>
            </div>
        </article>

        <aside class="detail-spec">
            <h4>Thông số nhanh</h4>
            <ul class="spec-list">
                <li>
                    <span>Tình trạng</span>
                    <strong><?php echo e($product_status_label); ?></strong>
                </li>
                <li>
                    <span>Thương hiệu</span>
                    <strong><?php echo e($productBrand); ?></strong>
                </li>
                <li>
                    <span>Danh mục</span>
                    <strong><?php echo e($productCategory); ?></strong>
                </li>
                <li>
                    <span>Giá bán</span>
                    <strong><?php echo e(number_format($productPrice, 0, ',', '.')); ?> VND</strong>
                </li>
                <li>
                    <span>Tồn kho</span>
                    <strong><?php echo e($productStock); ?> sản phẩm</strong>
                </li>
            </ul>

            <div class="summary-actions">
                <?php if(auth()->guard()->check()): ?>
                    <form method="POST" action="<?php echo e(route('cart.add', $productSlug)); ?>">
                        <?php echo csrf_field(); ?>
                        <button class="ghost-btn" type="submit" <?php if($productStock <= 0): echo 'disabled'; endif; ?>>Thêm vào giỏ hàng</button>
                    </form>
                <?php else: ?>
                    <a class="ghost-btn" href="<?php echo e(route('login')); ?>">Đăng nhập để mua</a>
                <?php endif; ?>

                <a class="ghost-btn" href="<?php echo e(route('products.index')); ?>">Xem sản phẩm khác</a>
            </div>
        </aside>
    </div>

    <?php if($product_image_url !== ''): ?>
        <div class="detail-image-dialog" data-detail-image-dialog aria-hidden="true">
            <button class="detail-image-close" type="button" data-detail-image-close aria-label="Đóng">×</button>
            <div class="detail-image-stage" role="dialog" aria-modal="true" aria-label="Xem ảnh sản phẩm">
                <div class="detail-image-viewport" data-detail-image-viewport>
                    <img class="detail-image-zoom-target" src="<?php echo e($product_image_url); ?>" alt="<?php echo e($productName); ?>" loading="eager">
                </div>
            </div>
        </div>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\duyih\Downloads\chuyên đề 1\Webbandongho moi\resources\views\products\show.blade.php ENDPATH**/ ?>