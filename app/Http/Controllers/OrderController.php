<?php

namespace App\Http\Controllers;

use App\Http\Requests\OrderRequest;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Notification;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductReview;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $currentUser = Auth::user();
        $isAdmin = $currentUser instanceof User && $currentUser->isAdmin();

        $query = Order::with(['customer', 'items.product'])->latest();

        // Admin sees everything, users see only their own
        if (! $isAdmin) {
            $email = trim((string) $currentUser->email);
            $phone = trim((string) ($currentUser?->phone ?? ''));

            $query->whereHas('customer', function ($builder) use ($email, $phone): void {
                $builder->where('email', $email);

                if ($phone !== '') {
                    $builder->orWhere('phone', $phone);
                }
            });
        }

        if ($request->filled('search')) {
            $search = trim($request->string('search')->toString());

            $query->where(function ($builder) use ($search): void {
                $builder->where('order_number', 'like', "%{$search}%")
                    ->orWhere('status', 'like', "%{$search}%")
                    ->orWhereHas('customer', function ($customerQuery) use ($search): void {
                        $customerQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%");
                    })
                    ->orWhereHas('items.product', function ($productQuery) use ($search): void {
                        $productQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        return view('orders.index', [
            'is_admin' => $isAdmin,
            'orders' => $query->paginate(6)->withQueryString(),
        ]);
    }

    public function create(): View
    {
        $this->ensureAdmin();

        return view('orders.create', [
            'products' => Product::published()->orderBy('name')->get(),
        ]);
    }

    public function store(OrderRequest $request): RedirectResponse
    {
        $this->ensureAdmin();

        $data = $request->validated();

        DB::transaction(function () use ($data): void {
            $customer = Customer::firstOrCreate(
                ['email' => $data['customer_email']],
                ['name' => $data['customer_name']]
            );

            $order = Order::create([
                'customer_id' => $customer->id,
                'order_number' => Order::generateOrderNumber(),
                'subtotal' => 0,
                'shipping_fee' => $data['shipping_fee'] ?? 0,
                'total' => 0,
                'status' => 'pending',
                'payment_method' => 'cod',
            ]);

            $product = Product::findOrFail($data['product_id']);
            $quantity = (int) $data['quantity'];
            $unitPrice = (float) $product->price;
            $subtotal = $unitPrice * $quantity;

            $order->items()->create([
                'product_id' => $product->id,
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'total_price' => $subtotal,
            ]);

            $order->update([
                'subtotal' => $subtotal,
                'total' => $subtotal + (float) $order->shipping_fee,
            ]);
        });

        return redirect()->route('orders.index')->with('success', 'Đã tạo đơn hàng mới.');
    }

    public function show(Order $order): View
    {
        $currentUser = Auth::user();
        $isAdmin = $currentUser instanceof User && $currentUser->isAdmin();

        if (! $isAdmin) {
            abort_unless($currentUser instanceof User && $this->belongsToCurrentUser($order, $currentUser), 403);
        }

        return view('orders.show', [
            'is_admin' => $isAdmin,
            'order' => $order->load(['customer', 'items.product', 'items.review']),
        ]);
    }

    public function submitReview(Request $request, Order $order, OrderItem $item): RedirectResponse
    {
        $currentUser = Auth::user();
        abort_unless($currentUser instanceof User && ! $currentUser->isAdmin(), 403);
        abort_unless($this->belongsToCurrentUser($order, $currentUser), 403);
        abort_unless((int) $item->order_id === (int) $order->id, 404);

        $status = strtolower(trim((string) $order->status));
        if ($status !== 'completed') {
            return redirect()
                ->route('orders.show', $order)
                ->with('error', 'Chỉ có thể đánh giá khi đơn hàng đã hoàn thành.');
        }

        $data = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        $productId = (int) $item->product_id;
        abort_if($productId <= 0, 404);

        ProductReview::updateOrCreate(
            ['order_item_id' => $item->id],
            [
                'order_id' => $order->id,
                'product_id' => $productId,
                'customer_id' => $order->customer_id,
                'rating' => (int) $data['rating'],
                'comment' => trim((string) ($data['comment'] ?? '')) ?: null,
            ]
        );

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Đã gửi đánh giá sản phẩm.');
    }

    public function edit(Order $order): View
    {
        $this->ensureAdmin();

        return view('orders.edit', [
            'order' => $order->load(['customer', 'items.product']),
        ]);
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $this->ensureAdmin();

        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_email' => ['required', 'email', 'max:255'],
            'customer_phone' => ['nullable', 'string', 'max:255'],
            'shipping_fee' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:pending,processing,shipping,completed,cancelled'],
        ]);

        DB::transaction(function () use ($order, $data): void {
            $oldStatus = $order->status;
            $customer = Customer::query()
                ->where('email', $data['customer_email'])
                ->first();

            if (! $customer) {
                $customer = Customer::create([
                    'name' => $data['customer_name'],
                    'email' => $data['customer_email'],
                    'phone' => $data['customer_phone'] ?: null,
                ]);
            } else {
                $customer->update([
                    'name' => $data['customer_name'],
                    'phone' => $data['customer_phone'] ?: null,
                ]);
            }

            $shippingFee = (float) $data['shipping_fee'];
            $subtotal = (float) $order->items()->sum('total_price');

            $order->update([
                'customer_id' => $customer->id,
                'shipping_fee' => $shippingFee,
                'subtotal' => $subtotal,
                'total' => $subtotal + $shippingFee,
                'status' => $data['status'],
            ]);

            // If admin sets to completed, ensure payment status is also paid
            if ($data['status'] === 'completed' && $order->payment_status !== 'paid') {
                $order->update(['payment_status' => 'paid']);
            }

            // Notify user about status change
            if ($oldStatus !== $data['status']) {
                $user = User::where('email', $customer->email)->first();
                if ($user) {
                    $statusLabels = [
                        'pending' => 'Chờ xử lý',
                        'processing' => 'Đang xử lý',
                        'shipping' => 'Đang giao hàng',
                        'completed' => 'Đã hoàn thành',
                        'cancelled' => 'Đã hủy',
                    ];
                    $newStatusLabel = $statusLabels[$data['status']] ?? $data['status'];

                    Notification::create([
                        'user_id' => $user->id,
                        'title' => 'Cập nhật đơn hàng',
                        'message' => "Đơn hàng #{$order->order_number} của bạn đã được cập nhật sang trạng thái: {$newStatusLabel}.",
                        'type' => $data['status'] === 'cancelled' ? 'error' : 'success',
                        'link' => route('orders.show', $order),
                    ]);
                }
            }
        });

        return redirect()->route('orders.index')->with('success', 'Đã cập nhật đơn hàng.');
    }

    public function cancel(Order $order): RedirectResponse
    {
        $currentUser = Auth::user();
        // Kiểm tra quyền sở hữu đơn hàng (không phải admin)
        abort_unless($currentUser instanceof User && ! $currentUser->isAdmin(), 403);
        abort_unless($this->belongsToCurrentUser($order, $currentUser), 403);

        $status = strtolower(trim((string) $order->status));

        // Chỉ cho phép hủy khi đang ở trạng thái pending hoặc processing
        if (! in_array($status, ['pending', 'processing'])) {
            return redirect()
                ->route('orders.show', $order)
                ->with('error', 'Trạng thái đơn hàng không thể hủy.');
        }

        $order->update(['status' => 'cancelled']);

        // Thông báo cho Admin khi user hủy đơn
        $admins = User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            Notification::create([
                'user_id' => $admin->id,
                'title' => 'Đơn hàng đã bị hủy',
                'message' => "Khách hàng đã hủy đơn hàng #{$order->order_number}.",
                'type' => 'error',
                'link' => route('orders.show', $order),
            ]);
        }

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Đơn hàng đã được hủy thành công.');
    }

    public function countPending(): \Illuminate\Http\JsonResponse
    {
        $this->ensureAdmin();

        $count = Order::where('status', 'pending')->count();

        return response()->json(['count' => $count]);
    }

    private function ensureAdmin(): void
    {
        $currentUser = Auth::user();
        abort_unless($currentUser instanceof User && $currentUser->isAdmin(), 403);
    }

    private function belongsToCurrentUser(Order $order, User $currentUser): bool
    {
        $email = trim((string) $currentUser->email);
        $phone = trim((string) ($currentUser->phone ?? ''));

        return $order->customer()
            ->where(function ($builder) use ($email, $phone): void {
                $builder->where('email', $email);

                if ($phone !== '') {
                    $builder->orWhere('phone', $phone);
                }
            })
            ->exists();
    }
}