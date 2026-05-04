@extends('layouts.master')

@section('title', 'Thống kê và báo cáo')
@section('subtitle', 'Theo dõi đơn hàng theo mốc thời gian và xuất báo cáo Excel')

@php
    $reportFilterParams = array_filter([
        'buyer_query' => $buyer_query,
        'customer_id' => $selected_customer?->id,
    ]);

    $exportParams = array_filter([
        'range' => $selected_range,
        'customer_id' => $selected_customer?->id,
    ]);
@endphp

@section('header_actions')
    @if ($search_applied && ! $selected_customer)
        <span class="ghost-btn" style="opacity: 0.45; pointer-events: none;">Xuất file Excel</span>
    @else
        <a class="ghost-btn" href="{{ route('reports.export', $exportParams) }}">Xuất file Excel</a>
    @endif
@endsection

@section('content')
    <style>
        .report-filter-form {
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto auto;
            gap: 12px;
            align-items: end;
            margin-top: 22px;
        }

        .report-filter-field label {
            display: block;
            margin-bottom: 8px;
            color: var(--muted);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .report-filter-field input {
            width: 100%;
            min-height: 46px;
            padding: 12px 14px;
            border-radius: 10px;
            border: 1px solid var(--line);
            background: rgba(255, 255, 255, 0.03);
            color: #fff;
            font: inherit;
        }

        .report-filter-field input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(212, 166, 63, 0.12);
        }

        .report-filter-form .btn,
        .report-filter-form .ghost-btn {
            min-height: 46px;
            width: 100%;
        }

        .report-filter-summary,
        .report-filter-empty {
            margin-top: 16px;
            border-radius: 12px;
            padding: 14px 16px;
        }

        .report-filter-summary {
            border: 1px solid rgba(212, 166, 63, 0.28);
            background: rgba(212, 166, 63, 0.08);
        }

        .report-filter-empty {
            border: 1px solid rgba(255, 99, 71, 0.28);
            background: rgba(255, 99, 71, 0.08);
            color: #ffb3a7;
        }

        .report-filter-title {
            font-size: 15px;
            font-weight: 700;
            color: #fff;
            margin-bottom: 6px;
        }

        .report-filter-meta {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.6;
        }

        .report-summary-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
        }

        .report-chart-panel {
            width: 100%;
            max-width: 100%;
            min-width: 0;
            overflow: hidden;
        }

        .report-bar-value {
            font-size: var(--report-value-font-size, 12px);
            font-weight: 700;
            color: var(--primary);
            text-align: center;
            min-height: 42px;
            width: 100%;
            padding: 0 2px;
            line-height: 1.2;
            white-space: normal;
            overflow-wrap: anywhere;
            display: flex;
            align-items: flex-end;
            justify-content: center;
            font-variant-numeric: tabular-nums;
        }

        .report-chart-scroll {
            display: block;
            width: 100%;
            max-width: 100%;
            min-width: 0;
            overflow-x: auto;
            overscroll-behavior-x: contain;
            padding: 6px 2px 18px;
            overflow-y: hidden;
            scrollbar-width: thin;
            scrollbar-color: rgba(212, 166, 63, 0.7) rgba(255, 255, 255, 0.08);
        }

        .report-chart-scroll::-webkit-scrollbar {
            height: 10px;
        }

        .report-chart-scroll::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 999px;
        }

        .report-chart-scroll::-webkit-scrollbar-thumb {
            background: linear-gradient(90deg, #d4a63f, #9a6700);
            border-radius: 999px;
        }

        .report-chart-frame {
            display: block;
            width: max-content;
            min-width: 100%;
            max-width: none;
            border: 1px solid var(--line);
            border-radius: 20px;
            padding: 18px 14px 14px;
            background: rgba(255, 255, 255, 0.015);
            box-sizing: border-box;
        }

        .report-bar-chart {
            display: grid;
            grid-auto-flow: column;
            grid-auto-columns: var(--report-bar-width, 72px);
            gap: var(--report-bar-gap, 12px);
            align-items: end;
            width: max-content;
            min-width: 100%;
        }

        .report-bar-item {
            display: grid;
            gap: 12px;
            align-items: end;
            width: var(--report-bar-width, 72px);
            min-width: var(--report-bar-width, 72px);
        }

        .report-bar-track {
            height: 260px;
            border-radius: 16px;
            border: 1px solid var(--line);
            background:
                linear-gradient(to top, rgba(255, 255, 255, 0.03), rgba(255, 255, 255, 0.01)),
                repeating-linear-gradient(
                    to top,
                    transparent 0,
                    transparent 48px,
                    rgba(255, 255, 255, 0.05) 48px,
                    rgba(255, 255, 255, 0.05) 49px
                );
            display: flex;
            align-items: flex-end;
            padding: 8px;
            overflow: hidden;
        }

        .report-bar-fill {
            width: 100%;
            min-height: 10px;
            border-radius: 12px 12px 8px 8px;
            background: linear-gradient(180deg, #e8bb57 0%, #b77d0a 100%);
            box-shadow: 0 12px 24px rgba(212, 166, 63, 0.28);
            transition: height 0.25s ease;
        }

        .report-bar-label,
        .report-bar-count {
            text-align: center;
        }

        .report-bar-label {
            color: #fff;
            font-size: 13px;
            font-weight: 700;
        }

        .report-bar-count {
            color: var(--muted);
            font-size: 12px;
        }

        .report-chart-hint {
            margin-top: 12px;
            color: var(--muted);
            font-size: 12px;
            text-align: right;
        }

        @media (max-width: 1080px) {
            .report-summary-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 720px) {
            .report-filter-form {
                grid-template-columns: 1fr;
            }

            .report-summary-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="page-panel">
        <div class="section-head" style="margin-bottom: 10px;">
            <div>
                <h3 style="font-size: 22px;">Chọn kỳ thống kê</h3>
                <p>
                    Đang xem {{ $range_label }} ({{ $date_from }} - {{ $date_to }})
                    @if ($selected_customer)
                        cho {{ $selected_customer->name }}
                    @endif
                </p>
            </div>
        </div>

        <form class="report-filter-form" method="get" action="{{ route('reports.index') }}">
            <input type="hidden" name="range" value="{{ $selected_range }}">
            <div class="report-filter-field">
                <label for="buyer_query">ID người mua hoặc User ID</label>
                <input
                    id="buyer_query"
                    type="text"
                    name="buyer_query"
                    value="{{ $buyer_query }}"
                    placeholder="Ví dụ: 12, 25, user01, email khách hàng"
                >
            </div>
            <button class="btn" type="submit">Tìm dữ liệu</button>
            @if ($search_applied)
                <a class="ghost-btn" href="{{ route('reports.index', ['range' => $selected_range]) }}">Bỏ lọc</a>
            @endif
        </form>

        @if ($selected_customer)
            <div class="report-filter-summary">
                <div class="report-filter-title">Đang lọc dữ liệu mua hàng của {{ $selected_customer->name }}</div>
                <div class="report-filter-meta">
                    Customer ID: #{{ $selected_customer->id }}
                    @if ($linked_user)
                        | User ID: #{{ $linked_user->id }} | Username: {{ $linked_user->username }}
                    @endif
                    | Email: {{ $selected_customer->email }}
                </div>
            </div>
        @elseif ($search_message)
            <div class="report-filter-empty">{{ $search_message }}</div>
        @endif

        <div class="summary-actions" style="margin-top: 22px; display: flex; gap: 10px; flex-wrap: wrap;">
            @foreach ($range_options as $rangeKey => $rangeOptionLabel)
                <a
                    class="ghost-btn"
                    href="{{ route('reports.index', array_merge(['range' => $rangeKey], $reportFilterParams)) }}"
                    @if ($selected_range === $rangeKey)
                        style="background: var(--primary); color: #000; border-color: var(--primary);"
                    @endif
                >
                    {{ $rangeOptionLabel }}
                </a>
            @endforeach
        </div>
    </div>

    <div class="report-summary-grid">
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
        $chartReports = collect($period_reports);
        $maxRevenue = max(1, (float) $chartReports->max('total_revenue'));
        $chartCount = max(1, $chartReports->count());
        $chartBarWidth = match (true) {
            $chartCount >= 28 => 52,
            $chartCount >= 22 => 58,
            $chartCount >= 16 => 66,
            $chartCount >= 10 => 72,
            default => 96,
        };
        $chartGap = match (true) {
            $chartCount >= 28 => 8,
            $chartCount >= 16 => 8,
            default => 12,
        };
        $chartValueFontSize = match (true) {
            $chartCount >= 28 => 10,
            $chartCount >= 16 => 11,
            default => 12,
        };
        $chartTotalWidth = ($chartCount * $chartBarWidth) + max(0, $chartCount - 1) * $chartGap;
        $chartFrameWidth = $chartTotalWidth + 28;
    @endphp

    <div class="page-panel report-chart-panel">
        <div class="section-head" style="margin-bottom: 10px;">
            <div>
                <h3 style="font-size: 22px;">Biểu đồ cột doanh thu theo {{ $chart_unit_label }}</h3>
                <p>Dữ liệu được hiển thị theo {{ $chart_unit_label }} trong kỳ {{ $range_label }}</p>
            </div>
        </div>

        @if ($chartReports->isEmpty())
            <p class="muted-note">Không có dữ liệu để vẽ biểu đồ cho bộ lọc hiện tại.</p>
        @else
            <div class="report-chart-scroll">
                <div
                    class="report-chart-frame"
                    style="min-width: 100%; width: {{ $chartFrameWidth }}px;"
                >
                    <div
                        class="report-bar-chart"
                        style="--report-bar-width: {{ $chartBarWidth }}px; --report-bar-gap: {{ $chartGap }}px; --report-value-font-size: {{ $chartValueFontSize }}px;"
                    >
                        @foreach ($chartReports as $report)
                            @php
                                $revenue = (float) ($report['total_revenue'] ?? 0);
                                $height = $revenue > 0 ? max(14, (int) round(($revenue / $maxRevenue) * 100)) : 10;
                            @endphp
                            <div class="report-bar-item">
                                <div class="report-bar-value">{{ number_format($revenue, 0, ',', '.') }} đ</div>
                                <div class="report-bar-track" title="{{ $report['full_label'] }} - {{ number_format($revenue, 0, ',', '.') }} đ - {{ (int) $report['total_orders'] }} đơn">
                                    <div class="report-bar-fill" style="height: {{ $height }}%;"></div>
                                </div>
                                <div class="report-bar-label">{{ $report['label'] }}</div>
                                <div class="report-bar-count">{{ (int) $report['total_orders'] }} đơn</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @if ($chartCount > 10)
                <div class="report-chart-hint">Kéo thanh trượt ngang để xem thêm các mốc dữ liệu.</div>
            @endif
        @endif
    </div>

    <div class="table-card">
        <x-table :headers="[$table_unit_label, 'Số đơn', 'Đơn hoàn thành', 'Doanh thu']">
            @forelse ($period_reports as $report)
                <tr>
                    <td>{{ $report['full_label'] }}</td>
                    <td>{{ $report['total_orders'] }}</td>
                    <td>{{ $report['completed_orders'] }}</td>
                    <td>{{ number_format($report['total_revenue'], 0, ',', '.') }} đ</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">Không có dữ liệu cho kỳ thống kê hoặc bộ lọc người mua đã chọn.</td>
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
