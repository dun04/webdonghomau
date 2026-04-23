<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    private const PRODUCT_ACCENTS = ['accent-gold', 'accent-blue', 'accent-emerald', 'accent-coral'];
    private const HOME_HIGHLIGHT_LIMIT = 8;
    private const BRAND_HIGHLIGHT_LIMIT = 5;

    public function index(): View
    {
        // Tự động tạo bảng banners nếu chưa có
        if (!\Illuminate\Support\Facades\Schema::hasTable('banners')) {
            \Illuminate\Support\Facades\Schema::create('banners', function ($table) {
                $table->id();
                $table->string('image_path');
                $table->string('alt_text')->nullable();
                $table->string('title')->nullable();
                $table->string('subtitle')->nullable();
                $table->string('link_url')->nullable();
                $table->integer('order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        $currentUser = Auth::user();
        $isAdmin = $currentUser instanceof User && $currentUser->isAdmin();

        if ($isAdmin) {
            $totalProducts = Product::count();
            $totalOrders = Order::count();
            $totalRevenue = Order::sum('total');
            $topProduct = Product::withCount('orderItems')
                ->orderByDesc('order_items_count')
                ->orderByDesc('updated_at')
                ->first();
            $newProducts = Product::with('category')
                ->latest()
                ->take(self::HOME_HIGHLIGHT_LIMIT)
                ->get()
                ->map(function (Product $product): Product {
                    $product->setAttribute('image_url', $this->resolveImagePath($product->image));

                    return $product;
                });

            $banners = [];
            if (\Illuminate\Support\Facades\Schema::hasTable('banners')) {
                $banners = \App\Models\Banner::orderBy('order')->get();
            }

            return view('dashboard.index', [
                'mode' => 'admin',
                'total_products' => $totalProducts,
                'total_orders' => $totalOrders,
                'total_revenue' => $totalRevenue,
                'top_product' => $topProduct,
                'new_products' => $newProducts,
                'banners' => $banners,
            ]);
        }

        $dashboardProducts = Product::query()
            ->with('category')
            ->withSum('orderItems as sold_quantity', 'quantity')
            ->withCount('reviews')
            ->withAvg('reviews as avg_rating', 'rating')
            ->published()
            ->orderByDesc('sold_quantity')
            ->orderByDesc('updated_at')
            ->take(self::HOME_HIGHLIGHT_LIMIT)
            ->get()
            ->values()
            ->map(function (Product $product, int $index): array {
                return [
                    'slug' => (string) $product->slug,
                    'name' => (string) $product->name,
                    'category' => (string) ($product->category?->name ?? 'Chưa phân loại'),
                    'price' => (float) $product->price,
                    'status' => $this->resolveStatusLabel($product),
                    'accent' => self::PRODUCT_ACCENTS[$index % count(self::PRODUCT_ACCENTS)],
                    'stock' => (int) $product->stock,
                    'sold_quantity' => (int) ($product->sold_quantity ?? 0),
                    'image' => $this->resolveImagePath($product->image),
                    'avg_rating' => (float) ($product->avg_rating ?? 0),
                    'reviews_count' => (int) ($product->reviews_count ?? 0),
                ];
            });

        $dbBanners = collect();
        if (\Illuminate\Support\Facades\Schema::hasTable('banners')) {
            $dbBanners = \App\Models\Banner::where('is_active', true)->orderBy('order')->get();
        }

        $heroBanners = [];

        if ($dbBanners->isEmpty()) {
            $heroBanners = [
                ['src' => '/images/banner1.jpg', 'alt' => 'Banner đồng hồ nam thời trang'],
                ['src' => '/images/banner2.jpg', 'alt' => 'Banner đồng hồ nam hiện đại'],
                ['src' => '/images/banner3.jpg', 'alt' => 'Banner đồng hồ cao cấp'],
            ];
        } else {
            foreach ($dbBanners as $b) {
                $heroBanners[] = [
                    'src' => asset('storage/' . $b->image_path),
                    'alt' => $b->title ?? 'Watch Store Banner',
                ];
            }
        }

        $brandHighlights = Brand::query()
            ->published()
            ->withSum('orderItems as sold_quantity', 'quantity')
            ->orderByDesc('sold_quantity')
            ->orderByDesc('updated_at')
            ->take(self::BRAND_HIGHLIGHT_LIMIT)
            ->get()
            ->map(fn (Brand $brand): array => [
                'slug' => (string) $brand->slug,
                'name' => (string) $brand->name,
                'country' => (string) ($brand->country ?: 'Đang cập nhật'),
                'line' => (string) ($brand->line ?: 'Watch Collection'),
                'note' => (string) ($brand->note ?: 'Thông tin thương hiệu đang được cập nhật.'),
                'sold_quantity' => (int) ($brand->sold_quantity ?? 0),
                'image' => (string) $brand->image_url,
            ])
            ->values()
            ->all();

        $userOrderQuery = Order::query();

        if ($currentUser) {
            $email = trim((string) $currentUser->email);
            $phone = trim((string) ($currentUser->phone ?? ''));

            $userOrderQuery->whereHas('customer', function ($query) use ($email, $phone): void {
                $query->where('email', $email);

                if ($phone !== '') {
                    $query->orWhere('phone', $phone);
                }
            });
        } else {
            $userOrderQuery->whereRaw('1 = 0');
        }

        $userOrderCount = (clone $userOrderQuery)->count();
        $userSpent = (float) (clone $userOrderQuery)->sum('total');

        return view('dashboard.index', [
            'mode' => 'user',
            'hero_banners' => $heroBanners,
            'dashboard_products' => $dashboardProducts,
            'brand_highlights' => $brandHighlights,
            'user_order_count' => $userOrderCount,
            'user_spent' => $userSpent,
        ]);
    }

    private function resolveStatusLabel(Product $product): string
    {
        $stock = (int) $product->stock;
        $status = strtolower(trim((string) $product->status));

        if ($stock <= 0) {
            return 'Hết hàng';
        }

        if (in_array($status, ['', 'published', 'active'], true)) {
            return $stock < 5 ? 'Sắp hết' : 'Đang bán';
        }

        if ($status === 'draft') {
            return 'Bản nháp';
        }

        return match ($status) {
            'pending' => 'Chờ xử lý',
            'processing' => 'Đang xử lý',
            'completed' => 'Hoàn thành',
            'cancelled' => 'Đã hủy',
            'paid' => 'Đã thanh toán',
            'unpaid' => 'Chưa thanh toán',
            default => ucfirst(str_replace('_', ' ', (string) $product->status)),
        };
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