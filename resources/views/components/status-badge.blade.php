@props(['status'])

@php
    $statusKey = strtolower(trim((string) $status));

    $class = match ($statusKey) {
        'published', 'paid', 'completed', 'active' => 'is-success',
        'pending', 'processing', 'draft' => 'is-warn',
        'shipping' => 'is-info',
        default => 'is-info',
    };

    $label = match ($statusKey) {
        'published' => 'Đang bán',
        'active' => 'Đang hoạt động',
        'draft' => 'Bản nháp',
        'pending' => 'Chờ xử lý',
        'processing' => 'Đang xử lý',
        'shipping' => 'Đang giao hàng',
        'completed' => 'Hoàn thành',
        'cancelled' => 'Đã hủy',
        'paid' => 'Đã thanh toán',
        'unpaid' => 'Chưa thanh toán',
        default => ucfirst(str_replace('_', ' ', (string) $status)),
    };
@endphp

<span class="status {{ $class }}">{{ $label }}</span>