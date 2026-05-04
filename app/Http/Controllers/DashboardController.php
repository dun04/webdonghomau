<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Brand;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class DashboardController extends Controller
{
    private const PRODUCT_ACCENTS = ['accent-gold', 'accent-blue', 'accent-emerald', 'accent-coral'];
    private const HOME_HIGHLIGHT_LIMIT = 8;
    private const BRAND_HIGHLIGHT_LIMIT = 5;

    public function index(): View
    {
        $this->ensureHeroMediaSchema();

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

            $introVideos = Banner::query()
                ->whereNotNull('video_path')
                ->orderByDesc('is_active')
                ->orderBy('order')
                ->orderBy('id')
                ->get();

            $currentIntroVideo = $introVideos->firstWhere('is_active', true) ?? $introVideos->first();

            return view('dashboard.index', [
                'mode' => 'admin',
                'total_products' => $totalProducts,
                'total_orders' => $totalOrders,
                'total_revenue' => $totalRevenue,
                'top_product' => $topProduct,
                'new_products' => $newProducts,
                'intro_videos' => $introVideos,
                'current_intro_video' => $currentIntroVideo,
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
            ->get();

        $heroIntroVideos = Banner::query()
            ->whereNotNull('video_path')
            ->where('is_active', true)
            ->orderBy('order')
            ->orderBy('id')
            ->get()
            ->map(fn (Banner $banner): array => [
                'src' => asset('storage/' . ltrim((string) $banner->video_path, '/')),
                'type' => $this->resolveVideoMimeType((string) $banner->video_path),
                'tagline' => trim((string) ($banner->subtitle ?: 'Bộ sưu tập cao cấp 2026')),
                'title' => trim((string) ($banner->title ?: 'KIỆT TÁC THỜI GIAN')),
                'description' => trim((string) ($banner->description ?: 'Khám phá thế giới đồng hồ thượng lưu, nơi mỗi chi tiết là một kiệt tác nghệ thuật, định nghĩa lại khái niệm về thời gian và đẳng cấp.')),
            ])
            ->values()
            ->all();

        if ($heroIntroVideos === []) {
            $heroIntroVideos = [
                [
                    'src' => asset('videos/home-hero.mp4'),
                    'type' => 'video/mp4',
                    'tagline' => 'Bộ sưu tập cao cấp 2026',
                    'title' => 'KIỆT TÁC THỜI GIAN',
                    'description' => 'Khám phá thế giới đồng hồ thượng lưu, nơi mỗi chi tiết là một kiệt tác nghệ thuật, định nghĩa lại khái niệm về thời gian và đẳng cấp.',
                ],
                [
                    'src' => asset('videos/home-hero-rolex.mp4'),
                    'type' => 'video/mp4',
                    'tagline' => 'Đẳng cấp cho mọi khoảnh khắc',
                    'title' => 'TỪNG NHỊP TỪNG CHẤT',
                    'description' => 'Những mẫu đồng hồ biểu tượng dành cho người theo đuổi độ chính xác, phong cách và dấu ấn riêng trong từng khoảnh khắc.',
                ],
            ];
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

        return view('landing.index', [
            'mode' => 'user',
            'hero_intro_videos' => $heroIntroVideos,
            'dashboard_products' => $dashboardProducts,
            'brand_highlights' => $brandHighlights,
            'user_order_count' => $userOrderCount,
            'user_spent' => $userSpent,
        ]);
    }

    private function ensureHeroMediaSchema(): void
    {
        if (! Schema::hasTable('banners')) {
            Schema::create('banners', function (Blueprint $table): void {
                $table->id();
                $table->string('image_path');
                $table->string('video_path')->nullable();
                $table->string('alt_text')->nullable();
                $table->string('title')->nullable();
                $table->string('subtitle')->nullable();
                $table->text('description')->nullable();
                $table->string('link_url')->nullable();
                $table->integer('order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });

            return;
        }

        $missingVideoPath = ! Schema::hasColumn('banners', 'video_path');
        $missingDescription = ! Schema::hasColumn('banners', 'description');

        if (! $missingVideoPath && ! $missingDescription) {
            return;
        }

        Schema::table('banners', function (Blueprint $table) use ($missingVideoPath, $missingDescription): void {
            if ($missingVideoPath) {
                $table->string('video_path')->nullable()->after('image_path');
            }

            if ($missingDescription) {
                $table->text('description')->nullable()->after('subtitle');
            }
        });
    }

    private function resolveVideoMimeType(string $videoPath): string
    {
        return match (strtolower(pathinfo($videoPath, PATHINFO_EXTENSION))) {
            'webm' => 'video/webm',
            'mov', 'qt' => 'video/quicktime',
            'ogg', 'ogv' => 'video/ogg',
            default => 'video/mp4',
        };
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
