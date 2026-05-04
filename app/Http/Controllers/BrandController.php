<?php

namespace App\Http\Controllers;

use App\Http\Requests\BrandRequest;
use App\Models\Brand;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BrandController extends Controller
{
    public function index(Request $request): View
    {
        $currentUser = Auth::user();
        $isAdmin = $currentUser instanceof User && $currentUser->isAdmin();

        $query = Brand::withCount('products')->latest();
        $selectedBrand = null;
        $products = null;

        if ($isAdmin && $request->boolean('trashed')) {
            $query->withTrashed()->onlyTrashed();
        } elseif (! $isAdmin) {
            $query->where('status', 'published');

            $applyFilter = $request->boolean('apply_filter');

            if ($applyFilter && $request->filled('brand')) {
                $selectedBrand = Brand::query()
                    ->published()
                    ->withCount('products')
                    ->where('slug', trim((string) $request->input('brand')))
                    ->first();
            }

            $productQuery = Product::query()
                ->with(['category', 'brand'])
                ->withCount('reviews')
                ->withAvg('reviews as avg_rating', 'rating')
                ->where('status', 'published')
                ->latest();

            if ($selectedBrand) {
                $productQuery->where('brand_id', $selectedBrand->id);
            } elseif ($applyFilter && $request->filled('brand')) {
                $productQuery->whereRaw('1 = 0');
            }

            $products = $productQuery
                ->paginate(8, ['*'], 'product_page')
                ->withQueryString();
        }

        return view('brands.index', [
            'is_admin' => $isAdmin,
            'brands' => $query->paginate(12)->withQueryString(),
            'products' => $products,
            'selected_brand' => $selectedBrand,
        ]);
    }

    public function create(): View
    {
        $this->ensureAdmin();

        return view('brands.create', ['brand' => new Brand()]);
    }

    public function store(BrandRequest $request): RedirectResponse
    {
        $this->ensureAdmin();

        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('brands', 'public');
        }

        Brand::create($data);

        return redirect()->route('brands.index')->with('success', 'Đã thêm thương hiệu.');
    }

    public function edit(Brand $brand): View
    {
        $this->ensureAdmin();

        return view('brands.edit', compact('brand'));
    }

    public function update(BrandRequest $request, Brand $brand): RedirectResponse
    {
        $this->ensureAdmin();

        $data = $request->validated();

        if ($request->hasFile('image')) {
            $this->deleteStoredBrandImage($brand->image);
            $data['image'] = $request->file('image')->store('brands', 'public');
        }

        $brand->update($data);

        return redirect()->route('brands.index')->with('success', 'Đã cập nhật thương hiệu.');
    }

    public function destroy(Brand $brand): RedirectResponse
    {
        $this->ensureAdmin();

        $brand->delete();

        return redirect()->route('brands.index')->with('success', 'Đã xóa mềm thương hiệu.');
    }

    public function restore(int $brandId): RedirectResponse
    {
        $this->ensureAdmin();

        Brand::withTrashed()->whereKey($brandId)->restore();

        return redirect()->route('brands.index')->with('success', 'Đã khôi phục thương hiệu.');
    }

    private function ensureAdmin(): void
    {
        $currentUser = Auth::user();
        abort_unless($currentUser instanceof User && $currentUser->isAdmin(), 403);
    }

    private function deleteStoredBrandImage(?string $imagePath): void
    {
        $normalizedPath = trim((string) $imagePath);

        if ($normalizedPath === '') {
            return;
        }

        $normalizedPath = str_replace('\\', '/', $normalizedPath);

        if (preg_match('/^https?:\/\//i', $normalizedPath) === 1 || str_starts_with($normalizedPath, '/')) {
            return;
        }

        if (str_starts_with($normalizedPath, 'public/')) {
            $normalizedPath = substr($normalizedPath, 7);
        }

        if (str_starts_with($normalizedPath, 'storage/')) {
            $normalizedPath = substr($normalizedPath, 8);
        }

        Storage::disk('public')->delete(ltrim($normalizedPath, '/'));
    }
}
