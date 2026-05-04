<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProductController extends Controller
{
    private const PRODUCT_ACCENTS = ['accent-gold', 'accent-blue', 'accent-emerald', 'accent-coral'];

    public function index(Request $request): View
    {
        $currentUser = Auth::user();
        $isAdmin = $currentUser instanceof User && $currentUser->isAdmin();
        $selectedBrand = null;
        $selectedCategory = null;
        $applyFilter = $request->boolean('apply_filter');

        $query = Product::with(['category', 'brand', 'orderItems'])
            ->withCount('orderItems')
            ->withCount('reviews')
            ->withAvg('reviews as avg_rating', 'rating');

        if ($isAdmin && $request->boolean('trashed')) {
            $query->withTrashed()->onlyTrashed();
        } elseif (! $isAdmin) {
            $query->where('status', 'published');
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();

            $query->where(function ($builder) use ($search) {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        if (! $request->filled('search') && $request->filled('q')) {
            $search = $request->string('q')->toString();

            $query->where(function ($builder) use ($search) {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        if ($applyFilter && $request->filled('brand')) {
            $brandSlug = trim((string) $request->input('brand'));
            $brandQuery = Brand::query();

            if (! $isAdmin) {
                $brandQuery->published();
            }

            $selectedBrand = $brandQuery->where('slug', $brandSlug)->first();

            if ($selectedBrand) {
                $query->where('brand_id', $selectedBrand->id);
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        if ($applyFilter && $request->filled('category')) {
            $categorySlug = trim((string) $request->input('category'));
            $categoryQuery = Category::query();

            if (! $isAdmin) {
                $categoryQuery->published();
            }

            $selectedCategory = $categoryQuery->where('slug', $categorySlug)->first();

            if ($selectedCategory) {
                $query->where('category_id', $selectedCategory->id);
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        if ($request->filled('price_min') || $request->filled('price_max')) {
            $query->priceBetween(
                $request->input('price_min'),
                $request->input('price_max')
            );
        }

        $sort = $request->input('sort', 'latest');

        if ($sort === 'price_asc') {
            $query->orderBy('price');
        } elseif ($sort === 'price_desc') {
            $query->orderByDesc('price');
        } elseif ($sort === 'sold_desc') {
            $query->orderByDesc('order_items_count');
        } else {
            $query->latest();
        }

        $products = $query->paginate($isAdmin ? 6 : 8)->withQueryString();

        return view('products.index', [
            'is_admin' => $isAdmin,
            'products' => $products,
            'categories' => Category::orderBy('name')->get(),
            'brands' => Brand::orderBy('name')->get(),
            'selected_brand' => $selectedBrand,
            'selected_category' => $selectedCategory,
        ]);
    }

    public function create(): View
    {
        $this->ensureAdmin();

        return view('products.create', [
            'product' => new Product(),
            'categories' => Category::orderBy('name')->get(),
            'brands' => Brand::orderBy('name')->get(),
        ]);
    }

    public function show(string $slug): View
    {
        $currentUser = Auth::user();
        $isAdmin = $currentUser instanceof User && $currentUser->isAdmin();

        $query = Product::query()
            ->with(['category', 'brand'])
            ->withCount('reviews')
            ->withAvg('reviews as avg_rating', 'rating')
            ->where('slug', $slug);

        if (! $isAdmin) {
            $query->published();
        }

        $product = $query->firstOrFail();
        $accentIndex = abs(crc32((string) $product->slug)) % count(self::PRODUCT_ACCENTS);

        return view('products.show', [
            'product' => $product,
            'product_accent' => self::PRODUCT_ACCENTS[$accentIndex],
            'product_status_label' => $this->resolveStatusLabel($product),
            'product_image_url' => $this->resolveImagePath($product->image),
        ]);
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        $this->ensureAdmin();

        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $data['slug'] = $data['slug'] ?: Product::generateSlug($data['name']);

        Product::create($data);

        return redirect()->route('products.index')->with('success', 'Đã thêm sản phẩm mới.');
    }

    public function edit(Product $product): View
    {
        $this->ensureAdmin();

        return view('products.edit', [
            'product' => $product,
            'categories' => Category::orderBy('name')->get(),
            'brands' => Brand::orderBy('name')->get(),
        ]);
    }

    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        $this->ensureAdmin();

        $data = $request->validated();

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }

            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $data['slug'] = $data['slug'] ?: Product::generateSlug($data['name']);

        $product->update($data);

        $page = $request->input('page');

        return redirect()->route('products.index', ['page' => $page])->with('success', 'Đã cập nhật sản phẩm.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $this->ensureAdmin();

        $product->delete();

        return redirect()->route('products.index')->with('success', 'Đã xóa mềm sản phẩm.');
    }

    public function restore(int $productId): RedirectResponse
    {
        $this->ensureAdmin();

        Product::withTrashed()->whereKey($productId)->restore();

        return redirect()->route('products.index')->with('success', 'Đã khôi phục sản phẩm.');
    }

    private function ensureAdmin(): void
    {
        $currentUser = Auth::user();
        abort_unless($currentUser instanceof User && $currentUser->isAdmin(), 403);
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