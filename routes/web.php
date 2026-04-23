<?php

use App\Http\Controllers\AiChatController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::get('storage/{path}', function (string $path) {
	$normalizedPath = ltrim(str_replace('\\', '/', $path), '/');

	if ($normalizedPath === '' || str_contains($normalizedPath, '..')) {
		abort(404);
	}

	$disk = Storage::disk('public');

	if (! $disk->exists($normalizedPath)) {
		abort(404);
	}

	return response()->file($disk->path($normalizedPath));
})->where('path', '.*')->name('storage.fallback');

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::post('ai/chat', [AiChatController::class, 'chat'])->name('ai.chat');

Route::middleware('auth')->group(function (): void {
    Route::post('banners', [App\Http\Controllers\BannerController::class, 'store'])->name('banners.store');
    Route::delete('banners/{banner}', [App\Http\Controllers\BannerController::class, 'destroy'])->name('banners.destroy');
    Route::post('banners/{banner}/toggle', [App\Http\Controllers\BannerController::class, 'toggle'])->name('banners.toggle');
});

Route::middleware('auth')->group(function (): void {
    Route::get('cart', [CartController::class, 'index'])->name('cart.index');
    Route::delete('banners/{banner}', [App\Http\Controllers\BannerController::class, 'destroy'])->name('banners.destroy');
    Route::post('banners/{banner}/toggle', [App\Http\Controllers\BannerController::class, 'toggle'])->name('banners.toggle');
});

Route::middleware('auth')->group(function (): void {
    Route::post('banners', [App\Http\Controllers\BannerController::class, 'store'])->name('banners.store');
    Route::delete('banners/{banner}', [App\Http\Controllers\BannerController::class, 'destroy'])->name('banners.destroy');
    Route::post('banners/{banner}/toggle', [App\Http\Controllers\BannerController::class, 'toggle'])->name('banners.toggle');
});

Route::resource('brands', BrandController::class)->except(['show']);
Route::post('brands/{brand}/restore', [BrandController::class, 'restore'])->name('brands.restore');
Route::get('product/{slug}', [ProductController::class, 'show'])->name('products.show');

Route::resource('products', ProductController::class)->except(['show']);
Route::post('products/{product}/restore', [ProductController::class, 'restore'])->name('products.restore');

Route::resource('categories', CategoryController::class)->except(['show']);
Route::post('categories/{category}/restore', [CategoryController::class, 'restore'])->name('categories.restore');

Route::middleware('auth')->group(function (): void {
	Route::get('cart', [CartController::class, 'index'])->name('cart.index');
	Route::get('checkout', [CartController::class, 'checkout'])->name('cart.checkout');
	Route::post('checkout', [CartController::class, 'placeOrder'])->name('cart.place-order');
	Route::post('cart', [CartController::class, 'update'])->name('cart.update');
	Route::post('product/{slug}', [CartController::class, 'add'])->name('cart.add');
	Route::get('profile', [UserController::class, 'profile'])->name('profile');
	Route::put('profile', [UserController::class, 'updateProfile'])->name('profile.update');

	Route::resource('orders', OrderController::class)->except(['destroy']);
	Route::post('orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
	Route::get('orders/{order}/payment-qr', [CartController::class, 'paymentQr'])->name('orders.payment-qr');
	Route::get('orders/{order}/check-status', [CartController::class, 'checkStatus'])->name('orders.check-status');
	Route::post('orders/{order}/auto-confirm', [CartController::class, 'autoConfirm'])->name('orders.auto-confirm');
	Route::post('orders/{order}/items/{item}/review', [OrderController::class, 'submitReview'])->name('orders.items.review');
	Route::get('reviews', [ReviewController::class, 'index'])->name('reviews.index');
	Route::delete('reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
	Route::resource('users', UserController::class)->only(['index', 'edit', 'update', 'destroy']);
	Route::post('users/{user}/restore', [UserController::class, 'restore'])->name('users.restore');
	Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
	Route::get('reports/export', [ReportController::class, 'export'])->name('reports.export');
	Route::post('logout', [AuthController::class, 'logout'])->name('logout');
});

Route::middleware('guest')->group(function (): void {
	Route::get('login', [AuthController::class, 'showLogin'])->name('login');
	Route::post('login', [AuthController::class, 'login'])->name('login.perform');
	Route::get('register', [AuthController::class, 'showRegister'])->name('register');
	Route::post('register', [AuthController::class, 'register'])->name('register.perform');
});