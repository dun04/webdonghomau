

<?php $__env->startSection('title', 'Thống kê và báo cáo'); ?>
<?php $__env->startSection('subtitle', 'Theo dõi đơn hàng theo mốc thời gian và xuất báo cáo Excel'); ?>

<?php $__env->startSection('header_actions'); ?>
    <a class="ghost-btn" href="<?php echo e(route('reports.export', ['range' => $selected_range])); ?>">Xuất file Excel</a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-panel">
        <div class="section-head" style="margin-bottom: 10px;">
            <div>
                <h3 style="font-size: 22px;">Chọn kỳ thống kê</h3>
                <p>Đang xem <?php echo e($range_label); ?> (<?php echo e($date_from); ?> - <?php echo e($date_to); ?>)</p>
            </div>
        </div>

        <div class="summary-actions" style="margin-top: 0;">
            <?php $__currentLoopData = $range_options; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rangeKey => $rangeLabel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a
                    class="ghost-btn"
                    href="<?php echo e(route('reports.index', ['range' => $rangeKey])); ?>"
                    <?php if($selected_range === $rangeKey): ?>
                        style="background: rgba(36, 87, 245, 0.14); border-color: rgba(36, 87, 245, 0.52);"
                    <?php endif; ?>
                >
                    <?php echo e($rangeLabel); ?>

                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>

    <div class="grid-4">
        <article class="stat-card">
            <div class="label">Tổng đơn hàng</div>
            <div class="value"><?php echo e($total_orders); ?></div>
            <div class="note">Số đơn hàng phát sinh trong kỳ đã chọn.</div>
        </article>

        <article class="stat-card">
            <div class="label">Đơn hoàn thành</div>
            <div class="value"><?php echo e($completed_orders); ?></div>
            <div class="note">Số đơn ở trạng thái hoàn thành.</div>
        </article>

        <article class="stat-card">
            <div class="label">Tổng doanh thu</div>
            <div class="value"><?php echo e(number_format($total_revenue, 0, ',', '.')); ?> đ</div>
            <div class="note">Tổng tiền ghi nhận từ đơn hàng trong kỳ.</div>
        </article>

        <article class="stat-card">
            <div class="label">Giá trị trung bình/đơn</div>
            <div class="value"><?php echo e(number_format($average_order_value, 0, ',', '.')); ?> đ</div>
            <div class="note">Doanh thu trung bình cho mỗi đơn hàng.</div>
        </article>
    </div>

    <?php
        $chartReports = collect($daily_reports)->sortBy('date')->values();
        $maxRevenue = max(1, (float) $chartReports->max('total_revenue'));
    ?>

    <div class="page-panel report-chart-panel">
        <div class="section-head" style="margin-bottom: 10px;">
            <div>
                <h3 style="font-size: 22px;">Biểu đồ cột doanh thu theo ngày</h3>
                <p>Dễ theo dõi xu hướng trong kỳ <?php echo e($range_label); ?></p>
            </div>
        </div>

        <?php if($chartReports->isEmpty()): ?>
            <p class="muted-note">Không có dữ liệu để vẽ biểu đồ.</p>
        <?php else: ?>
            <div class="report-chart-scroll">
                <div class="report-bar-chart">
                    <?php $__currentLoopData = $chartReports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $report): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $revenue = (float) ($report['total_revenue'] ?? 0);
                            $height = max(6, (int) round(($revenue / $maxRevenue) * 100));
                        ?>
                        <div class="report-bar-item">
                            <div class="report-bar-value"><?php echo e(number_format($revenue, 0, ',', '.')); ?> đ</div>
                            <div class="report-bar-track" title="<?php echo e(number_format($revenue, 0, ',', '.')); ?> đ - <?php echo e((int) $report['total_orders']); ?> đơn">
                                <div class="report-bar-fill" style="height: <?php echo e($height); ?>%;"></div>
                            </div>
                            <div class="report-bar-label"><?php echo e(\Carbon\Carbon::parse($report['date'])->format('d/m')); ?></div>
                            <div class="report-bar-count"><?php echo e((int) $report['total_orders']); ?> đơn</div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <div class="table-card">
        <?php if (isset($component)) { $__componentOriginal163c8ba6efb795223894d5ffef5034f5 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal163c8ba6efb795223894d5ffef5034f5 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table','data' => ['headers' => ['Ngày', 'Số đơn', 'Đơn hoàn thành', 'Doanh thu']]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['headers' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['Ngày', 'Số đơn', 'Đơn hoàn thành', 'Doanh thu'])]); ?>
            <?php $__empty_1 = true; $__currentLoopData = $daily_reports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $report): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e(\Carbon\Carbon::parse($report['date'])->format('d/m/Y')); ?></td>
                    <td><?php echo e($report['total_orders']); ?></td>
                    <td><?php echo e($report['completed_orders']); ?></td>
                    <td><?php echo e(number_format($report['total_revenue'], 0, ',', '.')); ?> đ</td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="4">Không có dữ liệu cho kỳ thống kê này.</td>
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

    <div class="table-card">
        <?php if (isset($component)) { $__componentOriginal163c8ba6efb795223894d5ffef5034f5 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal163c8ba6efb795223894d5ffef5034f5 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table','data' => ['headers' => ['Mã đơn', 'Khách hàng', 'Thanh toán', 'Trạng thái', 'Tổng tiền', 'Ngày tạo']]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['headers' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['Mã đơn', 'Khách hàng', 'Thanh toán', 'Trạng thái', 'Tổng tiền', 'Ngày tạo'])]); ?>
            <?php $__empty_1 = true; $__currentLoopData = $recent_orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php
                    $paymentMethod = strtolower(trim((string) ($order->payment_method ?? 'cod')));
                    $paymentLabel = $paymentMethod === 'bank_transfer' ? 'Chuyển khoản' : 'Thanh toán khi nhận hàng';
                ?>
                <tr>
                    <td><?php echo e($order->order_number); ?></td>
                    <td><?php echo e($order->customer?->name ?? '-'); ?></td>
                    <td><?php echo e($paymentLabel); ?></td>
                    <td><?php if (isset($component)) { $__componentOriginal8c81617a70e11bcf247c4db924ab1b62 = $component; } ?>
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
<?php endif; ?></td>
                    <td><?php echo e(number_format($order->total, 0, ',', '.')); ?> đ</td>
                    <td><?php echo e($order->created_at?->format('d/m/Y H:i') ?? '-'); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="6">Không có đơn hàng nào trong kỳ đã chọn.</td>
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\duyih\Downloads\chuyên đề 1\Webbandongho moi\resources\views/reports/index.blade.php ENDPATH**/ ?>