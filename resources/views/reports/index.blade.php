@extends('layouts.master')

@section('title', 'Thống kê và báo cáo')
@section('subtitle', 'Theo dõi đơn hàng theo mốc thời gian và xuất báo cáo Excel')

@section('header_actions')
    <a class="ghost-btn" href="{{ route('reports.export', ['range' => $selected_range]) }}">Xuất file Excel</a>
@endsection

@section('content')
    <div class="page-panel">
        <div class="section-head" style="margin-bottom: 10px;">
            <div>
                <h3 style="font-size: 22px;">Chọn kỳ thống kê</h3>
                <p>Đang xem {{ $range_label }} ({{ $date_from }} - {{ $date_to }})</p>
            </div>
        </div>

        <div class="summary-actions" style="margin-top: 0;">
            @foreach ($range_options as $rangeKey => $rangeLabel)
                <a
                    class="ghost-btn"
                    href="{{ route('reports.index', ['range' => $rangeKey]) }}"
                    @if ($selected_range === $rangeKey)
                        style="background: rgba(36, 87, 245, 0.14); border-color: rgba(36, 87, 245, 0.52);"
                    @endif
                >
                    {{ $rangeLabel }}
                </a>
            @endforeach
        </div>
    </div>

    <div class="grid-4">
        <article class="stat-card">
            <div class="label">Tổng đơn hàng</div>
            <div class="value">{{ $total_orders }}</div>
            <div class="note">Số đơn hàng phát sinh trong kỳ đã chọn.</div>
        </article>

        <article class="stat-card">
            <div class="label">Đơn hoàn thành</div>
            <div class="value">{{ $completed_orders }}</div>
            <div class="note">Số đơn ở trạng thái hoàn thành.</div>
        </article>

        <article class="stat-card">
            <div class="label">Tổng doanh thu</div>
            <div class="value">{{ number_format($total_revenue, 0, ',', '.') }} đ</div>
            <div class="note">Tổng tiền ghi nhận từ đơn hàng trong kỳ.</div>
        </article>

        <article class="stat-card">
            <div class="label">Giá trị trung bình/đơn</div>
            <div class="value">{{ number_format($average_order_value, 0, ',', '.') }} đ</div>
            <div class="note">Doanh thu trung bình cho mỗi đơn hàng.</div>
        </article>
    </div>

    @php
        $chartReports = collect($daily_reports)->sortBy('date')->values();
        $maxRevenue = max(1, (float) $chartReports->max('total_revenue'));
    @endphp

    <div class="page-panel report-chart-panel">
        <div class="section-head" style="margin-bottom: 10px;">
            <div>
                <h3 style="font-size: 22px;">Biểu đồ cột doanh thu theo ngày</h3>
                <p>Dễ theo dõi xu hướng trong kỳ {{ $range_label }}</p>
            </div>
        </div>

        @if ($chartReports->isEmpty())
            <p class="muted-note">Không có dữ liệu để vẽ biểu đồ.</p>
        @else
            <div class="report-chart-scroll">
                <div class="report-bar-chart">
                    @foreach ($chartReports as $report)
                        @php
                            $revenue = (float) ($report['total_revenue'] ?? 0);
                            $height = max(6, (int) round(($revenue / $maxRevenue) * 100));
                        @endphp
                        <div class="report-bar-item">
                            <div class="report-bar-value">{{ number_format($revenue, 0, ',', '.') }} đ</div>
                            <div class="report-bar-track" title="{{ number_format($revenue, 0, ',', '.') }} đ - {{ (int) $report['total_orders'] }} đơn">
                                <div class="report-bar-fill" style="height: {{ $height }}%;"></div>
                            </div>
                            <div class="report-bar-label">{{ \Carbon\Carbon::parse($report['date'])->format('d/m') }}</div>
                            <div class="report-bar-count">{{ (int) $report['total_orders'] }} đơn</div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <div class="table-card">
        <x-table :headers="['Ngày', 'Số đơn', 'Đơn hoàn thành', 'Doanh thu']">
            @forelse ($daily_reports as $report)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($report['date'])->format('d/m/Y') }}</td>
                    <td>{{ $report['total_orders'] }}</td>
                    <td>{{ $report['completed_orders'] }}</td>
                    <td>{{ number_format($report['total_revenue'], 0, ',', '.') }} đ</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">Không có dữ liệu cho kỳ thống kê này.</td>
                </tr>
            @endforelse
        </x-table>
    </div>

    <div class="table-card">
        <x-table :headers="['Mã đơn', 'Khách hàng', 'Thanh toán', 'Trạng thái', 'Tổng tiền', 'Ngày tạo']">
            @forelse ($recent_orders as $order)
                @php
                    $paymentMethod = strtolower(trim((string) ($order->payment_method ?? 'cod')));
                    $paymentLabel = $paymentMethod === 'bank_transfer' ? 'Chuyển khoản' : 'Thanh toán khi nhận hàng';
                @endphp
                <tr>
                    <td>{{ $order->order_number }}</td>
                    <td>{{ $order->customer?->name ?? '-' }}</td>
                    <td>{{ $paymentLabel }}</td>
                    <td><x-status-badge :status="$order->status" /></td>
                    <td>{{ number_format($order->total, 0, ',', '.') }} đ</td>
                    <td>{{ $order->created_at?->format('d/m/Y H:i') ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Không có đơn hàng nào trong kỳ đã chọn.</td>
                </tr>
            @endforelse
        </x-table>
    </div>
@endsection
