

<?php $__env->startSection('title', 'Chi tiết đơn hàng'); ?>
<?php $__env->startSection('subtitle', $order->order_number); ?>

<?php $__env->startSection('header_actions'); ?>
    <a class="ghost-btn" href="<?php echo e(route('orders.index')); ?>">Quay lại danh sách</a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <?php
        $isAdmin = (bool) ($is_admin ?? false);
        $paymentMethod = strtolower(trim((string) ($order->payment_method ?? 'cod')));
        $paymentLabel = $paymentMethod === 'bank_transfer' ? 'Chuyển khoản ngân hàng' : 'Thanh toán khi nhận hàng';

        $shippingMethod = strtolower(trim((string) ($order->shipping_method ?? 'delivery')));
        $shippingLabel = $shippingMethod === 'pickup' ? 'Nhận hàng tại cửa hàng' : 'Giao hàng tận nơi';

        $shippingCityMap = [
            'ha_noi' => 'Hà Nội',
            'ho_chi_minh' => 'Thành phố Hồ Chí Minh',
            'da_nang' => 'Đà Nẵng',
        ];

        $shippingCityCode = strtolower(trim((string) ($order->shipping_city ?? '')));
        $shippingCityLabel = $shippingCityMap[$shippingCityCode] ?? trim((string) ($order->shipping_city ?? ''));
        $shippingAddress = trim(implode(', ', array_filter([
            trim((string) ($order->shipping_street ?? '')),
            trim((string) ($order->shipping_ward ?? '')),
            $shippingCityLabel,
        ], static fn (string $value): bool => $value !== '')));

        $otherReceiverName = trim((string) ($order->other_receiver_name ?? ''));
        $otherReceiverPhone = trim((string) ($order->other_receiver_phone ?? ''));
        $otherReceiverSalutation = strtolower(trim((string) ($order->other_receiver_salutation ?? '')));
        $otherReceiverPrefix = $otherReceiverSalutation === 'chi' ? 'Chị' : ($otherReceiverSalutation === 'anh' ? 'Anh' : '');
        $orderStatus = strtolower(trim((string) $order->status));
    ?>

    <div class="admin-grid">
        <article class="page-panel">
            <h4 class="admin-panel-title">Khách hàng</h4>
            <p class="muted-note"><?php echo e($order->customer?->name); ?></p>
            <p class="muted-note"><?php echo e($order->customer?->email); ?></p>
            <?php if($order->customer?->phone): ?>
                <p class="muted-note"><?php echo e($order->customer?->phone); ?></p>
            <?php endif; ?>
        </article>
        <article class="page-panel">
            <h4 class="admin-panel-title">Tổng thanh toán</h4>
            <p class="muted-note"><?php echo e(number_format($order->total, 0, ',', '.')); ?> đ</p>
            <p class="muted-note">Phương thức: <?php echo e($paymentLabel); ?></p>
            <p class="muted-note"><?php if (isset($component)) { $__componentOriginal8c81617a70e11bcf247c4db924ab1b62 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-badge','data' => ['status' => $order->status]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($order->status)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8c81617a70e11bcf247c4db924ab1b62)): ?>
<?php $attributes = $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62; ?>
<?php unset($__attributesOriginal8c81617a70e11bcf247c4db924ab1b62); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8c81617a70e11bcf247c4db924ab1b62)): ?>
<?php $component = $__componentOriginal8c81617a70e11bcf247c4db924ab1b62; ?>
<?php unset($__componentOriginal8c81617a70e11bcf247c4db924ab1b62); ?>
<?php endif; ?></p>
        </article>
        <article class="page-panel">
            <h4 class="admin-panel-title">Địa chỉ nhận hàng</h4>
            <p class="muted-note">Hình thức: <?php echo e($shippingLabel); ?></p>

            <?php if($shippingMethod === 'pickup'): ?>
                <p class="muted-note">
                    <?php echo e(trim((string) ($order->pickup_store_choice ?? '')) !== '' ? $order->pickup_store_choice : 'Chưa chọn địa điểm nhận hàng.'); ?>

                </p>
            <?php else: ?>
                <p class="muted-note">
                    <?php echo e($shippingAddress !== '' ? $shippingAddress : 'Chưa có địa chỉ giao hàng.'); ?>

                </p>
                <?php if(trim((string) ($order->shipping_note ?? '')) !== ''): ?>
                    <p class="muted-note">Ghi chú: <?php echo e($order->shipping_note); ?></p>
                <?php endif; ?>
            <?php endif; ?>
        </article>

        <?php if($otherReceiverName !== '' || $otherReceiverPhone !== ''): ?>
            <article class="page-panel">
                <h4 class="admin-panel-title">Người nhận hộ</h4>
                <p class="muted-note">
                    <?php echo e(trim($otherReceiverPrefix . ' ' . $otherReceiverName) !== '' ? trim($otherReceiverPrefix . ' ' . $otherReceiverName) : 'Có thông tin người nhận hộ.'); ?>

                </p>
                <?php if($otherReceiverPhone !== ''): ?>
                    <p class="muted-note"><?php echo e($otherReceiverPhone); ?></p>
                <?php endif; ?>
            </article>
        <?php endif; ?>
    </div>

    <div class="table-card">
        <?php if (isset($component)) { $__componentOriginal163c8ba6efb795223894d5ffef5034f5 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal163c8ba6efb795223894d5ffef5034f5 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table','data' => ['headers' => ['Ảnh', 'Sản phẩm', 'Số lượng', 'Đơn giá', 'Thành tiền', 'Đánh giá']]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['headers' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['Ảnh', 'Sản phẩm', 'Số lượng', 'Đơn giá', 'Thành tiền', 'Đánh giá'])]); ?>
            <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $productImage = trim((string) ($item->product?->image ?? ''));
                    $normalizedImage = str_replace('\\', '/', $productImage);
                    $imageUrl = '';
                    $itemReview = $item->review;
                    $ratingValue = (int) ($itemReview?->rating ?? 5);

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
                            <img src="<?php echo e($imageUrl); ?>" alt="<?php echo e($item->product?->name ?? 'Sản phẩm'); ?>" style="width:56px;height:56px;object-fit:cover;border-radius:12px;">
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </td>
                    <td><?php echo e($item->product?->name); ?></td>
                    <td><?php echo e($item->quantity); ?></td>
                    <td><?php echo e(number_format($item->unit_price, 0, ',', '.')); ?> đ</td>
                    <td><?php echo e(number_format($item->total_price, 0, ',', '.')); ?> đ</td>
                    <td>
                        <?php if($itemReview): ?>
                            <div style="display:grid;gap:6px;">
                                <strong style="color:#d4a63f;"><?php echo e(str_repeat('★', max(1, min(5, (int) $itemReview->rating)))); ?></strong>
                                <?php if(trim((string) $itemReview->comment) !== ''): ?>
                                    <span style="font-size:13px;color:#4f5b70;"><?php echo e($itemReview->comment); ?></span>
                                <?php endif; ?>
                            </div>
                        <?php elseif(! $isAdmin && $orderStatus === 'completed'): ?>
                            <form method="POST" action="<?php echo e(route('orders.items.review', [$order, $item])); ?>" style="display:grid;gap:6px;min-width:210px;">
                                <?php echo csrf_field(); ?>
                                <select name="rating" style="height:34px;border:1px solid rgba(21, 32, 51, 0.18);border-radius:8px;padding:0 8px;">
                                    <?php for($star = 5; $star >= 1; $star--): ?>
                                        <option value="<?php echo e($star); ?>" <?php if($ratingValue === $star): echo 'selected'; endif; ?>><?php echo e($star); ?> sao</option>
                                    <?php endfor; ?>
                                </select>
                                <textarea name="comment" rows="2" placeholder="Chia sẻ cảm nhận (không bắt buộc)" style="border:1px solid rgba(21, 32, 51, 0.18);border-radius:8px;padding:6px 8px;resize:vertical;"><?php echo e(old('comment')); ?></textarea>
                                <button class="ghost-btn" type="submit">Gửi đánh giá</button>
                            </form>
                        <?php else: ?>
                            <span class="muted-note"><?php echo e($orderStatus === 'completed' ? 'Chưa có đánh giá' : 'Đơn chưa hoàn thành'); ?></span>
                        <?php endif; ?>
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
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\duyih\Downloads\chuyên đề 1\Webbandongho moi\resources\views\orders\show.blade.php ENDPATH**/ ?>