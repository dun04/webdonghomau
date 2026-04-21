<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e(config('app.name', 'Watch Store')); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/render.css')); ?>">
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
    </style>
</head>
<body>
<?php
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
?>

<div class="page">
    <div class="shell">
        <header class="navbar">
            <a class="brand" href="<?php echo e(route('dashboard')); ?>" aria-label="Về trang chủ">
                <div class="brand-mark">JUNT</div>
                <div class="brand-copy">
                    <h1>Watch Store</h1>
                    <p>Hệ thống quản lý cửa hàng đồng hồ</p>
                </div>
            </a>

            <div class="nav-center">
                <form class="search-form" method="get" action="<?php echo e(route('products.index')); ?>">
                    <input type="search" name="q" value="<?php echo e(request('q', request('search'))); ?>" placeholder="Tìm kiếm ở đây?">
                    <button type="submit" aria-label="Tìm kiếm">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="7"></circle>
                            <path d="M20 20l-3.5-3.5"></path>
                        </svg>
                    </button>
                </form>
            </div>

            <div class="nav-right">
                <?php if($isLoggedIn): ?>
                    <nav class="nav-links">
                        <?php $__currentLoopData = $navItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <a href="<?php echo e($item['href']); ?>" class="<?php echo e($item['active'] ? 'is-active' : ''); ?>"><?php echo e($item['label']); ?></a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </nav>

                    <div class="nav-actions">
                        <?php if (! ($isAdmin)): ?>
                            <a class="nav-icon-link" href="<?php echo e(route('cart.index')); ?>" aria-label="Giỏ hàng">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="9" cy="20" r="1.5"></circle>
                                    <circle cx="18" cy="20" r="1.5"></circle>
                                    <path d="M3 4h2l2.2 10.2a2 2 0 0 0 2 1.6h7.7a2 2 0 0 0 2-1.5L21 8H6.2"></path>
                                </svg>
                            </a>
                        <?php endif; ?>

                        <div class="account-menu" data-account-menu>
                            <button class="avatar-link" type="button" data-account-toggle aria-label="Tài khoản" aria-expanded="false">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="8" r="4"></circle>
                                    <path d="M4 21c1.8-4 5.2-6 8-6s6.2 2 8 6"></path>
                                </svg>
                            </button>

                            <div class="account-dropdown" data-account-dropdown>
                                <a href="<?php echo e($isAdmin ? $adminUsersHref : $accountProfileHref); ?>"><?php echo e($isAdmin ? 'Quản lý người dùng' : 'Trang cá nhân'); ?></a>
                                <?php if($isAdmin): ?>
                                    <a href="<?php echo e($adminReviewsHref); ?>">Quản lý đánh giá</a>
                                    <a href="<?php echo e($adminReportsHref); ?>">Thống kê và báo cáo</a>
                                    <a href="<?php echo e($accountProfileHref); ?>">Thông tin cá nhân</a>
                                <?php endif; ?>
                                <?php if (! ($isAdmin)): ?>
                                    <a href="<?php echo e(route('orders.index')); ?>">Đơn hàng của tôi</a>
                                <?php endif; ?>
                                <form method="POST" action="<?php echo e(route('logout')); ?>">
                                    <?php echo csrf_field(); ?>
                                    <button class="danger-btn" type="submit">Đăng xuất</button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <nav class="guest-auth-links">
                        <a href="<?php echo e(route('login')); ?>" class="<?php echo e(request()->routeIs('login') ? 'is-active' : ''); ?>">Đăng nhập</a>
                        <a href="<?php echo e(route('register')); ?>" class="<?php echo e(request()->routeIs('register') ? 'is-active' : ''); ?>">Đăng ký</a>
                    </nav>
                <?php endif; ?>
            </div>
        </header>
    </div>

    <?php if(session('success')): ?>
        <section class="section">
            <div class="flash-banner is-success"><?php echo e(session('success')); ?></div>
        </section>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <section class="section">
            <div class="flash-banner is-error"><?php echo e(session('error')); ?></div>
        </section>
    <?php endif; ?>

    <section class="section">
        <div class="section-head">
            <div>
                <h3><?php echo $__env->yieldContent('title', 'Dashboard'); ?></h3>
                <p><?php echo $__env->yieldContent('subtitle', 'Quản lý cửa hàng đồng hồ'); ?></p>
            </div>
            <div class="summary-actions">
                <?php echo $__env->yieldContent('header_actions'); ?>
            </div>
        </div>

        <div class="content-wrap">
            <?php echo $__env->yieldContent('content'); ?>
        </div>
    </section>
</div>
<?php echo $__env->make('partials.site-footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<script src="<?php echo e(asset('assets/js/render.js')); ?>" defer></script>
</body>
</html><?php /**PATH C:\Users\duyih\Downloads\chuyên đề 1\Webbandongho moi\resources\views/layouts/master.blade.php ENDPATH**/ ?>