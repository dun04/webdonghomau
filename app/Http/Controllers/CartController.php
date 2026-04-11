<?php

namespace App\Http\Controllers;

use App\Models\Customer;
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
            'shipping_city' => ['nullable', 'in:ha_noi,ho_chi_minh,da_nang'],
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
                'shipping_city' => ['required', 'in:ha_noi,ho_chi_minh,da_nang'],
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

            return $order;
        });

        $this->saveCurrentCart($request, []);

        $successMessage = $data['payment_method'] === 'bank_transfer'
            ? 'Đặt hàng thành công. Vui lòng chuyển khoản để hoàn tất thanh toán. Vui lòng chờ xác nhận đơn.'
            : 'Đặt hàng thành công. Bạn sẽ thanh toán khi nhận hàng. Vui lòng chờ xác nhận đơn.';

        return redirect()
            ->route('orders.show', $createdOrder)
            ->with('success', $successMessage);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'action' => ['required', 'in:adjust_cart_quantity'],
            'slug' => ['required', 'string', 'max:255'],
            'direction' => ['required', 'in:increase,decrease'],
        ]);

        $slug = trim((string) $data['slug']);
        $direction = (string) $data['direction'];

        $cartData = $this->getCurrentCart($request);

        if (! array_key_exists($slug, $cartData)) {
            return redirect()->route('cart.index');
        }

        $currentQuantity = max(0, (int) $cartData[$slug]);

        if ($direction === 'increase') {
            $product = Product::query()->where('slug', $slug)->first();

            if (! $product instanceof Product) {
                unset($cartData[$slug]);
            } else {
                $nextQuantity = $currentQuantity + 1;
                $stock = max(1, (int) $product->stock);
                $cartData[$slug] = min($nextQuantity, $stock);
            }
        } else {
            $nextQuantity = $currentQuantity - 1;

            if ($nextQuantity <= 0) {
                unset($cartData[$slug]);
            } else {
                $cartData[$slug] = $nextQuantity;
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

        $cartData[$product->slug] = min($existing + 1, $stock);
        $this->saveCurrentCart($request, $cartData);

        return redirect()->route('cart.index')->with('success', 'Đã thêm sản phẩm vào giỏ hàng.');
    }

    private function getCurrentCart(Request $request): array
    {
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
