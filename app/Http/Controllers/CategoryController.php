<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        $currentUser = Auth::user();
        $isAdmin = $currentUser instanceof User && $currentUser->isAdmin();

        $query = Category::withCount('products')->latest();
        $selectedCategory = null;
        $products = null;

        if ($isAdmin && $request->boolean('trashed')) {
            $query->withTrashed()->onlyTrashed();
        } elseif (! $isAdmin) {
            $query->where('status', 'published');

            $applyFilter = $request->boolean('apply_filter');

            if ($applyFilter && $request->filled('category')) {
                $selectedCategory = Category::query()
                    ->published()
                    ->where('slug', trim((string) $request->input('category')))
                    ->first();
            }

            $productQuery = Product::query()
                ->with(['category', 'brand'])
                ->withCount('reviews')
                ->withAvg('reviews as avg_rating', 'rating')
                ->where('status', 'published')
                ->latest();

            if ($selectedCategory) {
                $productQuery->where('category_id', $selectedCategory->id);
            } elseif ($applyFilter && $request->filled('category')) {
                $productQuery->whereRaw('1 = 0');
            }

            $products = $productQuery
                ->paginate(8, ['*'], 'product_page')
                ->withQueryString();
        }

        return view('categories.index', [
            'is_admin' => $isAdmin,
            'categories' => $query->paginate(9)->withQueryString(),
            'products' => $products,
            'selected_category' => $selectedCategory,
        ]);
    }

    public function create(): View
    {
        $this->ensureAdmin();

        return view('categories.create', ['category' => new Category()]);
    }

    public function store(CategoryRequest $request): RedirectResponse
    {
        $this->ensureAdmin();

        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('categories', 'public');
        }

        if ($request->hasFile('banner')) {
            $data['banner'] = $request->file('banner')->store('categories', 'public');
        }

        Category::create($data);

        return redirect()->route('categories.index')->with('success', 'Đã thêm danh mục.');
    }

    public function edit(Category $category): View
    {
        $this->ensureAdmin();

        return view('categories.edit', compact('category'));
    }

    public function update(CategoryRequest $request, Category $category): RedirectResponse
    {
        $this->ensureAdmin();

        $data = $request->validated();

        if ($request->hasFile('image')) {
            if ($category->image) {
                Storage::disk('public')->delete($category->image);
            }
            $data['image'] = $request->file('image')->store('categories', 'public');
        }

        if ($request->hasFile('banner')) {
            if ($category->banner) {
                Storage::disk('public')->delete($category->banner);
            }
            $data['banner'] = $request->file('banner')->store('categories', 'public');
        }

        $category->update($data);

        return redirect()->route('categories.index')->with('success', 'Đã cập nhật danh mục.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        $this->ensureAdmin();

        $category->delete();

        return redirect()->route('categories.index')->with('success', 'Đã xóa mềm danh mục.');
    }

    public function restore(int $categoryId): RedirectResponse
    {
        $this->ensureAdmin();

        Category::withTrashed()->whereKey($categoryId)->restore();

        return redirect()->route('categories.index')->with('success', 'Đã khôi phục danh mục.');
    }

    private function ensureAdmin(): void
    {
        $currentUser = Auth::user();
        abort_unless($currentUser instanceof User && $currentUser->isAdmin(), 403);
    }
}