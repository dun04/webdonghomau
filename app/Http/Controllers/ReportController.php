<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    private const RANGE_OPTIONS = [
        '7d' => '7 ngày',
        '1m' => '1 tháng',
        '3m' => '3 tháng',
        '1y' => '1 năm',
    ];

    public function index(Request $request): View
    {
        $this->ensureAdmin();

        [$selectedRange, $fromDate, $toDate, $rangeLabel] = $this->resolveRange($request->string('range')->toString());

        $rangeQuery = Order::query()->whereBetween('created_at', [$fromDate, $toDate]);

        $totalOrders = (int) (clone $rangeQuery)->count();
        $totalRevenue = (float) (clone $rangeQuery)->sum('total');
        $completedOrders = (int) (clone $rangeQuery)
            ->where('status', 'completed')
            ->count();
        $averageOrderValue = $totalOrders > 0 ? ($totalRevenue / $totalOrders) : 0;

        $dailyReports = (clone $rangeQuery)
            ->selectRaw('DATE(created_at) as report_date')
            ->selectRaw('COUNT(*) as total_orders')
            ->selectRaw('SUM(total) as total_revenue')
            ->selectRaw("SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_orders")
            ->groupBy('report_date')
            ->orderByDesc('report_date')
            ->get()
            ->map(static fn ($row): array => [
                'date' => (string) $row->report_date,
                'total_orders' => (int) $row->total_orders,
                'total_revenue' => (float) $row->total_revenue,
                'completed_orders' => (int) $row->completed_orders,
            ]);

        $recentOrders = Order::query()
            ->with('customer')
            ->whereBetween('created_at', [$fromDate, $toDate])
            ->latest()
            ->take(12)
            ->get();

        return view('reports.index', [
            'selected_range' => $selectedRange,
            'range_options' => self::RANGE_OPTIONS,
            'range_label' => $rangeLabel,
            'date_from' => $fromDate->format('d/m/Y'),
            'date_to' => $toDate->format('d/m/Y'),
            'total_orders' => $totalOrders,
            'completed_orders' => $completedOrders,
            'total_revenue' => $totalRevenue,
            'average_order_value' => $averageOrderValue,
            'daily_reports' => $dailyReports,
            'recent_orders' => $recentOrders,
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $this->ensureAdmin();

        [$selectedRange, $fromDate, $toDate, $rangeLabel] = $this->resolveRange($request->string('range')->toString());
        $userId = $request->input('user_id');
        $user = $userId ? User::find($userId) : null;

        $templatePath = $this->resolveTemplatePath();
        abort_if($templatePath === null, 500, 'Không tìm thấy file mẫu Excel để xuất báo cáo.');

        $ordersQuery = Order::query()
            ->with('customer')
            ->whereBetween('created_at', [$fromDate, $toDate]);

        if ($user) {
            $ordersQuery->where('customer_id', $user->id);
            $rangeLabel .= " - Khách hàng: " . ($user->name ?? $user->username);
        }

        $orders = $ordersQuery->orderByDesc('created_at')->get();

        $orderItemsQuery = OrderItem::query()
            ->with(['order:id,order_number,created_at', 'product:id,name'])
            ->whereHas('order', function ($query) use ($fromDate, $toDate, $user): void {
                $query->whereBetween('created_at', [$fromDate, $toDate]);
                if ($user) {
                    $query->where('customer_id', $user->id);
                }
            });

        $orderItems = $orderItemsQuery->orderByDesc('id')->take(7)->get();

        $spreadsheet = IOFactory::load($templatePath);
        $sheet = $spreadsheet->getSheetByName('Sheet1') ?? $spreadsheet->getActiveSheet();

        $this->fillReportSummary($sheet, $rangeLabel, $fromDate, $toDate);
        $this->fillOrderTable($sheet, $orders);
        $this->fillOrderItemTable($sheet, $orderItems);

        $filename = sprintf('bao-cao-%s-%s.xlsx', $selectedRange, now()->format('Ymd_His'));

        return response()->streamDownload(function () use ($spreadsheet): void {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
            $spreadsheet->disconnectWorksheets();
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    private function fillReportSummary(Worksheet $sheet, string $rangeLabel, CarbonImmutable $fromDate, CarbonImmutable $toDate): void
    {
        $sheet->setCellValue('B2', $rangeLabel);
        $sheet->setCellValue('B3', $fromDate->format('d/m/Y'));
        $sheet->setCellValue('B4', $toDate->format('d/m/Y'));
    }

    private function fillOrderTable(Worksheet $sheet, $orders): void
    {
        $startRow = 8;
        $endRow = 16;

        for ($row = $startRow; $row <= $endRow; $row++) {
            $order = $orders->get($row - $startRow);

            if ($order === null) {
                foreach (range('A', 'H') as $column) {
                    $sheet->setCellValue("{$column}{$row}", null);
                }

                continue;
            }

            $paymentLabel = $this->resolvePaymentLabel((string) ($order->payment_method ?? 'cod'));

            $sheet->setCellValue("A{$row}", (string) $order->order_number);
            $sheet->setCellValue("B{$row}", (string) ($order->customer?->name ?? '-'));
            $sheet->setCellValue("C{$row}", (string) ($order->customer?->email ?? '-'));
            $sheet->setCellValue("D{$row}", (string) ($order->customer?->phone ?? '-'));
            $sheet->setCellValue("E{$row}", $paymentLabel);
            $sheet->setCellValue("F{$row}", $this->resolveStatusLabel((string) $order->status));
            $sheet->setCellValue("G{$row}", (float) $order->total);
            $sheet->setCellValue("H{$row}", $order->created_at?->format('d/m/Y H:i') ?? '-');
        }
    }

    private function fillOrderItemTable(Worksheet $sheet, $orderItems): void
    {
        $startRow = 20;
        $endRow = 26;

        for ($row = $startRow; $row <= $endRow; $row++) {
            $item = $orderItems->get($row - $startRow);

            if ($item === null) {
                foreach (range('A', 'D') as $column) {
                    $sheet->setCellValue("{$column}{$row}", null);
                }

                continue;
            }

            $sheet->setCellValue("A{$row}", (string) ($item->order?->order_number ?? '-'));
            $sheet->setCellValue("B{$row}", (string) ($item->product?->name ?? '-'));
            $sheet->setCellValue("C{$row}", (int) $item->quantity);
            $sheet->setCellValue("D{$row}", (float) $item->unit_price);
        }
    }

    private function resolveRange(string $range): array
    {
        $selectedRange = strtolower(trim($range));

        if (! array_key_exists($selectedRange, self::RANGE_OPTIONS)) {
            $selectedRange = '7d';
        }

        $toDate = CarbonImmutable::now()->endOfDay();

        $fromDate = match ($selectedRange) {
            '1m' => CarbonImmutable::now()->startOfDay()->subMonthNoOverflow(),
            '3m' => CarbonImmutable::now()->startOfDay()->subMonthsNoOverflow(3),
            '1y' => CarbonImmutable::now()->startOfDay()->subYearNoOverflow(),
            default => CarbonImmutable::now()->startOfDay()->subDays(6),
        };

        return [$selectedRange, $fromDate, $toDate, self::RANGE_OPTIONS[$selectedRange]];
    }

    private function resolvePaymentLabel(string $paymentMethod): string
    {
        return match (strtolower(trim($paymentMethod))) {
            'bank_transfer' => 'Chuyển khoản',
            'cod' => 'Thanh toán khi nhận hàng',
            default => ucfirst(str_replace('_', ' ', trim($paymentMethod))),
        };
    }

    private function resolveStatusLabel(string $status): string
    {
        return match (strtolower(trim($status))) {
            'pending' => 'Chờ xử lý',
            'processing' => 'Đang xử lý',
            'completed' => 'Hoàn thành',
            'cancelled' => 'Đã hủy',
            'paid' => 'Đã thanh toán',
            'unpaid' => 'Chưa thanh toán',
            default => ucfirst(str_replace('_', ' ', trim($status))),
        };
    }

    private function resolveTemplatePath(): ?string
    {
        $candidates = [
            storage_path('app/templates/File mẫu excel xuất dữ liệu.xlsx'),
            base_path('File mẫu excel xuất dữ liệu.xlsx'),
        ];

        foreach ($candidates as $candidate) {
            if (is_file($candidate)) {
                return $candidate;
            }
        }

        return null;
    }

    private function ensureAdmin(): void
    {
        $currentUser = Auth::user();
        abort_unless($currentUser instanceof User && $currentUser->isAdmin(), 403);
    }
}
