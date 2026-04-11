<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $currentUser = Auth::user();
        $isAdmin = $currentUser instanceof User && $currentUser->isAdmin();

        $query = Category::withCount('products')->latest();

        if ($isAdmin && request()->boolean('trashed')) {
            $query->withTrashed()->onlyTrashed();
        } elseif (! $isAdmin) {
            $query->where('status', 'published');
        }

        return view('categories.index', [
            'is_admin' => $isAdmin,
            'categories' => $query->paginate(6)->withQueryString(),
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

        Category::create($request->validated());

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

        $category->update($request->validated());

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