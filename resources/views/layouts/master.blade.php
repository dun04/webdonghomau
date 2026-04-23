<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Watch Store') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/render.css') }}">
    <style>
        .content-wrap {
            display: grid;
            gap: 16px;
        }

        .summary-actions {
            margin-top: 0;
        }

        .btn,
        .btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 38px;
            padding: 0 14px;
            border-radius: 999px;
            border: 1px solid rgba(212, 166, 63, 0.30);
            color: #9a6700;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 0.02em;
            background: transparent;
            cursor: pointer;
            transition: background 0.18s ease, color 0.18s ease;
        }

        .btn:hover,
        .btn-primary:hover {
            background: rgba(212, 166, 63, 0.10);
        }

        .btn-primary {
            background: linear-gradient(135deg, rgba(212, 166, 63, 0.16), rgba(196, 204, 215, 0.20));
        }

        .admin-form {
            margin-top: 0;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .form-group {
            min-width: 0;
        }

        .form-group label {
            display: block;
            margin: 0 0 6px;
            font-size: 13px;
            color: #334768;
            font-weight: 700;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            border: 1px solid rgba(21, 32, 51, 0.18);
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.92);
            padding: 9px 10px;
            font: inherit;
            color: #1f2e47;
            display: block;
            line-height: 1.35;
            transition: border-color 0.18s ease, box-shadow 0.18s ease;
        }

        .form-group input:not([type="file"]),
        .form-group select {
            height: 44px;
        }

        .form-group textarea {
            min-height: 96px;
            padding-top: 10px;
            resize: vertical;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: rgba(212, 166, 63, 0.52);
            box-shadow: 0 0 0 3px rgba(212, 166, 63, 0.12);
        }

        .alert {
            margin-top: 10px;
            padding: 10px 12px;
            border-radius: 10px;
            font-size: 13px;
            border: 1px solid var(--line);
        }

        .alert-danger {
            color: #991b1b;
            background: rgba(239, 68, 68, 0.14);
            border-color: rgba(220, 38, 38, 0.26);
        }

        .alert-success {
            color: #166534;
            background: rgba(34, 197, 94, 0.14);
            border-color: rgba(22, 163, 74, 0.24);
        }

        .table-card {
            overflow-x: auto;
        }

        .pagination {
            margin-top: 14px;
        }

        .pagination nav {
            display: flex;
            justify-content: center;
        }

        .pagination nav > div,
        .pagination ul {
            display: flex;
            gap: 8px;
            align-items: center;
            flex-wrap: wrap;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .pagination li {
            display: inline-flex;
        }

        .pagination a,
        .pagination span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 34px;
            height: 34px;
            border-radius: 999px;
            padding: 0 10px;
            border: 1px solid rgba(212, 166, 63, 0.25);
            color: #9a6700;
            font-size: 12px;
            font-weight: 700;
            background: rgba(255, 255, 255, 0.8);
            text-decoration: none;
        }

        .pagination .relative.inline-flex.items-center {
            border: 1px solid rgba(212, 166, 63, 0.25);
        }

        .pagination a:hover {
            background: rgba(212, 166, 63, 0.10);
        }

        .pagination [aria-current="page"] > span,
        .pagination [aria-current="page"] .relative.inline-flex.items-center {
            background: linear-gradient(135deg, #d4a63f 0%, #c4ccd7 100%);
            color: #1f2937;
            border-color: rgba(212, 166, 63, 0.92);
            box-shadow: 0 8px 18px rgba(212, 166, 63, 0.24);
            font-weight: 800;
        }

        .account-dropdown form {
            margin: 0;
        }

        .account-dropdown .danger-btn {
            width: 100%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        @media (max-width: 980px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
        }

        /* Lightbox Style */
        .admin-lightbox {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.85);
            z-index: 2000;
            display: none;
            align-items: center;
            justify-content: center;
            cursor: zoom-out;
            backdrop-filter: blur(4px);
        }

        .admin-lightbox.is-active {
            display: flex;
        }

        .admin-lightbox-content {
            position: relative;
            max-width: 90%;
            max-height: 90%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .admin-lightbox img {
            max-width: 100%;
            max-height: 90vh;
            border-radius: 8px;
            box-shadow: 0 0 40px rgba(0,0,0,0.5);
            cursor: default;
            object-fit: contain;
        }

        .admin-lightbox-close {
            position: absolute;
            top: -40px;
            right: -40px;
            width: 40px;
            height: 40px;
            background: #fff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: #000;
            font-size: 24px;
            font-weight: bold;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
            transition: transform 0.2s;
        }

        .admin-lightbox-close:hover {
            transform: scale(1.1);
        }

        @media (max-width: 768px) {
            .admin-lightbox-close {
                top: -50px;
                right: 10px;
            }
        }

        /* Chỉ định con trỏ zoom cho ảnh trong bảng Admin */
        .table-card img, .form-group img {
            cursor: zoom-in;
            transition: opacity 0.2s;
        }
        .table-card img:hover, .form-group img:hover {
            opacity: 0.8;
        }
    </style>
</head>
<body>
@php
    $authUser = auth()->user();
    $isLoggedIn = (bool) $authUser;
    $isAdmin = $isLoggedIn && $authUser->isAdmin();
    $adminUsersHref = \Illuminate\Support\Facades\Route::has('users.index')
        ? route('users.index')
        : url('/admin-users');
    $adminReviewsHref = \Illuminate\Support\Facades\Route::has('reviews.index')
        ? route('reviews.index')
        : url('/reviews');
    $adminReportsHref = \Illuminate\Support\Facades\Route::has('reports.index')
        ? route('reports.index')
        : url('/reports');
    $accountProfileHref = route('dashboard');

    if ($isLoggedIn && ! $isAdmin && \Illuminate\Support\Facades\Route::has('profile')) {
        $accountProfileHref = route('profile');
    }

    if ($isAdmin) {
        $accountProfileHref = route('users.edit', $authUser);
    }

    if ($isAdmin) {
        $navItems = [
            ['label' => 'Trang chủ', 'href' => route('dashboard'), 'active' => request()->routeIs('dashboard')],
            ['label' => 'Sản phẩm', 'href' => route('products.index'), 'active' => request()->routeIs('products.*')],
            ['label' => 'Đơn hàng', 'href' => route('orders.index'), 'active' => request()->routeIs('orders.*')],
            ['label' => 'Thương hiệu', 'href' => route('brands.index'), 'active' => request()->routeIs('brands.*')],
            ['label' => 'Danh mục', 'href' => route('categories.index'), 'active' => request()->routeIs('categories.*')],
        ];
    } else {
        $navItems = [
            ['label' => 'Trang chủ', 'href' => route('dashboard'), 'active' => request()->routeIs('dashboard')],
            ['label' => 'Sản phẩm', 'href' => route('products.index'), 'active' => request()->routeIs('products.*')],
            ['label' => 'Thương hiệu', 'href' => route('brands.index'), 'active' => request()->routeIs('brands.*')],
            ['label' => 'Danh mục', 'href' => route('categories.index'), 'active' => request()->routeIs('categories.*')],
        ];
    }
@endphp

<div class="page">
    <div class="shell">
        <header class="navbar">
            <a class="brand" href="{{ route('dashboard') }}" aria-label="Về trang chủ">
                <div class="brand-mark" style="background: transparent; display: flex; align-items: center; justify-content: center; padding: 0;">
                    <svg viewBox="0 0 24 24" fill="currentColor" style="width: 32px; height: 32px; color: #000000;">
                        <path d="M17.05 20.28c-.96.95-2.22 1.5-3.55 1.5-2.6 0-4.71-2.1-4.71-4.7s2.11-4.71 4.71-4.71c1.33 0 2.59.55 3.55 1.5l1.06-1.06c-1.24-1.24-2.95-1.94-4.61-1.94-3.48 0-6.21 2.73-6.21 6.21S10 23.29 13.48 23.29c1.66 0 3.37-.7 4.61-1.94l-1.04-1.07zM18.72 13.47c1.32 0 2.4-1.08 2.4-2.4 0-1.32-1.08-2.4-2.4-2.4-1.32 0-2.4 1.08-2.4 2.4 0 1.32 1.08 2.4 2.4 2.4zM12.35 1.5c-1.32 0-2.4 1.08-2.4 2.4 0 1.32 1.08 2.4 2.4 2.4 1.32 0 2.4-1.08 2.4-2.4 0-1.32-1.08-2.4-2.4-2.4z"/>
                        <path d="M12.11 7.12C8.36 7.12 5.03 9.4 3.52 12.83c-1.51 3.43-1.08 7.42 1.1 10.43l1.26-1.02c-1.81-2.49-2.17-5.81-.91-8.66 1.25-2.85 4.02-4.74 7.14-4.74 1.14 0 2.22.26 3.19.72l.84-1.46c-1.24-.63-2.61-.98-4.03-.98z"/>
                        <path d="M18.16 5.57c1.47 0 2.66-1.19 2.66-2.66 0-1.47-1.19-2.66-2.66-2.66-1.47 0-2.66 1.19-2.66 2.66 0 1.47 1.19 2.66 2.66 2.66z"/>
                    </svg>
                </div>
                <div class="brand-copy">
                    <h1>Watch Store</h1>
                    <p>Hệ thống quản lý cửa hàng đồng hồ</p>
                </div>
            </a>

            <div class="nav-center">
                <form class="search-form" method="get" action="{{ route('products.index') }}">
                    <input type="search" name="q" value="{{ request('q', request('search')) }}" placeholder="Tìm kiếm ở đây?">
                    <button type="submit" aria-label="Tìm kiếm">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="7"></circle>
                            <path d="M20 20l-3.5-3.5"></path>
                        </svg>
                    </button>
                </form>
            </div>

            <div class="nav-right">
                @if ($isLoggedIn)
                    <nav class="nav-links">
                        @foreach ($navItems as $item)
                            <a href="{{ $item['href'] }}" class="{{ $item['active'] ? 'is-active' : '' }}">{{ $item['label'] }}</a>
                        @endforeach
                    </nav>

                    <div class="nav-actions">
                        @unless($isAdmin)
                            @php
                                $cartCount = 0;
                                if (auth()->check()) {
                                    // Lấy từ Database cho User đã đăng nhập
                                    $cart = \App\Models\Cart::where('user_id', auth()->id())->where('status', 'active')->first();
                                    if ($cart) {
                                        $cartCount = $cart->items()->sum('quantity');
                                    }
                                } else {
                                    // Lấy từ Session cho khách vãng lai
                                    $cartByUser = session('cart_by_user', []);
                                    $ownerKey = 'session_' . session()->getId();
                                    if (isset($cartByUser[$ownerKey]) && is_array($cartByUser[$ownerKey])) {
                                        $cartCount = array_sum($cartByUser[$ownerKey]);
                                    }
                                }
                            @endphp
                            <a class="nav-icon-link" href="{{ route('cart.index') }}" aria-label="Giỏ hàng" style="position: relative;">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="9" cy="20" r="1.5"></circle>
                                    <circle cx="18" cy="20" r="1.5"></circle>
                                    <path d="M3 4h2l2.2 10.2a2 2 0 0 0 2 1.6h7.7a2 2 0 0 0 2-1.5L21 8H6.2"></path>
                                </svg>
                                @if($cartCount > 0)
                                    <span style="position: absolute; top: -2px; right: -2px; background: #ff4d4f; color: white; border-radius: 50%; width: 18px; height: 18px; font-size: 11px; display: flex; align-items: center; justify-content: center; font-weight: 800; border: 2px solid white; box-shadow: 0 2px 4px rgba(0,0,0,0.2);">
                                        {{ $cartCount }}
                                    </span>
                                @endif
                            </a>
                        @endunless

                        <div class="account-menu" data-account-menu>
                            <button class="avatar-link" type="button" data-account-toggle aria-label="Tài khoản" aria-expanded="false">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="8" r="4"></circle>
                                    <path d="M4 21c1.8-4 5.2-6 8-6s6.2 2 8 6"></path>
                                </svg>
                            </button>

                            <div class="account-dropdown" data-account-dropdown>
                                <a href="{{ $isAdmin ? $adminUsersHref : $accountProfileHref }}">{{ $isAdmin ? 'Quản lý người dùng' : 'Trang cá nhân' }}</a>
                                @if ($isAdmin)
                                    <a href="{{ $adminReviewsHref }}">Quản lý đánh giá</a>
                                    <a href="{{ $adminReportsHref }}">Thống kê và báo cáo</a>
                                    <a href="{{ $accountProfileHref }}">Thông tin cá nhân</a>
                                @endif
                                @unless($isAdmin)
                                    <a href="{{ route('orders.index') }}">Đơn hàng của tôi</a>
                                @endunless
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button class="danger-btn" type="submit">Đăng xuất</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @else
                    <nav class="guest-auth-links">
                        <a href="{{ route('login') }}" class="{{ request()->routeIs('login') ? 'is-active' : '' }}">Đăng nhập</a>
                        <a href="{{ route('register') }}" class="{{ request()->routeIs('register') ? 'is-active' : '' }}">Đăng ký</a>
                    </nav>
                @endif
            </div>
        </header>
    </div>

    @if (session('success'))
        <section class="section">
            <div class="flash-banner is-success">{{ session('success') }}</div>
        </section>
    @endif

    @if (session('error'))
        <section class="section">
            <div class="flash-banner is-error">{{ session('error') }}</div>
        </section>
    @endif

    <section class="section">
        <div class="section-head">
            <div>
                <h3>@yield('title', 'Dashboard')</h3>
                <p>@yield('subtitle', 'Quản lý cửa hàng đồng hồ')</p>
            </div>
            <div class="summary-actions">
                @yield('header_actions')
            </div>
        </div>

        <div class="content-wrap">
            @yield('content')
        </div>
    </section>
</div>

<!-- Lightbox Markup -->
<div class="admin-lightbox" id="adminLightbox">
    <div class="admin-lightbox-content">
        <div class="admin-lightbox-close" id="closeLightbox">&times;</div>
        <img src="" alt="Enlarged Image" id="lightboxImg">
    </div>
</div>

@include('partials.ai-chatbot')
@include('partials.site-footer')

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const lightbox = document.getElementById('adminLightbox');
        const lightboxImg = document.getElementById('lightboxImg');
        const closeBtn = document.getElementById('closeLightbox');

        // Tìm tất cả ảnh trong bảng hoặc form admin
        document.querySelectorAll('.table-card img, .form-group img, .page-panel img').forEach(img => {
            img.addEventListener('click', function() {
                lightboxImg.src = this.src;
                lightbox.classList.add('is-active');
                document.body.style.overflow = 'hidden'; // Chống cuộn trang khi đang xem ảnh
            });
        });

        function hideLightbox() {
            lightbox.classList.remove('is-active');
            document.body.style.overflow = '';
        }

        closeBtn.addEventListener('click', hideLightbox);
        lightbox.addEventListener('click', function(e) {
            if (e.target === lightbox) hideLightbox();
        });

        // Đóng bằng phím ESC
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') hideLightbox();
        });
    });
</script>

<script src="{{ asset('assets/js/render.js') }}" defer></script>
</body>
</html>