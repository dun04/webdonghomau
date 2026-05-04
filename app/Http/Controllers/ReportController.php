<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    private const ORDER_TABLE_START_ROW = 8;
    private const ORDER_TABLE_TEMPLATE_END_ROW = 16;
    private const ORDER_TABLE_FILL_COLUMNS = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H'];
    private const ORDER_TABLE_STYLE_RANGE = 'A:H';

    private const ITEM_TABLE_START_ROW = 20;
    private const ITEM_TABLE_TEMPLATE_END_ROW = 26;
    private const ITEM_TABLE_FILL_COLUMNS = ['A', 'B', 'C', 'D'];
    private const ITEM_TABLE_STYLE_RANGE = 'A:D';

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
        [$buyerQuery, $selectedCustomer, $linkedUser, $searchApplied, $searchMessage] = $this->resolveCustomerFilter($request);

        $rangeQuery = Order::query()
            ->with('customer')
            ->whereBetween('created_at', [$fromDate, $toDate]);

        if ($selectedCustomer instanceof Customer) {
            $rangeQuery->where('customer_id', $selectedCustomer->id);
        }

        $ordersInRange = $searchApplied && ! ($selectedCustomer instanceof Customer)
            ? collect()
            : (clone $rangeQuery)->orderBy('created_at')->get();

        $recentOrders = $searchApplied && ! ($selectedCustomer instanceof Customer)
            ? collect()
            : (clone $rangeQuery)->latest()->take(12)->get();

        $totalOrders = (int) $ordersInRange->count();
        $totalRevenue = (float) $ordersInRange->sum('total');
        $completedOrders = (int) $ordersInRange->where('status', 'completed')->count();
        $averageOrderValue = $totalOrders > 0 ? ($totalRevenue / $totalOrders) : 0;

        [
            'reports' => $periodReports,
            'chart_unit_label' => $chartUnitLabel,
            'table_unit_label' => $tableUnitLabel,
        ] = $this->buildPeriodReports($ordersInRange, $fromDate, $toDate, $selectedRange);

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
            'period_reports' => $periodReports,
            'chart_unit_label' => $chartUnitLabel,
            'table_unit_label' => $tableUnitLabel,
            'recent_orders' => $recentOrders,
            'buyer_query' => $buyerQuery,
            'selected_customer' => $selectedCustomer,
            'linked_user' => $linkedUser,
            'search_applied' => $searchApplied,
            'search_message' => $searchMessage,
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $this->ensureAdmin();

        [$selectedRange, $fromDate, $toDate, $rangeLabel] = $this->resolveRange($request->string('range')->toString());
        $customer = $this->resolveExportCustomer($request);

        $templatePath = $this->resolveTemplatePath();
        abort_if($templatePath === null, 500, 'Không tìm thấy file mẫu Excel để xuất báo cáo.');

        $ordersQuery = Order::query()
            ->with('customer')
            ->whereBetween('created_at', [$fromDate, $toDate]);

        if ($customer) {
            $ordersQuery->where('customer_id', $customer->id);
            $rangeLabel .= " - Khách hàng: " . $customer->name;
        }

        $orders = $ordersQuery->orderByDesc('created_at')->get();

        $orderItemsQuery = OrderItem::query()
            ->with(['order:id,order_number,created_at', 'product:id,name'])
            ->whereHas('order', function ($query) use ($fromDate, $toDate, $customer): void {
                $query->whereBetween('created_at', [$fromDate, $toDate]);
                if ($customer) {
                    $query->where('customer_id', $customer->id);
                }
            });

        $orderItems = $orderItemsQuery->orderByDesc('id')->get();

        $spreadsheet = IOFactory::load($templatePath);
        $sheet = $spreadsheet->getSheetByName('Sheet1') ?? $spreadsheet->getActiveSheet();

        $this->fillReportSummary($sheet, $rangeLabel, $fromDate, $toDate);
        $orderRowShift = $this->fillOrderTable($sheet, $orders);
        $this->fillOrderItemTable($sheet, $orderItems, $orderRowShift);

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

    private function fillOrderTable(Worksheet $sheet, Collection $orders): int
    {
        $startRow = self::ORDER_TABLE_START_ROW;
        $templateEndRow = self::ORDER_TABLE_TEMPLATE_END_ROW;
        $templateCapacity = $templateEndRow - $startRow + 1;
        $extraRows = max(0, $orders->count() - $templateCapacity);

        if ($extraRows > 0) {
            $this->insertStyledRows(
                $sheet,
                $templateEndRow + 1,
                $extraRows,
                $templateEndRow,
                self::ORDER_TABLE_STYLE_RANGE
            );
        }

        $endRow = $templateEndRow + $extraRows;

        for ($row = $startRow; $row <= $endRow; $row++) {
            $order = $orders->get($row - $startRow);

            if ($order === null) {
                foreach (self::ORDER_TABLE_FILL_COLUMNS as $column) {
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
            $sheet->getStyle("G{$row}")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
        }

        return $extraRows;
    }

    private function fillOrderItemTable(Worksheet $sheet, Collection $orderItems, int $rowOffset = 0): void
    {
        $startRow = self::ITEM_TABLE_START_ROW + $rowOffset;
        $templateEndRow = self::ITEM_TABLE_TEMPLATE_END_ROW + $rowOffset;
        $templateCapacity = self::ITEM_TABLE_TEMPLATE_END_ROW - self::ITEM_TABLE_START_ROW + 1;
        $extraRows = max(0, $orderItems->count() - $templateCapacity);

        if ($extraRows > 0) {
            $this->insertStyledRows(
                $sheet,
                $templateEndRow + 1,
                $extraRows,
                $templateEndRow,
                self::ITEM_TABLE_STYLE_RANGE
            );
        }

        $endRow = $templateEndRow + $extraRows;

        for ($row = $startRow; $row <= $endRow; $row++) {
            $item = $orderItems->get($row - $startRow);

            if ($item === null) {
                foreach (self::ITEM_TABLE_FILL_COLUMNS as $column) {
                    $sheet->setCellValue("{$column}{$row}", null);
                }

                continue;
            }

            $sheet->setCellValue("A{$row}", (string) ($item->order?->order_number ?? '-'));
            $sheet->setCellValue("B{$row}", (string) ($item->product?->name ?? '-'));
            $sheet->setCellValue("C{$row}", (int) $item->quantity);
            $sheet->setCellValue("D{$row}", (float) $item->unit_price);
            $sheet->getStyle("D{$row}")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
        }
    }

    private function insertStyledRows(
        Worksheet $sheet,
        int $insertBeforeRow,
        int $rowCount,
        int $templateRow,
        string $styleColumns
    ): void {
        if ($rowCount <= 0) {
            return;
        }

        $sheet->insertNewRowBefore($insertBeforeRow, $rowCount);

        [$startColumn, $endColumn] = array_pad(explode(':', $styleColumns, 2), 2, null);
        $startColumn = strtoupper(trim((string) $startColumn));
        $endColumn = strtoupper(trim((string) ($endColumn ?? $startColumn)));

        $templateRange = "{$startColumn}{$templateRow}:{$endColumn}{$templateRow}";
        $templateStyle = $sheet->getStyle($templateRange);
        $templateHeight = $sheet->getRowDimension($templateRow)->getRowHeight();

        for ($offset = 0; $offset < $rowCount; $offset++) {
            $targetRow = $insertBeforeRow + $offset;

            $targetRange = "{$startColumn}{$targetRow}:{$endColumn}{$targetRow}";
            $sheet->duplicateStyle($templateStyle, $targetRange);
            $sheet->getRowDimension($targetRow)->setRowHeight($templateHeight);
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

    private function resolveCustomerFilter(Request $request): array
    {
        $buyerQuery = trim((string) $request->input('buyer_query', ''));
        $customerId = $request->integer('customer_id');
        $searchApplied = $buyerQuery !== '' || $customerId > 0;
        $selectedCustomer = null;
        $linkedUser = null;

        if ($customerId > 0) {
            $selectedCustomer = Customer::find($customerId);
            $linkedUser = $selectedCustomer ? $this->resolveUserFromCustomer($selectedCustomer) : null;
        }

        if (! $selectedCustomer && $buyerQuery !== '') {
            [$selectedCustomer, $linkedUser] = $this->findCustomerByBuyerQuery($buyerQuery);
        }

        $searchMessage = null;
        if ($searchApplied && ! $selectedCustomer) {
            $searchMessage = 'Không tìm thấy người mua nào khớp với ID hoặc từ khóa bạn vừa nhập.';
        }

        return [$buyerQuery, $selectedCustomer, $linkedUser, $searchApplied, $searchMessage];
    }

    private function findCustomerByBuyerQuery(string $buyerQuery): array
    {
        $buyerQuery = trim($buyerQuery);

        if ($buyerQuery === '') {
            return [null, null];
        }

        if (ctype_digit($buyerQuery)) {
            $customer = Customer::find((int) $buyerQuery);
            if ($customer) {
                return [$customer, $this->resolveUserFromCustomer($customer)];
            }

            $user = User::find((int) $buyerQuery);
            if ($user) {
                return [$this->resolveCustomerFromUser($user), $user];
            }
        }

        $customer = Customer::query()
            ->where('email', 'LIKE', "%{$buyerQuery}%")
            ->orWhere('phone', 'LIKE', "%{$buyerQuery}%")
            ->orWhere('name', 'LIKE', "%{$buyerQuery}%")
            ->first();

        if ($customer) {
            return [$customer, $this->resolveUserFromCustomer($customer)];
        }

        $user = User::query()
            ->where('username', 'LIKE', "%{$buyerQuery}%")
            ->orWhere('email', 'LIKE', "%{$buyerQuery}%")
            ->orWhere('phone', 'LIKE', "%{$buyerQuery}%")
            ->orWhere('name', 'LIKE', "%{$buyerQuery}%")
            ->first();

        if (! $user) {
            return [null, null];
        }

        return [$this->resolveCustomerFromUser($user), $user];
    }

    private function resolveCustomerFromUser(User $user): ?Customer
    {
        return Customer::query()
            ->where('email', $user->email)
            ->when($user->phone, fn ($query) => $query->orWhere('phone', $user->phone))
            ->first();
    }

    private function resolveUserFromCustomer(Customer $customer): ?User
    {
        return User::query()
            ->where('email', $customer->email)
            ->when($customer->phone, fn ($query) => $query->orWhere('phone', $customer->phone))
            ->first();
    }

    private function buildPeriodReports(
        Collection $orders,
        CarbonImmutable $fromDate,
        CarbonImmutable $toDate,
        string $selectedRange
    ): array {
        $groupByMonth = in_array($selectedRange, ['3m', '1y'], true);
        $chartUnitLabel = $groupByMonth ? 'tháng' : 'ngày';
        $tableUnitLabel = $groupByMonth ? 'Tháng' : 'Ngày';

        if ($orders->isEmpty()) {
            return [
                'reports' => collect(),
                'chart_unit_label' => $chartUnitLabel,
                'table_unit_label' => $tableUnitLabel,
            ];
        }

        $groupedOrders = $orders->groupBy(
            fn (Order $order) => $groupByMonth
                ? $order->created_at->format('Y-m')
                : $order->created_at->format('Y-m-d')
        );

        $periods = collect();

        if ($groupByMonth) {
            $cursor = $fromDate->startOfMonth();
            $end = $toDate->startOfMonth();

            while ($cursor->lte($end)) {
                $periods->push($cursor);
                $cursor = $cursor->addMonth();
            }
        } else {
            $cursor = $fromDate->startOfDay();
            $end = $toDate->startOfDay();

            while ($cursor->lte($end)) {
                $periods->push($cursor);
                $cursor = $cursor->addDay();
            }
        }

        $reports = $periods->map(function (CarbonImmutable $period) use ($groupByMonth, $groupedOrders): array {
            $key = $groupByMonth ? $period->format('Y-m') : $period->format('Y-m-d');
            $periodOrders = $groupedOrders->get($key, collect());

            return [
                'key' => $key,
                'label' => $groupByMonth ? $period->format('m/Y') : $period->format('d/m'),
                'full_label' => $groupByMonth ? $period->format('m/Y') : $period->format('d/m/Y'),
                'total_orders' => (int) $periodOrders->count(),
                'completed_orders' => (int) $periodOrders->where('status', 'completed')->count(),
                'total_revenue' => (float) $periodOrders->sum('total'),
            ];
        })->values();

        return [
            'reports' => $reports,
            'chart_unit_label' => $chartUnitLabel,
            'table_unit_label' => $tableUnitLabel,
        ];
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

    private function resolveExportCustomer(Request $request): ?Customer
    {
        $customerId = $request->integer('customer_id');
        if ($customerId > 0) {
            return Customer::find($customerId);
        }

        $userId = $request->integer('user_id');
        if ($userId <= 0) {
            return null;
        }

        $user = User::find($userId);
        if (! $user) {
            return null;
        }

        return Customer::query()
            ->where('email', $user->email)
            ->orWhere('name', 'LIKE', "%{$user->name}%")
            ->first();
    }
}
