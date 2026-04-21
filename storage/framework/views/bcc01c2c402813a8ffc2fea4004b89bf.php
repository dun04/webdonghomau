<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['status']));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['status']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>

<?php
    $statusKey = strtolower(trim((string) $status));

    $class = match ($statusKey) {
        'published', 'paid', 'completed', 'active' => 'is-success',
        'pending', 'processing', 'draft' => 'is-warn',
        default => 'is-info',
    };

    $label = match ($statusKey) {
        'published' => 'Đang bán',
        'active' => 'Đang hoạt động',
        'draft' => 'Bản nháp',
        'pending' => 'Chờ xử lý',
        'processing' => 'Đang xử lý',
        'completed' => 'Hoàn thành',
        'cancelled' => 'Đã hủy',
        'paid' => 'Đã thanh toán',
        'unpaid' => 'Chưa thanh toán',
        default => ucfirst(str_replace('_', ' ', (string) $status)),
    };
?>

<span class="status <?php echo e($class); ?>"><?php echo e($label); ?></span><?php /**PATH C:\Users\duyih\Downloads\chuyên đề 1\Webbandongho moi\resources\views/components/status-badge.blade.php ENDPATH**/ ?>