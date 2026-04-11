<?php

namespace App\Http\Controllers;

use App\Http\Requests\BrandRequest;
use App\Models\Brand;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class BrandController extends Controller
{
    public function index(): View
    {
        $currentUser = Auth::user();
        $isAdmin = $currentUser instanceof User && $currentUser->isAdmin();

        $query = Brand::withCount('products')->latest();

        if ($isAdmin && request()->boolean('trashed')) {
            $query->withTrashed()->onlyTrashed();
        } elseif (! $isAdmin) {
            $query->where('status', 'published');
        }

        return view('brands.index', [
            'is_admin' => $isAdmin,
            'brands' => $query->paginate(6)->withQueryString(),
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

        Brand::create($request->validated());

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

        $brand->update($request->validated());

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
}
