<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Throwable;

class AiChatController extends Controller
{
    private const DIRECT_REPLY_LIMIT = 5;
    private const CONTEXT_PRODUCT_LIMIT = 10;
    private const APPROX_PRICE_RATIO = 0.2;

    public function chat(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:1500'],
        ]);

        $userMessage = trim((string) $validated['message']);
        $userMessageLower = mb_strtolower($userMessage);

        // Giải phóng Session để tránh nghẽn (Blocking) request khi chờ AI phản hồi.
        // Điều này cho phép người dùng vẫn có thể chuyển trang hoặc tải lại web bình thường.
        if (session_id()) {
            session_write_close();
        }

        // 0. Xử lý yêu cầu riêng cho Admin
        if (auth()->check() && (auth()->user()->role === 'admin' || auth()->user()->is_admin)) {
            $adminReply = $this->handleAdminRequest($userMessageLower);
            if ($adminReply) {
                return response()->json(['reply' => $adminReply]);
            }
        } else {
            // Đối với User: Nếu hỏi về đơn hàng chưa xử lý, hiển thị đơn của chính họ
            if (Str::contains($userMessageLower, ['đơn nào chưa xử lý', 'đơn hàng chưa xử lý', 'chưa xử lý', 'đơn chờ', 'chưa hoàn thành'])) {
                $currentUser = auth()->user();
                if (!$currentUser) {
                    return response()->json(['reply' => "Vui lòng đăng nhập để kiểm tra các đơn hàng đang chờ xử lý của bạn nhé!"]);
                }

                $email = $currentUser->email;
                $pendingOrders = \App\Models\Order::where('status', 'pending')
                    ->whereHas('customer', function ($q) use ($email) {
                        $q->where('email', $email);
                    })
                    ->latest()
                    ->get();

                if ($pendingOrders->isEmpty()) {
                    return response()->json(['reply' => "Bạn hiện không có đơn hàng nào đang trong trạng thái chờ xử lý."]);
                }

                $reply = "Bạn có " . $pendingOrders->count() . " đơn hàng đang chờ hệ thống xác nhận:\n";
                foreach ($pendingOrders as $order) {
                    $reply .= "- **#{$order->order_number}**: " . number_format($order->total, 0, ',', '.') . " VND [XEM_DON_HANG](" . $order->id . ")\n";
                }
                return response()->json(['reply' => $reply]);
            }

            // 1. Kiểm tra giỏ hàng của tôi
            if (Str::contains($userMessageLower, ['giỏ hàng', 'gio hang', 'trong giỏ có gì', 'giỏ của tôi'])) {
                $currentUser = auth()->user();
                if (!$currentUser) {
                    return response()->json(['reply' => "Bạn vui lòng đăng nhập để mình có thể kiểm tra giỏ hàng giúp bạn nhé!"]);
                }

                // Vì hệ thống hiện tại chưa sử dụng bảng 'carts' trong DB (có thể lưu session),
                // chúng ta sẽ hướng dẫn người dùng kiểm tra trực tiếp trên giao diện.
                return response()->json([
                    'reply' => "Chào bạn, để xem chính xác các món đồ trong giỏ, bạn vui lòng bấm vào **biểu tượng Giỏ hàng** ở góc trên bên phải màn hình nhé. \n\nHiện tại Watch Store đang có các mẫu **Rolex** và **Apple Watch** rất hot, bạn có muốn mình tư vấn thêm mẫu nào không?"
                ]);
            }
        }

        // 1. Phản hồi các câu hỏi đặc thù
        if (Str::contains($userMessageLower, ['hỗ trợ', 'làm như nào'])) {
            return response()->json([
                'reply' => "Để nhận được hỗ trợ, bạn có thể chat trực tiếp tại đây, hoặc gọi hotline 0383.177.942. Đội ngũ của Watch Store luôn sẵn sàng giúp đỡ bạn về chọn size, bảo hành và thanh toán."
            ]);
        }

        if (Str::contains($userMessageLower, ['tư vấn kỹ hơn', 'muốn được tư vấn'])) {
            return response()->json([
                'reply' => "Rất sẵn lòng! Bạn vui lòng để lại số điện thoại hoặc mô tả nhu cầu (màu sắc, tầm giá, mục đích sử dụng), tôi sẽ gợi ý những mẫu đồng hồ phù hợp nhất cho bạn ngay."
            ]);
        }

        if (Str::contains($userMessageLower, ['liên hệ', 'chủ shop'])) {
            return response()->json([
                'reply' => "Bạn có thể liên hệ trực tiếp với chủ shop qua các kênh sau:\n- Hotline/Zalo: 0383.177.942\n- Facebook: facebook.com/Nd0004\n- Email: duyih122@gmail.com\nChúng tôi rất hân hạnh được phục vụ bạn!"
            ]);
        }

        $catalog = collect();

        try {
            $catalog = $this->buildCatalogSnapshot();
        } catch (Throwable $exception) {
            report($exception);
        }

        if ($catalog->isNotEmpty()) {
            $directReply = $this->buildDirectReply($userMessage, $catalog);

            if ($directReply !== null) {
                return response()->json([
                    'reply' => $directReply,
                ]);
            }
        }

        $apiKey = trim((string) env('GOOGLE_AI_API_KEY', ''));

        if ($apiKey === '') {
            return response()->json([
                'reply' => $this->buildFallbackReply($catalog),
            ]);
        }

        $primaryModel = trim((string) env('GOOGLE_AI_MODEL', 'gemini-flash-latest'));
        $fallbackModels = array_filter(array_map(
            static fn (string $model): string => trim($model),
            explode(',', (string) env('GOOGLE_AI_FALLBACK_MODELS', 'gemini-2.5-flash,gemini-2.0-flash'))
        ));

        $models = array_values(array_unique(array_filter([$primaryModel, ...$fallbackModels])));
        $catalogContext = $catalog->isNotEmpty() ? $this->buildCatalogContext($userMessage, $catalog) : '';
        $isAdmin = auth()->check() && (auth()->user()->role === 'admin' || auth()->user()->is_admin);
        $systemPrompt = $this->buildSystemPrompt($isAdmin);
        $groundedPrompt = $this->buildGroundedPrompt($userMessage, $catalogContext);

        try {
            $lastError = 'Không có phản hồi hợp lệ từ Google AI.';
            $lastStatus = 0;

            foreach ($models as $model) {
                $response = Http::timeout(25)
                    ->acceptJson()
                    ->asJson()
                    ->post(
                        'https://generativelanguage.googleapis.com/v1beta/models/' . $model . ':generateContent?key=' . $apiKey,
                        [
                            'systemInstruction' => [
                                'parts' => [
                                    [
                                        'text' => $systemPrompt,
                                    ],
                                ],
                            ],
                            'contents' => [
                                [
                                    'role' => 'user',
                                    'parts' => [
                                        [
                                            'text' => $groundedPrompt,
                                        ],
                                    ],
                                ],
                            ],
                            'generationConfig' => [
                                'temperature' => 0.2,
                                'maxOutputTokens' => 512,
                            ],
                        ]
                    );

                if ($response->successful()) {
                    $parts = data_get($response->json(), 'candidates.0.content.parts', []);

                    $reply = trim((string) collect($parts)
                        ->pluck('text')
                        ->filter()
                        ->implode("\n"));

                    if ($reply === '') {
                        $blockReason = data_get($response->json(), 'promptFeedback.blockReason');

                        if (is_string($blockReason) && $blockReason !== '') {
                            $reply = 'Xin lỗi, nội dung vừa rồi không phù hợp chính sách an toàn. Bạn thử diễn đạt khác giúp mình nhé.';
                        }
                    }

                    if ($reply === '') {
                        $reply = $this->buildFallbackReply($catalog);
                    }

                    return response()->json([
                        'reply' => $reply,
                    ]);
                }

                $errorMessage = data_get($response->json(), 'error.message');
                $lastStatus = (int) $response->status();
                $lastError = is_string($errorMessage) && $errorMessage !== ''
                    ? $errorMessage
                    : 'HTTP ' . $lastStatus;
            }

            if ($catalog->isNotEmpty()) {
                return response()->json([
                    'reply' => $this->buildFallbackReply($catalog),
                ]);
            }

            $statusMessage = match ($lastStatus) {
                429 => 'Google AI đang hết quota hoặc chưa bật billing. Bạn kiểm tra quota hoặc billing rồi thử lại nhé.',
                503 => 'Dịch vụ AI đang quá tải tạm thời. Bạn vui lòng thử lại sau ít phút nhé.',
                404 => 'Model AI đang cấu hình chưa đúng. Vui lòng kiểm tra GOOGLE_AI_MODEL.',
                default => 'Không thể kết nối đến dịch vụ AI lúc này.',
            };

            return response()->json([
                'message' => $statusMessage,
                'detail' => config('app.debug') ? $lastError : null,
            ], 502);
        } catch (Throwable $exception) {
            report($exception);

            if ($catalog->isNotEmpty()) {
                return response()->json([
                    'reply' => $this->buildFallbackReply($catalog),
                ]);
            }

            return response()->json([
                'message' => 'Đã có lỗi xảy ra khi gọi AI. Vui lòng thử lại sau.',
            ], 500);
        }
    }

    private function handleAdminRequest(string $message): ?string
    {
        $lowerMsg = mb_strtolower(trim($message));

        // 1. Tra cứu khách hàng/người dùng (VD: user01, admin, hoặc tên riêng)
        // Nếu tin nhắn là một từ đơn, không chứa dấu cách và có độ dài từ 3 ký tự trở lên
        if (!Str::contains($lowerMsg, ' ') && strlen($lowerMsg) >= 3) {
            // Tìm kiếm trong bảng User trước để lấy đúng ID tài khoản
            $user = \App\Models\User::where('username', 'LIKE', "%$lowerMsg%")
                ->orWhere('name', 'LIKE', "%$lowerMsg%")
                ->orWhere('email', 'LIKE', "%$lowerMsg%")
                ->first();

            if ($user) {
                // Sau đó tìm thông tin mua hàng trong bảng Customer dựa trên email hoặc phone
                $customer = \App\Models\Customer::where('email', $user->email)
                    ->orWhere('phone', $user->phone)
                    ->first();

                $orderCount = 0;
                $totalSpent = 0;

                if ($customer) {
                    $orderCount = \App\Models\Order::where('customer_id', $customer->id)->count();
                    $totalSpent = \App\Models\Order::where('customer_id', $customer->id)->where('status', 'completed')->sum('total');
                }

                $roleLabel = $user->role === 'admin' ? 'Quản trị viên 🔑' : 'Khách hàng 👤';

                return "🔍 **Tìm thấy tài khoản:**\n" .
                       "- **Họ tên:** {$user->name}\n" .
                       "- **Username:** {$user->username}\n" .
                       "- **Email:** {$user->email}\n" .
                       "- **Vai trò:** {$roleLabel}\n" .
                       "- **Giao dịch:** Đã đặt {$orderCount} đơn. Tổng chi tiêu: " . number_format($totalSpent, 0, ',', '.') . " VND\n" .
                       "[XEM_CHI_TIET_KH](" . $user->id . ")";
            }
        }

        // 2. Tra cứu đích danh mã đơn hàng (ORD-...)
        if (preg_match('/(ORD-[0-9A-Z-]+)/i', $message, $matches)) {
            $orderNumber = strtoupper($matches[1]);
            $order = \App\Models\Order::where('order_number', $orderNumber)->with(['customer', 'items.product'])->first();

            if (!$order) {
                return "Không tìm thấy đơn hàng có mã **$orderNumber** trong hệ thống.";
            }

            $paymentLabel = match(strtolower($order->payment_method)) {
                'bank_transfer' => 'Chuyển khoản',
                'cod' => 'Thanh toán khi nhận hàng (COD)',
                default => $order->payment_method
            };

            $statusLabel = match(strtolower($order->status)) {
                'pending' => 'Chờ xử lý',
                'processing' => 'Đang xử lý',
                'completed' => 'Hoàn thành',
                'cancelled' => 'Đã hủy',
                default => $order->status
            };

            $reply = "🔍 **Thông tin đơn hàng $orderNumber:**\n";
            $reply .= "- Khách hàng: " . ($order->customer->name ?? 'Khách vãng lai') . "\n";
            $reply .= "- Ngày đặt: " . $order->created_at->format('d/m/Y H:i') . "\n";
            if (strtolower($order->status) === 'completed') {
                $reply .= "- Hoàn thành lúc: " . $order->updated_at->format('d/m/Y H:i') . "\n";
            }
            $reply .= "- Tổng tiền: **" . number_format($order->total, 0, ',', '.') . " VND**\n";
            $reply .= "- Trạng thái: $statusLabel\n";
            $reply .= "- Thanh toán: $paymentLabel\n";
            $reply .= "\n[XEM_DON_HANG](" . $order->id . ")";

            return $reply;
        }

        // 2. Tra cứu danh sách đơn hàng theo trạng thái và thời gian
        $lowerMsg = mb_strtolower($message);
        // Kiểm tra nếu có từ khóa về đơn hàng
        $isOrderQuery = Str::contains($lowerMsg, ['đơn', 'order', 'đơn hàng']);
        $hasStatusKeyword = Str::contains($lowerMsg, ['chưa', 'xong', 'mới', 'chờ', 'hủy', 'hoàn thành', 'xử lý']);

        if ($isOrderQuery && $hasStatusKeyword) {
            $query = \App\Models\Order::query()->with('customer');
            $status = null;
            $statusLabel = 'tất cả';
            $days = 30;
            $timeLabel = '30 ngày qua';

            // Nhận diện trạng thái cực kỳ linh hoạt
            if (Str::contains($lowerMsg, ['chờ', 'chưa xử lý', 'mới', 'chưa xong'])) {
                $status = 'pending';
                $statusLabel = 'đang chờ';
            } elseif (Str::contains($lowerMsg, ['hoàn thành', 'xong', 'đã xong', 'đã giao'])) {
                $status = 'completed';
                $statusLabel = 'đã hoàn thành';
            }

            // Xác định thời gian
            if (preg_match('/(\d+)\s*ngày/u', $lowerMsg, $dayMatches)) {
                $days = (int)$dayMatches[1];
                $timeLabel = "$days ngày qua";
            } elseif (Str::contains($lowerMsg, 'tuần')) {
                $days = 7;
                $timeLabel = '7 ngày qua';
            } elseif (Str::contains($lowerMsg, 'tháng')) {
                $days = 30;
                $timeLabel = '1 tháng qua';
            }

            if ($status) {
                $query->where('status', $status);
            }
            $query->where('created_at', '>=', now()->subDays($days));

            $orders = $query->latest()->take(10)->get();

            if ($orders->isEmpty()) {
                return "Không tìm thấy đơn hàng nào ở trạng thái **$statusLabel** trong **$timeLabel**.";
            }

            $reply = "📋 Danh sách đơn hàng **$statusLabel** ($timeLabel):\n";
            foreach ($orders as $order) {
                $reply .= "- **#{$order->order_number}**: " . ($order->customer->name ?? 'Khách lẻ') . " - " . number_format($order->total, 0, ',', '.') . "đ (" . $order->created_at->format('d/m H:i') . ") [XEM_DON_HANG](" . $order->id . ")\n";
            }
            if ($orders->count() >= 10) {
                $reply .= "*...và một số đơn hàng khác.*";
            }
            return $reply;
        }

        // 3. Xuất báo cáo Excel hệ thống hoặc theo khách hàng/User
        if (preg_match('/(xuất|xuat|tải|tai|export).*?(excel|báo cáo|bao cao)/i', $message)) {
            $range = '1m';
            $label = '1 tháng qua';
            $customerId = null;
            $customerLabel = '';

            // Xác định thời gian
            if (Str::contains($message, ['7 ngày', '7 ngay', '1 tuần', '1 tuan', '7d'])) {
                $range = '7d';
                $label = '7 ngày qua';
            } elseif (Str::contains($message, ['3 tháng', '3 thang', '3m'])) {
                $range = '3m';
                $label = '3 tháng qua';
            } elseif (Str::contains($message, ['1 năm', '1 nam', '1y'])) {
                $range = '1y';
                $label = '1 năm qua';
            }

            // Xác định khách hàng/người dùng nếu có
            if (preg_match('/(?:của|cho|user)\s+([a-zA-Z0-9_-]+)/i', $message, $userMatches)) {
                $keyword = $userMatches[1];
                $customer = $this->resolveCustomerFromAdminKeyword($keyword);

                if ($customer) {
                    $customerId = $customer->id;
                    $customerLabel = " của khách hàng **{$customer->name}**";
                } else {
                    return "Không tìm thấy khách hàng hoặc tài khoản nào khớp với từ khóa **{$keyword}** để xuất Excel.";
                }
            }

            $url = route('reports.export', array_filter([
                'range' => $range,
                'customer_id' => $customerId,
            ]));

            return "✅ Tôi đang tiến hành xuất báo cáo Excel cho **$label**$customerLabel...\n🚀 File sẽ được tải xuống tự động trong giây lát.\n\n[DOWNLOAD_AUTO]($url)\n[DOWNLOAD_LINK]($url|Tải báo cáo Excel ↓)";
        }

        // 4. Tra cứu mua hàng của người dùng (Mở rộng từ khóa và khoảng thời gian)
        if (preg_match('/(?:dữ liệu mua hàng|lịch sử mua hàng|đơn hàng|mua những gì|đã mua).*?(?:của|cho|user)\s+([a-zA-Z0-9_-]+)/i', $message, $matches)) {
            $keyword = $matches[1];
            $customer = $this->resolveCustomerFromAdminKeyword($keyword);

            if (!$customer) {
                return "Hệ thống không tìm thấy dữ liệu khách hàng nào liên quan đến '$keyword'. Vui lòng kiểm tra lại tên khách hàng trên đơn hàng.";
            }

            $query = \App\Models\Order::where('customer_id', $customer->id)->with('items.product');
            $timeLabel = "trong 1 tháng qua";
            $startDate = now()->subMonth();
            $endDate = now();

            // Kiểm tra khoảng ngày cụ thể (vd: từ 11/04 đến 19/04)
            if (preg_match('/(?:từ|tu)\s*(?:khoảng\s*ngày\s*)?(\d{1,2}\/\d{1,2}(?:\/\d{2,4})?)\s*(?:đến|den|tới|toi)\s*(\d{1,2}\/\d{1,2}(?:\/\d{2,4})?)/i', $message, $dateMatches)) {
                try {
                    $startStr = $dateMatches[1];
                    $endStr = $dateMatches[2];
                    if (!str_contains($startStr, '/20')) {
                        $startStr .= '/' . date('Y');
                    }
                    if (!str_contains($endStr, '/20')) {
                        $endStr .= '/' . date('Y');
                    }

                    $startDate = \Carbon\Carbon::createFromFormat('d/m/Y', $startStr)->startOfDay();
                    $endDate = \Carbon\Carbon::createFromFormat('d/m/Y', $endStr)->endOfDay();
                    $timeLabel = "từ ngày " . $startDate->format('d/m/Y') . " đến " . $endDate->format('d/m/Y');
                } catch (\Exception $e) {
                }
            } elseif (preg_match('/(\d+)\s*(?:tháng|m)/i', $message, $monthMatches)) {
                $months = (int) $monthMatches[1];
                $startDate = now()->subMonths($months);
                $timeLabel = "trong $months tháng qua";
            }

            $orders = $query->whereBetween('created_at', [$startDate, $endDate])->latest()->get();

            if ($orders->isEmpty()) {
                return "Khách hàng **{$customer->name}** chưa có đơn hàng nào $timeLabel.";
            }

            $reply = "📊 Dữ liệu mua hàng của **{$customer->name}** $timeLabel:\n";
            foreach ($orders as $order) {
                $statusLabel = match (strtolower($order->status)) {
                    'pending' => '⏳ Chờ xử lý',
                    'processing' => '📦 Đang xử lý',
                    'completed' => '✅ Hoàn thành',
                    'cancelled' => '❌ Đã hủy',
                    default => $order->status,
                };
                $timeInfo = "({$order->created_at->format('d/m/Y H:i')})";
                if (strtolower($order->status) === 'completed') {
                    $timeInfo = "(Đặt: {$order->created_at->format('H:i')} - Xong: {$order->updated_at->format('d/m/Y H:i')})";
                }

                $reply .= "- Đơn **#{$order->order_number}** $timeInfo: " . number_format($order->total, 0, ',', '.') . " đ - $statusLabel\n";
                if ($order->items->isNotEmpty()) {
                    $items = $order->items
                        ->map(fn ($i) => "  + " . ($i->product->name ?? 'Sản phẩm') . " (x" . $i->quantity . ")")
                        ->implode("\n");
                    $reply .= $items . "\n";
                }
            }

            return $reply;
        }

        // 5. Tra cứu đơn hàng chưa xử lý
        if (Str::contains($message, ['đơn nào chưa xử lý', 'đơn hàng chưa xử lý', 'chưa xử lý', 'đơn chờ', 'chưa hoàn thành'])) {
            $pendingOrders = \App\Models\Order::where('status', 'pending')
                ->with('customer')
                ->latest()
                ->take(5)
                ->get();

            if ($pendingOrders->isEmpty()) {
                return "Tuyệt vời! Hiện tại không có đơn hàng nào đang ở trạng thái chờ xử lý.";
            }

            $reply = "Hiện đang có " . $pendingOrders->count() . " đơn hàng mới đang chờ bạn xử lý:\n";
            foreach ($pendingOrders as $order) {
                $reply .= "- **#{$order->order_number}**: " . ($order->customer->name ?? 'Khách lẻ') . " - " . number_format($order->total, 0, ',', '.') . " VND [CAP_NHAT_DON](" . $order->id . ")\n";
            }
            return $reply;
        }

        return null;
    }

    private function resolveCustomerFromAdminKeyword(string $keyword): ?\App\Models\Customer
    {
        $keyword = trim($keyword);

        if ($keyword === '') {
            return null;
        }

        $customer = \App\Models\Customer::query()
            ->where('name', 'LIKE', "%{$keyword}%")
            ->orWhere('email', 'LIKE', "%{$keyword}%")
            ->first();

        if ($customer) {
            return $customer;
        }

        $user = \App\Models\User::query()
            ->where('username', 'LIKE', "%{$keyword}%")
            ->orWhere('name', 'LIKE', "%{$keyword}%")
            ->orWhere('email', 'LIKE', "%{$keyword}%")
            ->first();

        if (! $user) {
            return null;
        }

        return \App\Models\Customer::query()
            ->where('email', $user->email)
            ->orWhere('name', 'LIKE', "%{$user->name}%")
            ->first();
    }

    private function buildCatalogSnapshot(): Collection
    {
        return Product::query()
            ->published()
            ->with(['brand:id,name,slug', 'category:id,name,slug'])
            ->withSum('orderItems as sold_quantity', 'quantity')
            ->orderBy('name')
            ->get()
            ->map(function (Product $product): array {
                $brand = trim((string) ($product->brand?->name ?? ''));
                $category = trim((string) ($product->category?->name ?? ''));
                $description = trim((string) $product->description);
                $price = (float) $product->price;

                return [
                    'id' => $product->id, // Lấy thêm ID
                    'name' => trim((string) $product->name),
                    'slug' => trim((string) $product->slug),
                    'brand' => $brand,
                    'category' => $category,
                    'description' => $description,
                    'price' => $price,
                    'price_label' => $this->formatCurrency($price),
                    'stock' => (int) $product->stock,
                    'sold_quantity' => (int) ($product->sold_quantity ?? 0),
                    'search_text' => $this->normalizeText(implode(' ', array_filter([
                        (string) $product->name,
                        $brand,
                        $category,
                        $description,
                    ]))),
                ];
            })
            ->values();
    }

    private function buildDirectReply(string $message, Collection $catalog): ?string
    {
        $intent = $this->extractIntent($message, $catalog);
        $normalizedMessage = (string) $intent['normalized_message'];

        if ($this->asksForOrderStatus($normalizedMessage)) {
            return $this->buildOrderStatusReply($message, $catalog);
        }

        if ($this->asksForBrandList($normalizedMessage)) {
            return $this->buildBrandListReply($catalog);
        }

        if ($this->asksForCategoryList($normalizedMessage)) {
            return $this->buildCategoryListReply($catalog);
        }

        if ($this->asksForTopSelling($normalizedMessage)) {
            return $this->buildTopSellingReply($catalog);
        }

        $hasProductIntent = $intent['matched_brands']->isNotEmpty()
            || $intent['matched_categories']->isNotEmpty()
            || $intent['price_intent'] !== null
            || $this->hasProductSignal($normalizedMessage);

        if (! $hasProductIntent) {
            return null;
        }

        $products = $this->findMatchingProducts($catalog, $intent);

        if ($products->isNotEmpty()) {
            return $this->buildProductReply($intent, $products);
        }

        return $this->buildNoMatchReply($intent, $this->findNearbyProducts($catalog, $intent));
    }

    private function buildBrandListReply(Collection $catalog): string
    {
        $brands = $catalog->pluck('brand')
            ->filter()
            ->unique()
            ->sort()
            ->values();

        if ($brands->isEmpty()) {
            return 'Hiện mình chưa đọc được danh sách thương hiệu trên web.';
        }

        return 'Hiện trên web có các thương hiệu như: '
            . $brands->implode(', ')
            . '. Bạn muốn mình lọc tiếp theo thương hiệu nào?';
    }

    private function buildCategoryListReply(Collection $catalog): string
    {
        $categories = $catalog->pluck('category')
            ->filter()
            ->unique()
            ->sort()
            ->values();

        if ($categories->isEmpty()) {
            return 'Hiện mình chưa đọc được danh mục sản phẩm trên web.';
        }

        return 'Hiện trên web có các danh mục như: '
            . $categories->implode(', ')
            . '. Bạn muốn mình gợi ý theo danh mục nào?';
    }

    private function buildTopSellingReply(Collection $catalog): string
    {
        $products = $catalog
            ->filter(fn (array $product): bool => (int) $product['stock'] > 0)
            ->sort(function (array $left, array $right): int {
                $soldCompare = ((int) $right['sold_quantity']) <=> ((int) $left['sold_quantity']);

                if ($soldCompare !== 0) {
                    return $soldCompare;
                }

                return ((float) $left['price']) <=> ((float) $right['price']);
            })
            ->take(self::DIRECT_REPLY_LIMIT)
            ->values();

        if ($products->isEmpty()) {
            return 'Hiện mình chưa có dữ liệu sản phẩm bán chạy trên web.';
        }

        $lines = $products
            ->map(function (array $product): string {
                return $this->formatProductLine($product, true) . ' [XEM_CHI_TIET](' . $product['id'] . '|' . $product['slug'] . ')';
            })
            ->implode("\n");

        return "Một số mẫu đang nổi bật trên web:\n{$lines}";
    }

    private function buildProductReply(array $intent, Collection $products): string
    {
        $lines = $products
            ->take(self::DIRECT_REPLY_LIMIT)
            ->map(function (array $product) use ($intent): string {
                $showBrand = $intent['matched_brands']->isEmpty();

                return $this->formatProductLine($product, $showBrand) . ' [XEM_CHI_TIET](' . $product['id'] . '|' . $product['slug'] . ')';
            })
            ->implode("\n");

        return $this->buildReplyHeader($intent) . "\n" . $lines;
    }

    private function buildNoMatchReply(array $intent, Collection $nearbyProducts): string
    {
        $criteria = $this->describeIntent($intent);

        if ($nearbyProducts->isNotEmpty()) {
            $lines = $nearbyProducts
                ->take(3)
                ->map(function (array $product) use ($intent): string {
                    $showBrand = $intent['matched_brands']->isEmpty();

                    return $this->formatProductLine($product, $showBrand) . ' [XEM_CHI_TIET](' . $product['id'] . '|' . $product['slug'] . ')';
                })
                ->implode("\n");

            return 'Hiện trên web chưa có mẫu ' . $criteria . ". Gần với yêu cầu của bạn, mình gợi ý:\n" . $lines;
        }

        return 'Hiện trên web chưa có mẫu đúng yêu cầu này. Bạn có thể hỏi theo thương hiệu như Apple, theo danh mục hoặc theo khoảng giá như dưới 10 triệu, quanh 15 triệu.';
    }

    private function buildReplyHeader(array $intent): string
    {
        $segments = [];

        if ($intent['matched_brands']->isNotEmpty()) {
            $segments[] = 'thuộc thương hiệu ' . $intent['matched_brands']->implode(', ');
        }

        if ($intent['matched_categories']->isNotEmpty()) {
            $segments[] = 'thuộc danh mục ' . $intent['matched_categories']->implode(', ');
        }

        if ($intent['price_intent'] !== null) {
            $segments[] = $this->describePriceIntent($intent['price_intent']);
        }

        if ($segments === []) {
            return 'Mình gợi ý một số mẫu đang có trên web:';
        }

        return 'Trên web hiện có một số mẫu ' . implode(' ', $segments) . ':';
    }

    private function buildFallbackReply(Collection $catalog): string
    {
        if ($catalog->isEmpty()) {
            return 'Mình chưa tải được dữ liệu sản phẩm của web lúc này. Bạn thử lại sau giúp mình nhé.';
        }

        $brands = $catalog->pluck('brand')
            ->filter()
            ->unique()
            ->sort()
            ->take(6)
            ->values();

        $brandSuffix = $brands->isNotEmpty()
            ? ' Một số thương hiệu đang có trên web là: ' . $brands->implode(', ') . '.'
            : '';

        return 'Mình đang bám theo dữ liệu sản phẩm hiện có trên web. '
            . 'Bạn có thể hỏi như "đồng hồ Apple", "đồng hồ khoảng 10 triệu", "đồng hồ nữ" hoặc "đồng hồ bán chạy".'
            . $brandSuffix;
    }

    private function buildSystemPrompt(bool $isAdmin = false): string
    {
        $roleContext = $isAdmin
            ? 'Bạn đang trò chuyện với Quản trị viên của hệ thống. Hãy hỗ trợ họ kiểm tra đơn hàng, xuất báo cáo và quản lý sản phẩm một cách chuyên nghiệp. Xưng hô là "Tôi" và "Ngài/Quản trị viên".'
            : 'Bạn đang trò chuyện với Khách hàng. Hãy tư vấn nhiệt tình, thân thiện để giúp họ chọn được mẫu đồng hồ ưng ý. Xưng hô "Mình" và "Bạn".';

        return "Bạn là trợ lý AI của website Watch Store. $roleContext "
            . 'Luôn trả lời bằng tiếng Việt có dấu, ngắn gọn, rõ ràng và lịch sự. '
            . 'Khi tư vấn sản phẩm, chỉ được dùng đúng dữ liệu catalogue được cung cấp trong prompt. '
            . 'Tuyệt đối không bịa tên sản phẩm, thương hiệu, giá bán, tồn kho hay chương trình khuyến mãi. '
            . 'Nếu catalogue không có sản phẩm phù hợp thì phải nói rõ là hiện trên web chưa có mẫu phù hợp. '
            . 'Nếu người dùng hỏi kiểu "Apple", "khoảng 10 triệu", "đồng hồ nữ", hãy ưu tiên liệt kê 3 đến 5 mẫu đúng trên web kèm giá.';
    }

    private function buildGroundedPrompt(string $userMessage, string $catalogContext): string
    {
        if ($catalogContext === '') {
            return "Câu hỏi của khách: {$userMessage}";
        }

        return "Dữ liệu catalogue hiện có trên web:\n"
            . $catalogContext
            . "\n\nCâu hỏi của khách: {$userMessage}\n"
            . 'Yêu cầu: trả lời bám sát dữ liệu trên web, không bịa sản phẩm hoặc giá.';
    }

    private function buildCatalogContext(string $message, Collection $catalog): string
    {
        $intent = $this->extractIntent($message, $catalog);
        $products = $this->findMatchingProducts($catalog, $intent);

        if ($products->isEmpty()) {
            $products = $this->findNearbyProducts($catalog, $intent);
        }

        if ($products->isEmpty()) {
            $products = $catalog
                ->filter(fn (array $product): bool => (int) $product['stock'] > 0)
                ->sortByDesc('sold_quantity')
                ->take(self::CONTEXT_PRODUCT_LIMIT)
                ->values();
        }

        $brands = $catalog->pluck('brand')
            ->filter()
            ->unique()
            ->sort()
            ->values();

        $categories = $catalog->pluck('category')
            ->filter()
            ->unique()
            ->sort()
            ->values();

        $productLines = $products
            ->take(self::CONTEXT_PRODUCT_LIMIT)
            ->values()
            ->map(function (array $product, int $index): string {
                return ($index + 1) . '. '
                    . $product['name']
                    . ' | Thương hiệu: ' . ($product['brand'] !== '' ? $product['brand'] : 'Chưa rõ')
                    . ' | Danh mục: ' . ($product['category'] !== '' ? $product['category'] : 'Chưa rõ')
                    . ' | Giá: ' . $product['price_label']
                    . ' | Tồn kho: ' . $product['stock']
                    . ' | ID: ' . $product['id'];
            })
            ->implode("\n");

        return 'Thương hiệu hiện có: ' . ($brands->isNotEmpty() ? $brands->implode(', ') : 'Không có dữ liệu')
            . "\nDanh mục hiện có: " . ($categories->isNotEmpty() ? $categories->implode(', ') : 'Không có dữ liệu')
            . "\nSản phẩm liên quan nhất:\n" . $productLines;
    }

    private function extractIntent(string $message, Collection $catalog): array
    {
        $normalizedMessage = $this->normalizeText($message);
        $brands = $catalog->pluck('brand')->filter()->unique()->values();
        $categories = $catalog->pluck('category')->filter()->unique()->values();
        $priceIntent = $this->extractPriceIntent($message);
        $tokens = $this->extractSearchTokens($normalizedMessage);

        if ($priceIntent !== null) {
            $tokens = array_values(array_filter($tokens, static fn (string $token): bool => ! is_numeric($token)));
        }

        return [
            'normalized_message' => $normalizedMessage,
            'matched_brands' => $this->matchFacetValues($normalizedMessage, $brands),
            'matched_categories' => $this->matchFacetValues($normalizedMessage, $categories),
            'tokens' => $tokens,
            'price_intent' => $priceIntent,
        ];
    }

    private function findMatchingProducts(Collection $catalog, array $intent): Collection
    {
        $matchedBrands = $intent['matched_brands'];
        $matchedCategories = $intent['matched_categories'];
        $tokens = $intent['tokens'];
        $priceIntent = $intent['price_intent'];

        $products = $catalog->filter(function (array $product) use ($matchedBrands, $matchedCategories, $tokens, $priceIntent): bool {
            if ((int) $product['stock'] <= 0) {
                return false;
            }

            if ($matchedBrands->isNotEmpty() && ! $matchedBrands->contains($product['brand'])) {
                return false;
            }

            if ($matchedCategories->isNotEmpty() && ! $matchedCategories->contains($product['category'])) {
                return false;
            }

            if ($priceIntent !== null && ! $this->priceMatches((float) $product['price'], $priceIntent)) {
                return false;
            }

            if ($tokens === []) {
                return true;
            }

            return $this->productMatchesTokens($product, $tokens)
                || $matchedBrands->contains($product['brand'])
                || $matchedCategories->contains($product['category']);
        });

        return $this->sortProductsForRecommendation($products, $intent);
    }

    private function findNearbyProducts(Collection $catalog, array $intent): Collection
    {
        $matchedBrands = $intent['matched_brands'];
        $matchedCategories = $intent['matched_categories'];
        $priceIntent = $intent['price_intent'];

        $scope = $catalog->filter(function (array $product) use ($matchedBrands, $matchedCategories): bool {
            if ((int) $product['stock'] <= 0) {
                return false;
            }

            if ($matchedBrands->isNotEmpty() && ! $matchedBrands->contains($product['brand'])) {
                return false;
            }

            if ($matchedCategories->isNotEmpty() && ! $matchedCategories->contains($product['category'])) {
                return false;
            }

            return true;
        });

        if ($scope->isEmpty()) {
            $scope = $catalog->filter(fn (array $product): bool => (int) $product['stock'] > 0);
        }

        if ($priceIntent !== null && ($priceIntent['target'] ?? null) !== null) {
            $target = (float) $priceIntent['target'];

            return $scope->sort(function (array $left, array $right) use ($target): int {
                $leftDistance = abs((float) $left['price'] - $target);
                $rightDistance = abs((float) $right['price'] - $target);
                $distanceCompare = $leftDistance <=> $rightDistance;

                if ($distanceCompare !== 0) {
                    return $distanceCompare;
                }

                $soldCompare = ((int) $right['sold_quantity']) <=> ((int) $left['sold_quantity']);

                if ($soldCompare !== 0) {
                    return $soldCompare;
                }

                return ((float) $left['price']) <=> ((float) $right['price']);
            })->values();
        }

        return $this->sortProductsForRecommendation($scope, $intent);
    }

    private function sortProductsForRecommendation(Collection $products, array $intent): Collection
    {
        return $products->sort(function (array $left, array $right) use ($intent): int {
            $rightScore = $this->computeProductScore($right, $intent);
            $leftScore = $this->computeProductScore($left, $intent);
            $scoreCompare = $rightScore <=> $leftScore;

            if ($scoreCompare !== 0) {
                return $scoreCompare;
            }

            $soldCompare = ((int) $right['sold_quantity']) <=> ((int) $left['sold_quantity']);

            if ($soldCompare !== 0) {
                return $soldCompare;
            }

            return ((float) $left['price']) <=> ((float) $right['price']);
        })->values();
    }

    private function computeProductScore(array $product, array $intent): int
    {
        $score = 0;
        $matchedBrands = $intent['matched_brands'];
        $matchedCategories = $intent['matched_categories'];
        $tokens = $intent['tokens'];
        $priceIntent = $intent['price_intent'];
        $normalizedName = $this->normalizeText((string) $product['name']);

        if ($matchedBrands->contains($product['brand'])) {
            $score += 120;
        }

        if ($matchedCategories->contains($product['category'])) {
            $score += 90;
        }

        foreach ($tokens as $token) {
            if ($token === '') {
                continue;
            }

            if (str_contains($normalizedName, $token)) {
                $score += 24;
                continue;
            }

            if (str_contains((string) $product['search_text'], $token)) {
                $score += 10;
            }
        }

        if ($priceIntent !== null) {
            if ($this->priceMatches((float) $product['price'], $priceIntent)) {
                $score += 100;
            }

            if (($priceIntent['target'] ?? null) !== null) {
                $distance = abs((float) $product['price'] - (float) $priceIntent['target']);
                $score += max(0, 40 - (int) floor($distance / 500000));
            }
        }

        $score += min(30, (int) floor(((int) $product['sold_quantity']) / 2));
        $score += min(10, max(0, (int) $product['stock']));

        return $score;
    }

    private function productMatchesTokens(array $product, array $tokens): bool
    {
        foreach ($tokens as $token) {
            if ($token !== '' && str_contains((string) $product['search_text'], $token)) {
                return true;
            }
        }

        return false;
    }

    private function extractPriceIntent(string $message): ?array
    {
        $source = mb_strtolower($message, 'UTF-8');

        if (preg_match('/(?:từ|tu)?\s*([0-9][0-9\.,]*)\s*(tr|triệu|m|k)?\s*(?:-|đến|den|toi|tới)\s*([0-9][0-9\.,]*)\s*(tr|triệu|m|k)?/u', $source, $matches)) {
            $min = $this->toVnd($matches[1], $matches[2] ?? null);
            $max = $this->toVnd($matches[3], $matches[4] ?? ($matches[2] ?? null));

            if ($min !== null && $max !== null) {
                return [
                    'type' => 'range',
                    'min' => min($min, $max),
                    'max' => max($min, $max),
                    'target' => (min($min, $max) + max($min, $max)) / 2,
                ];
            }
        }

        if (preg_match('/(?:dưới|duoi|không quá|khong qua|tối đa|toi da|max)\s*([0-9][0-9\.,]*)\s*(tr|triệu|m|k)?/u', $source, $matches)) {
            $max = $this->toVnd($matches[1], $matches[2] ?? null);

            if ($max !== null) {
                return [
                    'type' => 'max',
                    'min' => null,
                    'max' => $max,
                    'target' => $max,
                ];
            }
        }

        if (preg_match('/(?:trên|tren|từ|tu|hơn|hon|ít nhất|it nhat|min)\s*([0-9][0-9\.,]*)\s*(tr|triệu|m|k)?/u', $source, $matches)) {
            $min = $this->toVnd($matches[1], $matches[2] ?? null);

            if ($min !== null) {
                return [
                    'type' => 'min',
                    'min' => $min,
                    'max' => null,
                    'target' => $min,
                ];
            }
        }

        if (preg_match('/(?:khoảng|khoang|tầm|tam|quanh|gần|gan)\s*([0-9][0-9\.,]*)\s*(tr|triệu|m|k)?/u', $source, $matches)) {
            $target = $this->toVnd($matches[1], $matches[2] ?? null);

            if ($target !== null) {
                $delta = max(500000, (int) round($target * self::APPROX_PRICE_RATIO));

                return [
                    'type' => 'approx',
                    'min' => $target - $delta,
                    'max' => $target + $delta,
                    'target' => $target,
                ];
            }
        }

        if (
            preg_match('/([0-9][0-9\.,]*)\s*(tr|triệu|m|k)\b/u', $source, $matches)
            && $this->containsAny($this->normalizeText($message), ['gia', 'trieu', 'tam', 'khoang', 'goi y', 'tu van', 'de xuat'])
        ) {
            $target = $this->toVnd($matches[1], $matches[2] ?? null);

            if ($target !== null) {
                $delta = max(500000, (int) round($target * self::APPROX_PRICE_RATIO));

                return [
                    'type' => 'approx',
                    'min' => $target - $delta,
                    'max' => $target + $delta,
                    'target' => $target,
                ];
            }
        }

        return null;
    }

    private function toVnd(string $number, ?string $unit): ?int
    {
        $raw = trim($number);

        if ($raw === '') {
            return null;
        }

        $normalizedUnit = $this->normalizeText((string) $unit);

        if (preg_match('/^\d{1,3}(\.\d{3})+$/', $raw) === 1 || preg_match('/^\d{1,3}(,\d{3})+$/', $raw) === 1) {
            $digits = preg_replace('/\D+/', '', $raw);

            return $digits !== '' ? (int) $digits : null;
        }

        $value = (float) str_replace(',', '.', preg_replace('/[^\d,\.]+/', '', $raw) ?? '');

        if ($value <= 0) {
            return null;
        }

        return match ($normalizedUnit) {
            'tr', 'trieu', 'm' => (int) round($value * 1000000),
            'k' => (int) round($value * 1000),
            default => (int) round($value),
        };
    }

    private function priceMatches(float $price, array $priceIntent): bool
    {
        $min = $priceIntent['min'] ?? null;
        $max = $priceIntent['max'] ?? null;

        if ($min !== null && $price < $min) {
            return false;
        }

        if ($max !== null && $price > $max) {
            return false;
        }

        return true;
    }

    private function describeIntent(array $intent): string
    {
        $parts = [];

        if ($intent['matched_brands']->isNotEmpty()) {
            $parts[] = 'thuộc thương hiệu ' . $intent['matched_brands']->implode(', ');
        }

        if ($intent['matched_categories']->isNotEmpty()) {
            $parts[] = 'thuộc danh mục ' . $intent['matched_categories']->implode(', ');
        }

        if ($intent['price_intent'] !== null) {
            $parts[] = $this->describePriceIntent($intent['price_intent']);
        }

        return $parts === [] ? 'đúng yêu cầu này' : implode(' ', $parts);
    }

    private function describePriceIntent(array $priceIntent): string
    {
        return match ((string) ($priceIntent['type'] ?? 'approx')) {
            'range' => 'trong khoảng '
                . $this->formatCurrency((float) $priceIntent['min'])
                . ' - '
                . $this->formatCurrency((float) $priceIntent['max']),
            'max' => 'giá dưới ' . $this->formatCurrency((float) $priceIntent['max']),
            'min' => 'giá từ ' . $this->formatCurrency((float) $priceIntent['min']) . ' trở lên',
            default => 'quanh ' . $this->formatCurrency((float) ($priceIntent['target'] ?? 0)),
        };
    }

    private function formatProductLine(array $product, bool $showBrand = true): string
    {
        $segments = [$product['name'], $product['price_label']];

        if ($showBrand && $product['brand'] !== '') {
            $segments[] = $product['brand'];
        }

        return '- ' . implode(' - ', $segments);
    }

    private function formatCurrency(float $amount): string
    {
        return number_format($amount, 0, ',', '.') . ' đ';
    }

    private function normalizeText(string $value): string
    {
        $ascii = Str::ascii(mb_strtolower($value, 'UTF-8'));
        $collapsed = preg_replace('/[^a-z0-9]+/', ' ', $ascii) ?? '';

        return trim(preg_replace('/\s+/', ' ', $collapsed) ?? '');
    }

    private function matchFacetValues(string $normalizedMessage, Collection $values): Collection
    {
        return $values->filter(function (string $value) use ($normalizedMessage): bool {
            $normalizedValue = $this->normalizeText($value);

            if ($normalizedValue === '') {
                return false;
            }

            return str_contains(' ' . $normalizedMessage . ' ', ' ' . $normalizedValue . ' ');
        })->values();
    }

    private function extractSearchTokens(string $normalizedMessage): array
    {
        $stopWords = [
            'ban', 'can', 'cho', 'co', 'cua', 'dang', 'de', 'den', 'dong', 'duoi', 'gia', 'gi', 'goi', 'hang',
            'hieu', 'ho', 'hot', 'khoang', 'loai', 'mau', 'minh', 'mot', 'muon', 'nao', 'nhung', 'noi', 'pham',
            'pho', 'san', 'tam', 'tim', 'toi', 'tren', 'trieu', 'tu', 'tuvan', 'van', 'watch', 'web', 'y',
            'thuong', 'danh', 'muc', 'xuat',
        ];

        return collect(explode(' ', $normalizedMessage))
            ->map(static fn (string $token): string => trim($token))
            ->filter(function (string $token) use ($stopWords): bool {
                if ($token === '' || in_array($token, $stopWords, true)) {
                    return false;
                }

                return strlen($token) >= 2 || is_numeric($token);
            })
            ->unique()
            ->values()
            ->all();
    }

    private function containsAny(string $haystack, array $needles): bool
    {
        foreach ($needles as $needle) {
            if ($needle !== '' && str_contains($haystack, $needle)) {
                return true;
            }
        }

        return false;
    }

    private function hasProductSignal(string $normalizedMessage): bool
    {
        return $this->containsAny($normalizedMessage, [
            'dong ho',
            'watch',
            'goi y',
            'tu van',
            'de xuat',
            'san pham',
            'gia',
            'trieu',
            'mau',
            'thuong hieu',
            'danh muc',
            'ban chay',
            'noi bat',
        ]);
    }

    private function asksForOrderStatus(string $normalizedMessage): bool
    {
        return $this->containsAny($normalizedMessage, ['don hang', 'kiem tra don', 'trang thai don', 'ma don'])
            || preg_match('/ord-\d+/i', $normalizedMessage);
    }

    private function buildOrderStatusReply(string $message, Collection $catalog): string
    {
        $currentUser = auth()->user();
        if (!$currentUser) {
            return 'Bạn vui lòng đăng nhập để mình có thể hỗ trợ kiểm tra trạng thái đơn hàng nhé.';
        }

        // Tìm mã đơn hàng trong tin nhắn
        preg_match('/ord-[\w-]+/i', $message, $matches);
        $orderNumber = $matches[0] ?? null;

        $query = \App\Models\Order::query()->with(['items.product']);

        if ($orderNumber) {
            $order = $query->where('order_number', 'LIKE', "%{$orderNumber}%")->first();
            if (!$order) {
                return "Mình không tìm thấy đơn hàng có mã {$orderNumber} trong hệ thống.";
            }
            return $this->formatOrderInfo($order);
        }

        // Nếu không có mã đơn, tìm các đơn hàng của user
        $email = $currentUser->email;
        $orders = $query->whereHas('customer', function ($q) use ($email) {
            $q->where('email', $email);
        })->latest()->take(3)->get();

        if ($orders->isEmpty()) {
            return 'Hiện tại bạn không có đơn hàng nào trong hệ thống.';
        }

        if ($orders->count() === 1) {
            return "Mình tìm thấy đơn hàng gần nhất của bạn:\n" . $this->formatOrderInfo($orders->first());
        }

        $orderList = $orders->map(function ($o) {
            $statusMap = [
                'pending' => 'Chờ xử lý',
                'processing' => 'Đang giao',
                'completed' => 'Hoàn thành',
                'cancelled' => 'Đã hủy',
            ];
            $status = $statusMap[$o->status] ?? $o->status;
            return "- **{$o->order_number}**: {$status} (" . number_format($o->total, 0, ',', '.') . " đ)";
        })->implode("\n");

        return "Bạn đang có " . $orders->count() . " đơn hàng gần đây:\n" . $orderList . "\n\nBạn muốn xem chi tiết mã đơn nào hãy gõ mã đó giúp mình nhé (Ví dụ: {$orders->first()->order_number})";
    }

    private function formatOrderInfo(\App\Models\Order $order): string
    {
        $statusMap = [
            'pending' => 'Đang chờ xử lý',
            'processing' => 'Đang đóng gói/vận chuyển',
            'completed' => 'Đã giao thành công',
            'cancelled' => 'Đã hủy',
        ];

        $statusLabel = $statusMap[$order->status] ?? $order->status;
        $items = $order->items->map(fn($item) => "- " . ($item->product->name ?? 'Sản phẩm') . " (x{$item->quantity})")->implode("\n");
        $total = number_format($order->total, 0, ',', '.') . ' đ';

        return "📦 Mã đơn: **{$order->order_number}**\n"
            . "Trạng thái: **{$statusLabel}**\n"
            . "Tổng tiền: **{$total}**\n"
            . "Sản phẩm:\n{$items}";
    }

    private function asksForBrandList(string $normalizedMessage): bool
    {
        return $this->containsAny($normalizedMessage, ['thuong hieu', 'brand'])
            && $this->containsAny($normalizedMessage, ['nao', 'co gi', 'danh sach', 'tat ca', 'hien co']);
    }

    private function asksForCategoryList(string $normalizedMessage): bool
    {
        return $this->containsAny($normalizedMessage, ['danh muc', 'phan loai', 'category'])
            && $this->containsAny($normalizedMessage, ['nao', 'co gi', 'danh sach', 'tat ca', 'hien co']);
    }

    private function asksForTopSelling(string $normalizedMessage): bool
    {
        return $this->containsAny($normalizedMessage, ['ban chay', 'noi bat', 'hot', 'pho bien']);
    }
}
