<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Customer;
use App\Models\Notification;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(Request $request): View
    {
        $summary = $this->buildCartSummary($request);

        return view('cart.index', [
            'cart_items' => $summary['items'],
            'cart_subtotal' => $summary['subtotal'],
            'cart_shipping_fee' => $summary['shipping_fee'],
            'cart_total' => $summary['total'],
        ]);
    }

    public function checkout(Request $request): View
    {
        $summary = $this->buildCartSummary($request);
        $currentUser = Auth::user();

        return view('cart.checkout', [
            'cart_items' => $summary['items'],
            'cart_subtotal' => $summary['subtotal'],
            'cart_shipping_fee' => $summary['shipping_fee'],
            'cart_total' => $summary['total'],
            'checkout_name' => old('customer_name', (string) ($currentUser?->name ?? '')),
            'checkout_email' => old('customer_email', (string) ($currentUser?->email ?? '')),
            'checkout_phone' => old('customer_phone', (string) ($currentUser?->phone ?? '')),
            'checkout_payment_method' => old('payment_method', 'cod'),
            'checkout_shipping_method' => old('shipping_method', 'delivery'),
            'checkout_pickup_store_choice' => old('pickup_store_choice', ''),
            'checkout_shipping_city' => old('shipping_city', (string) ($currentUser?->shipping_city ?? '')),
            'checkout_shipping_ward' => old('shipping_ward', (string) ($currentUser?->shipping_ward ?? '')),
            'checkout_shipping_street' => old('shipping_street', (string) ($currentUser?->shipping_street ?? '')),
            'checkout_shipping_note' => old('shipping_note', (string) ($currentUser?->shipping_note ?? '')),
        ]);
    }

    public function placeOrder(Request $request): RedirectResponse
    {
        $currentUser = Auth::user();
        abort_unless($currentUser instanceof User, 403);

        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_email' => ['required', 'email', 'max:255'],
            'customer_phone' => ['nullable', 'string', 'max:255'],
            'payment_method' => ['required', 'in:cod,bank_transfer'],
            'shipping_method' => ['required', 'in:delivery,pickup'],
            'shipping_city' => ['nullable', 'string', 'max:255'],
            'shipping_ward' => ['nullable', 'string', 'max:255'],
            'shipping_street' => ['nullable', 'string', 'max:255'],
            'shipping_note' => ['nullable', 'string', 'max:500'],
            'pickup_store_choice' => ['nullable', 'string', 'max:255'],
            'other_receiver' => ['nullable', 'in:1'],
            'other_receiver_salutation' => ['nullable', 'in:anh,chi'],
            'other_receiver_name' => ['nullable', 'string', 'max:255'],
            'other_receiver_phone' => ['nullable', 'string', 'max:255'],
        ]);

        $data['customer_email'] = trim((string) $currentUser->email);

        if ($data['shipping_method'] === 'pickup') {
            $request->validate([
                'pickup_store_choice' => ['required', 'string', 'max:255'],
            ]);
        } else {
            $request->validate([
                'shipping_city' => ['required', 'string', 'max:255'],
                'shipping_ward' => ['required', 'string', 'max:255'],
                'shipping_street' => ['required', 'string', 'max:255'],
            ]);
        }

        $otherReceiverName = null;
        $otherReceiverPhone = null;
        $otherReceiverSalutation = null;

        if ($request->boolean('other_receiver')) {
            $receiverData = $request->validate([
                'other_receiver_name' => ['required', 'string', 'max:255'],
                'other_receiver_phone' => ['required', 'string', 'max:255'],
            ]);

            $otherReceiverName = trim((string) $receiverData['other_receiver_name']);
            $otherReceiverPhone = trim((string) $receiverData['other_receiver_phone']);
            $otherReceiverSalutation = strtolower(trim((string) ($data['other_receiver_salutation'] ?? '')));
        }

        $summary = $this->buildCartSummary($request);

        if ($summary['items'] === []) {
            return redirect()->route('cart.index')->with('error', 'Giỏ hàng trống, không thể tạo đơn hàng.');
        }

        $createdOrder = DB::transaction(function () use ($data, $summary, $otherReceiverName, $otherReceiverPhone, $otherReceiverSalutation): Order {
            $customer = Customer::query()->firstOrCreate(
                ['email' => $data['customer_email']],
                [
                    'name' => $data['customer_name'],
                    'phone' => $data['customer_phone'] ?: null,
                ]
            );

            $customer->update([
                'name' => $data['customer_name'],
                'phone' => $data['customer_phone'] ?: null,
            ]);

            $order = Order::create([
                'customer_id' => $customer->id,
                'order_number' => Order::generateOrderNumber(),
                'subtotal' => 0,
                'shipping_fee' => (float) $summary['shipping_fee'],
                'total' => 0,
                'status' => 'pending',
                'payment_method' => $data['payment_method'],
                'shipping_method' => $data['shipping_method'],
                'shipping_city' => $data['shipping_method'] === 'delivery' ? ($data['shipping_city'] ?: null) : null,
                'shipping_ward' => $data['shipping_method'] === 'delivery' ? ($data['shipping_ward'] ?: null) : null,
                'shipping_street' => $data['shipping_method'] === 'delivery' ? ($data['shipping_street'] ?: null) : null,
                'shipping_note' => $data['shipping_method'] === 'delivery' ? ($data['shipping_note'] ?: null) : null,
                'pickup_store_choice' => $data['shipping_method'] === 'pickup' ? ($data['pickup_store_choice'] ?: null) : null,
                'other_receiver_salutation' => $otherReceiverName !== null ? ($otherReceiverSalutation !== '' ? $otherReceiverSalutation : null) : null,
                'other_receiver_name' => $otherReceiverName,
                'other_receiver_phone' => $otherReceiverPhone,
            ]);

            $itemsBySlug = [];

            foreach ($summary['items'] as $item) {
                $itemsBySlug[(string) ($item['slug'] ?? '')] = $item;
            }

            $products = Product::query()
                ->whereIn('slug', array_keys($itemsBySlug))
                ->lockForUpdate()
                ->get()
                ->keyBy('slug');

            $subtotal = 0.0;

            foreach ($itemsBySlug as $slug => $item) {
                $product = $products->get($slug);

                if (! $product instanceof Product) {
                    throw ValidationException::withMessages([
                        'checkout' => 'Một số sản phẩm trong giỏ không còn tồn tại, vui lòng kiểm tra lại giỏ hàng.',
                    ]);
                }

                $quantity = max(1, (int) ($item['quantity'] ?? 1));

                if ((int) $product->stock < $quantity) {
                    throw ValidationException::withMessages([
                        'checkout' => 'Sản phẩm "' . (string) $product->name . '" không đủ tồn kho để thanh toán.',
                    ]);
                }

                $unitPrice = (float) $product->price;
                $lineTotal = $unitPrice * $quantity;

                $order->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'total_price' => $lineTotal,
                ]);

                $product->decrement('stock', $quantity);
                $subtotal += $lineTotal;
            }

            $order->update([
                'subtotal' => $subtotal,
                'total' => $subtotal + (float) $order->shipping_fee,
            ]);

            // Notify Admin about new order
            $admins = User::where('role', 'admin')->get();
            foreach ($admins as $admin) {
                // 1. Gửi thông báo trong hệ thống (Notification)
                Notification::create([
                    'user_id' => $admin->id,
                    'title' => 'Đơn hàng mới',
                    'message' => "Có đơn hàng mới #{$order->order_number} từ khách hàng {$data['customer_name']}.",
                    'type' => 'success',
                    'link' => route('orders.show', $order),
                ]);

                // 2. Gửi email thông báo
                try {
                    \Illuminate\Support\Facades\Mail::to($admin->email)->send(new \App\Mail\AdminNewOrderMail($order));
                } catch (\Exception $e) {
                    \Illuminate\Support\Facades\Log::error('Không thể gửi email thông báo đơn hàng mới: ' . $e->getMessage());
                }
            }

            return $order;
        });

        $this->saveCurrentCart($request, []);

        if ($data['payment_method'] === 'bank_transfer') {
            return redirect()->route('orders.payment-qr', $createdOrder);
        }

        $successMessage = 'Đặt hàng thành công. Bạn sẽ thanh toán khi nhận hàng. Vui lòng chờ xác nhận đơn.';

        return redirect()
            ->route('orders.show', $createdOrder)
            ->with('success', $successMessage);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'action' => ['required', 'in:adjust_cart_quantity,set_cart_quantity'],
            'slug' => ['required', 'string', 'max:255'],
            'direction' => ['nullable', 'in:increase,decrease,remove_all'],
            'quantity' => ['nullable', 'integer', 'min:1'],
        ]);

        $slug = trim((string) $data['slug']);
        $action = (string) $data['action'];
        $direction = (string) ($data['direction'] ?? '');
        $newQtyInput = isset($data['quantity']) ? (int) $data['quantity'] : null;

        $cartData = $this->getCurrentCart($request);

        if ($action === 'adjust_cart_quantity' && $direction === 'remove_all') {
            unset($cartData[$slug]);
            $this->saveCurrentCart($request, $cartData);
            return redirect()->route('cart.index')->with('success', 'Đã xóa sản phẩm khỏi giỏ hàng.');
        }

        if (! array_key_exists($slug, $cartData)) {
            return redirect()->route('cart.index');
        }

        $product = Product::query()->where('slug', $slug)->first();
        if (! $product instanceof Product) {
            unset($cartData[$slug]);
            $this->saveCurrentCart($request, $cartData);
            return redirect()->route('cart.index');
        }

        $stock = max(0, (int) $product->stock);
        $currentQuantity = max(0, (int) $cartData[$slug]);

        if ($action === 'set_cart_quantity' && $newQtyInput !== null) {
            if ($newQtyInput > $stock) {
                return redirect()->back()->with('error', 'Rất tiếc, sản phẩm này chỉ còn ' . $stock . ' sản phẩm trong kho.');
            }
            $cartData[$slug] = $newQtyInput;
        } elseif ($action === 'adjust_cart_quantity') {
            if ($direction === 'increase') {
                $nextQuantity = $currentQuantity + 1;
                if ($nextQuantity > $stock) {
                    return redirect()->back()->with('error', 'Rất tiếc, sản phẩm này chỉ còn ' . $stock . ' sản phẩm trong kho.');
                }
                $cartData[$slug] = $nextQuantity;
            } else {
                $nextQuantity = $currentQuantity - 1;
                if ($nextQuantity <= 0) {
                    unset($cartData[$slug]);
                } else {
                    $cartData[$slug] = $nextQuantity;
                }
            }
        }

        $this->saveCurrentCart($request, $cartData);

        return redirect()->route('cart.index')->with('success', 'Đã cập nhật giỏ hàng.');
    }

    public function add(Request $request, string $slug): RedirectResponse
    {
        $product = Product::query()
            ->published()
            ->where('slug', trim($slug))
            ->firstOrFail();

        $cartData = $this->getCurrentCart($request);
        $existing = max(0, (int) ($cartData[$product->slug] ?? 0));
        $stock = max(1, (int) $product->stock);

        $nextQuantity = $existing + 1;
        if ($nextQuantity > $stock) {
            return redirect()->back()->with('error', 'Rất tiếc, sản phẩm này chỉ còn ' . $stock . ' sản phẩm trong kho.');
        }

        $cartData[$product->slug] = $nextQuantity;
        $this->saveCurrentCart($request, $cartData);

        return redirect()->route('cart.index')->with('success', 'Đã thêm sản phẩm vào giỏ hàng.');
    }

    public function paymentQr(Order $order): View
    {
        // Đảm bảo chỉ người sở hữu đơn hàng mới xem được trang này
        $currentUser = Auth::user();
        if ($order->customer->email !== $currentUser->email) {
            abort(403);
        }

        return view('cart.payment_qr', compact('order'));
    }

    public function autoConfirm(Order $order): RedirectResponse
    {
        // Nếu đơn hàng chưa được xử lý bởi admin (vẫn là pending) thì mới cập nhật thành processing
        if ($order->status === 'pending') {
            $order->update([
                'status' => 'processing',
                'payment_status' => 'paid'
            ]);

            // Notify user about successful payment
            $user = Auth::user();
            if ($user) {
                Notification::create([
                    'user_id' => $user->id,
                    'title' => 'Thanh toán thành công',
                    'message' => "Đơn hàng #{$order->order_number} của bạn đã được thanh toán thành công và đang được xử lý.",
                    'type' => 'success',
                    'link' => route('orders.show', $order),
                ]);
            }
        }

        return redirect()->route('orders.show', $order)->with('success', 'Thanh toán thành công! Đơn hàng đang được xử lý.');
    }

    public function checkStatus(Order $order): array
    {
        return [
            'status' => $order->status,
            'payment_status' => $order->payment_status,
            'is_confirmed' => $order->status !== 'pending'
        ];
    }

    private function getCurrentCart(Request $request): array
    {
        $currentUser = Auth::user();

        // Nếu đã đăng nhập, ưu tiên lấy từ Database
        if ($currentUser instanceof User) {
            $cart = Cart::where('user_id', $currentUser->id)->where('status', 'active')->first();
            if ($cart) {
                return $cart->items->pluck('quantity', 'product.slug')->toArray();
            }
            return [];
        }

        // Nếu chưa đăng nhập, lấy từ Session
        $allCarts = $request->session()->get('cart_by_user', []);
        if (! is_array($allCarts)) {
            $allCarts = [];
        }

        $ownerKey = $this->resolveCartOwnerKey($request);
        $cart = $allCarts[$ownerKey] ?? [];

        return is_array($cart) ? $cart : [];
    }

    private function saveCurrentCart(Request $request, array $cartData): void
    {
        $currentUser = Auth::user();

        // Nếu đã đăng nhập, lưu vào Database
        if ($currentUser instanceof User) {
            DB::transaction(function () use ($currentUser, $cartData) {
                $cart = Cart::firstOrCreate(
                    ['user_id' => $currentUser->id, 'status' => 'active'],
                    ['customer_id' => null]
                );

                // Xóa các item cũ không còn trong cartData
                $cart->items()->whereHas('product', function ($query) use ($cartData) {
                    $query->whereNotIn('slug', array_keys($cartData));
                })->delete();

                // Cập nhật hoặc thêm mới
                foreach ($cartData as $slug => $quantity) {
                    $product = Product::where('slug', $slug)->first();
                    if ($product) {
                        CartItem::updateOrCreate(
                            ['cart_id' => $cart->id, 'product_id' => $product->id],
                            [
                                'quantity' => $quantity,
                                'unit_price' => $product->price,
                                'line_total' => $product->price * $quantity
                            ]
                        );
                    }
                }

                // Nếu giỏ hàng trống hoàn toàn thì có thể xóa luôn cart
                if (empty($cartData)) {
                    $cart->delete();
                }
            });

            return;
        }

        // Nếu chưa đăng nhập, lưu vào Session như cũ
        $allCarts = $request->session()->get('cart_by_user', []);
        if (! is_array($allCarts)) {
            $allCarts = [];
        }

        $ownerKey = $this->resolveCartOwnerKey($request);

        if ($cartData === []) {
            unset($allCarts[$ownerKey]);
        } else {
            $allCarts[$ownerKey] = $cartData;
        }

        $request->session()->put('cart_by_user', $allCarts);
    }

    private function resolveCartOwnerKey(Request $request): string
    {
        $currentUser = Auth::user();

        if ($currentUser instanceof User) {
            return 'user_' . $currentUser->id;
        }

        return 'session_' . $request->session()->getId();
    }

    private function buildCartSummary(Request $request): array
    {
        $cartData = $this->getCurrentCart($request);
        $cartItems = [];

        if ($cartData !== []) {
            $products = Product::query()
                ->whereIn('slug', array_keys($cartData))
                ->get()
                ->keyBy('slug');

            foreach ($cartData as $slug => $quantity) {
                $quantity = max(0, (int) $quantity);
                if ($quantity <= 0) {
                    continue;
                }

                $product = $products->get((string) $slug);
                if (! $product instanceof Product) {
                    continue;
                }

                $cartItems[] = [
                    'slug' => (string) $slug,
                    'name' => (string) $product->name,
                    'image_url' => $this->resolveImagePath($product->image),
                    'quantity' => $quantity,
                    'unit_price' => (float) $product->price,
                ];
            }
        }

        $subtotal = array_reduce($cartItems, static function (float $carry, array $item): float {
            return $carry + ((float) $item['unit_price'] * (int) $item['quantity']);
        }, 0.0);

        $shippingFee = $subtotal > 0 ? 50000 : 0;

        return [
            'items' => $cartItems,
            'subtotal' => $subtotal,
            'shipping_fee' => $shippingFee,
            'total' => $subtotal + $shippingFee,
        ];
    }

    private function resolveImagePath(?string $image): string
    {
        $imagePath = trim((string) $image);

        if ($imagePath === '') {
            return '';
        }

        $normalizedPath = str_replace('\\', '/', $imagePath);

        if (preg_match('/^https?:\/\//i', $normalizedPath) === 1 || str_starts_with($normalizedPath, '/')) {
            return $normalizedPath;
        }

        if (str_starts_with($normalizedPath, 'public/')) {
            $normalizedPath = substr($normalizedPath, 7);
        }

        if (str_starts_with($normalizedPath, 'storage/')) {
            return '/' . ltrim($normalizedPath, '/');
        }

        return '/storage/' . ltrim($normalizedPath, '/');
    }
}
