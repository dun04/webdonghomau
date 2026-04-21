<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Brave logo - shop bán đồng hồ</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #edf3fb;
            --panel: rgba(255, 255, 255, 0.82);
            --panel-solid: #ffffff;
            --ink: #172033;
            --muted: #6c7b93;
            --line: rgba(23, 32, 51, 0.10);
            --primary: #2d62f4;
            --primary-strong: #1d4ed8;
            --warning: #f59e0b;
            --success: #16a34a;
            --danger: #ef4444;
            --shadow: 0 24px 70px rgba(15, 23, 42, 0.10);
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--ink);
            background:
                radial-gradient(circle at 15% 10%, rgba(45, 98, 244, 0.16), transparent 24%),
                radial-gradient(circle at 85% 0%, rgba(245, 158, 11, 0.14), transparent 22%),
                radial-gradient(circle at 80% 85%, rgba(22, 163, 74, 0.10), transparent 18%),
                linear-gradient(180deg, #f7f9fe 0%, #eef3fb 44%, #e8eef8 100%);
        }

        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(rgba(255, 255, 255, 0.32) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.28) 1px, transparent 1px);
            background-size: 72px 72px;
            pointer-events: none;
            opacity: 0.14;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .page {
            position: relative;
            width: min(1220px, calc(100% - 32px));
            margin: 0 auto;
            padding: 18px 0 56px;
        }

        .shell {
            position: sticky;
            top: 14px;
            z-index: 40;
            margin-bottom: 18px;
        }

        .shell.is-scrolled .navbar {
            box-shadow: 0 28px 80px rgba(45, 98, 244, 0.12);
            border-color: rgba(45, 98, 244, 0.18);
        }

        .navbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            padding: 16px 20px;
            border-radius: 30px;
            border: 1px solid var(--line);
            background: rgba(255, 255, 255, 0.84);
            backdrop-filter: blur(18px);
            box-shadow: var(--shadow);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 14px;
            min-width: 0;
        }

        .brand-copy h1 {
            margin: 0;
            font-family: 'Space Grotesk', sans-serif;
            font-size: 22px;
            letter-spacing: 0.01em;
        }

        .brand-copy p {
            margin: 4px 0 0;
            color: var(--muted);
            font-size: 14px;
        }

        .nav-links {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            justify-content: flex-end;
        }

        .nav-links a {
            padding: 12px 18px;
            border-radius: 999px;
            border: 1px solid transparent;
            background: rgba(248, 250, 252, 0.78);
            color: #5d6a81;
            font-weight: 800;
            transition: transform 0.18s ease, background 0.18s ease, color 0.18s ease, border-color 0.18s ease;
        }

        .nav-links a:hover,
        .nav-links a.is-active {
            color: var(--primary-strong);
            background: rgba(45, 98, 244, 0.10);
            border-color: rgba(45, 98, 244, 0.18);
            transform: translateY(-1px);
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            justify-content: flex-end;
        }

        .nav-icon-link {
            width: 46px;
            height: 46px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid transparent;
            background: rgba(248, 250, 252, 0.78);
            color: var(--primary-strong);
            transition: transform 0.18s ease, background 0.18s ease, border-color 0.18s ease;
        }

        .nav-icon-link:hover {
            transform: translateY(-1px);
            background: rgba(45, 98, 244, 0.10);
            border-color: rgba(45, 98, 244, 0.18);
        }

        .nav-icon-link svg {
            width: 20px;
            height: 20px;
        }

        .auth-links {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            justify-content: flex-end;
        }

        .auth-link {
            padding: 12px 16px;
            border-radius: 999px;
            border: 1px solid transparent;
            background: rgba(248, 250, 252, 0.78);
            color: #5d6a81;
            font-weight: 800;
            transition: transform 0.18s ease, background 0.18s ease, color 0.18s ease, border-color 0.18s ease;
            white-space: nowrap;
        }

        .auth-link:hover {
            transform: translateY(-1px);
            color: var(--primary-strong);
            background: rgba(45, 98, 244, 0.10);
            border-color: rgba(45, 98, 244, 0.18);
        }

        .auth-link.is-primary {
            color: #fff;
            background: linear-gradient(135deg, #2f6ef6, #1d4ed8);
            box-shadow: 0 18px 32px rgba(45, 98, 244, 0.20);
        }

        .auth-link.is-primary:hover {
            color: #fff;
        }

        .hero {
            display: grid;
            grid-template-columns: 1.3fr 0.7fr;
            gap: 18px;
            align-items: stretch;
        }

        .panel {
            position: relative;
            border: 1px solid var(--line);
            border-radius: 30px;
            background: var(--panel);
            backdrop-filter: blur(18px);
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        .panel::after {
            content: '';
            position: absolute;
            inset: auto -60px -60px auto;
            width: 160px;
            height: 160px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(45, 98, 244, 0.08), transparent 70%);
            pointer-events: none;
        }

        .hero-copy {
            padding: 34px;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 14px;
            border-radius: 999px;
            background: rgba(45, 98, 244, 0.10);
            color: var(--primary-strong);
            font-weight: 800;
            font-size: 13px;
        }

        .hero-copy h2 {
            margin: 18px 0 14px;
            font-family: 'Space Grotesk', sans-serif;
            font-size: clamp(34px, 5vw, 58px);
            line-height: 0.98;
            letter-spacing: -0.04em;
        }

        .hero-copy p {
            margin: 0;
            max-width: 62ch;
            color: var(--muted);
            font-size: 16px;
            line-height: 1.8;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 24px;
        }

        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 13px 20px;
            border-radius: 16px;
            font-weight: 800;
            border: 1px solid transparent;
            transition: transform 0.18s ease, box-shadow 0.18s ease, background 0.18s ease;
        }

        .button:hover {
            transform: translateY(-1px);
        }

        .button-primary {
            background: linear-gradient(135deg, #2f6ef6, #1d4ed8);
            color: #fff;
            box-shadow: 0 18px 32px rgba(45, 98, 244, 0.24);
        }

        .button-secondary {
            background: rgba(255, 255, 255, 0.84);
            border-color: var(--line);
            color: var(--ink);
        }

        .hero-side {
            padding: 22px;
            display: grid;
            gap: 14px;
        }

        .mini-overview {
            padding: 18px;
            border-radius: 24px;
            background: linear-gradient(180deg, #ffffff, #f7faff);
            border: 1px solid var(--line);
        }

        .mini-overview .label {
            color: var(--muted);
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.22em;
        }

        .mini-overview .value {
            margin-top: 10px;
            font-size: 30px;
            font-weight: 800;
            letter-spacing: -0.04em;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .stat-card {
            padding: 16px;
            border-radius: 22px;
            background: rgba(255, 255, 255, 0.72);
            border: 1px solid var(--line);
        }

        .stat-card .label {
            color: var(--muted);
            font-size: 13px;
        }

        .stat-card .value {
            margin-top: 8px;
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -0.03em;
        }

        .floating-note {
            padding: 18px;
            border-radius: 22px;
            background: linear-gradient(135deg, rgba(45, 98, 244, 0.12), rgba(255, 255, 255, 0.88));
            border: 1px solid rgba(45, 98, 244, 0.14);
        }

        .floating-note strong {
            display: block;
            margin-bottom: 6px;
            font-size: 16px;
        }

        .section {
            margin-top: 24px;
        }

        .section-head {
            display: flex;
            justify-content: space-between;
            align-items: end;
            gap: 12px;
            margin-bottom: 16px;
        }

        .section-title {
            margin: 0;
            font-family: 'Space Grotesk', sans-serif;
            font-size: 28px;
            letter-spacing: -0.03em;
        }

        .section-desc {
            margin: 6px 0 0;
            color: var(--muted);
            line-height: 1.7;
        }

        .course-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
        }

        .course-card {
            overflow: hidden;
            border-radius: 28px;
            border: 1px solid var(--line);
            background: rgba(255, 255, 255, 0.82);
            box-shadow: 0 18px 42px rgba(15, 23, 42, 0.07);
        }

        .course-art {
            position: relative;
            min-height: 160px;
            padding: 16px;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            color: #fff;
            overflow: hidden;
        }

        .course-art::before,
        .course-art::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
        }

        .course-art::before {
            right: -28px;
            bottom: -28px;
            width: 120px;
            height: 120px;
            background: rgba(255, 255, 255, 0.12);
        }

        .course-art::after {
            left: 18px;
            bottom: 16px;
            width: 70px;
            height: 70px;
            border: 2px solid rgba(255, 255, 255, 0.20);
        }

        .course-accent-blue {
            background: linear-gradient(145deg, #7287cb, #2a3761);
        }

        .course-accent-coral {
            background: linear-gradient(145deg, #ef5350, #ea580c);
        }

        .course-accent-indigo {
            background: linear-gradient(145deg, #436de5, #1f3fa2);
        }

        .course-accent-emerald {
            background: linear-gradient(145deg, #16a085, #1f6b50);
        }

        .course-badge {
            position: relative;
            z-index: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 76px;
            min-height: 76px;
            padding: 12px;
            border-radius: 22px;
            border: 1px solid rgba(255, 255, 255, 0.24);
            background: rgba(255, 255, 255, 0.10);
            backdrop-filter: blur(8px);
            font-size: 13px;
            font-weight: 800;
            text-align: center;
            text-transform: uppercase;
            letter-spacing: 0.16em;
        }

        .course-status {
            position: relative;
            z-index: 1;
            display: inline-flex;
            align-items: center;
            padding: 8px 12px;
            border-radius: 999px;
            border: 1px solid rgba(255, 255, 255, 0.34);
            background: rgba(255, 255, 255, 0.12);
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 0.14em;
            text-transform: uppercase;
        }

        .course-body {
            padding: 16px 16px 18px;
        }

        .course-title {
            margin: 12px 0 0;
            font-size: 22px;
            line-height: 1.16;
            letter-spacing: -0.03em;
            min-height: 54px;
        }

        .course-status-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .pill {
            display: inline-flex;
            align-items: center;
            padding: 9px 13px;
            border-radius: 999px;
            border: 1px solid transparent;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 0.14em;
            text-transform: uppercase;
        }

        .pill.is-published {
            color: #1d4ed8;
            background: rgba(45, 98, 244, 0.08);
            border-color: rgba(45, 98, 244, 0.16);
        }

        .pill.is-draft {
            color: #d97706;
            background: rgba(245, 158, 11, 0.10);
            border-color: rgba(245, 158, 11, 0.20);
        }

        .course-meta {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
            margin-top: 18px;
        }

        .meta-box {
            padding: 12px;
            border-radius: 18px;
            border: 1px solid var(--line);
            background: #f8fbff;
        }

        .meta-label {
            color: #8a97aa;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.18em;
        }

        .meta-value {
            margin-top: 6px;
            font-size: 14px;
            font-weight: 800;
        }

        .course-link {
            display: inline-flex;
            margin-top: 16px;
            color: var(--primary);
            font-weight: 800;
        }

        .two-col {
            display: grid;
            grid-template-columns: 1.08fr 0.92fr;
            gap: 16px;
        }

        .lesson-list {
            display: grid;
            gap: 12px;
        }

        .lesson-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 16px 18px;
            border-radius: 24px;
            background: rgba(255, 255, 255, 0.80);
            border: 1px solid var(--line);
        }

        .lesson-number {
            width: 52px;
            height: 52px;
            border-radius: 18px;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, rgba(45, 98, 244, 0.16), rgba(45, 98, 244, 0.06));
            color: var(--primary-strong);
            font-weight: 900;
            flex: none;
        }

        .lesson-item h3 {
            margin: 0;
            font-size: 18px;
            letter-spacing: -0.02em;
        }

        .lesson-item p {
            margin: 6px 0 0;
            color: var(--muted);
            line-height: 1.6;
        }

        .lesson-meta {
            margin-left: auto;
            color: var(--muted);
            font-size: 13px;
            font-weight: 700;
            white-space: nowrap;
        }

        .sidebar-panel {
            padding: 20px;
            display: grid;
            gap: 14px;
        }

        .sidebar-box {
            padding: 18px;
            border-radius: 22px;
            background: rgba(255, 255, 255, 0.78);
            border: 1px solid var(--line);
        }

        .sidebar-box strong {
            display: block;
            font-size: 16px;
            margin-bottom: 8px;
        }

        .sidebar-box p {
            margin: 0;
            color: var(--muted);
            line-height: 1.7;
        }

        .steps {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
        }

        .step-card {
            padding: 20px;
            border-radius: 24px;
            background: rgba(255, 255, 255, 0.80);
            border: 1px solid var(--line);
            box-shadow: 0 14px 32px rgba(15, 23, 42, 0.05);
        }

        .step-card .number {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 14px;
            background: rgba(45, 98, 244, 0.10);
            color: var(--primary-strong);
            font-weight: 900;
            margin-bottom: 14px;
        }

        .step-card h3 {
            margin: 0;
            font-size: 18px;
            letter-spacing: -0.02em;
        }

        .step-card p {
            margin: 8px 0 0;
            color: var(--muted);
            line-height: 1.7;
        }

        .callout {
            margin-top: 16px;
            padding: 22px;
            border-radius: 26px;
            background: linear-gradient(135deg, rgba(45, 98, 244, 0.12), rgba(255, 255, 255, 0.92));
            border: 1px solid rgba(45, 98, 244, 0.14);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .callout h3 {
            margin: 0;
            font-size: 22px;
            letter-spacing: -0.03em;
        }

        .callout p {
            margin: 8px 0 0;
            color: var(--muted);
        }

        .footer-space {
            height: 12px;
        }

        @media (max-width: 1120px) {
            .hero,
            .two-col {
                grid-template-columns: 1fr;
            }

            .course-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .steps {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 760px) {
            .page {
                width: min(1220px, calc(100% - 20px));
                padding-top: 10px;
            }

            .navbar {
                flex-direction: column;
                align-items: stretch;
            }

            .nav-links {
                justify-content: stretch;
            }

            .nav-links a {
                flex: 1 1 calc(50% - 6px);
                text-align: center;
            }

            .nav-actions {
                width: 100%;
                justify-content: stretch;
            }

            .nav-actions > * {
                flex: 1 1 auto;
            }

            .nav-icon-link {
                width: auto;
                min-width: 46px;
            }

            .hero-copy,
            .hero-side,
            .sidebar-panel {
                padding: 20px;
            }

            .course-grid,
            .course-meta,
            .stats {
                grid-template-columns: 1fr;
            }

            .lesson-item,
            .callout {
                flex-direction: column;
                align-items: flex-start;
            }

            .lesson-meta {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
<?php
    $loginUrl = \Illuminate\Support\Facades\Route::has('login') ? route('login') : url('/login');
    $registerUrl = \Illuminate\Support\Facades\Route::has('register') ? route('register') : url('/register');

    $navItems = [
        ['label' => 'Trang chủ', 'href' => '#home'],
        ['label' => 'Danh mục', 'href' => '#categories'],
        ['label' => 'Thương hiệu', 'href' => '#brands'],
    ];
?>

<div class="page">
    <header class="shell" id="shell">
        <div class="navbar">
            <div class="brand">
                <div class="brand-copy">
                    <h1>Brave logo</h1>
                    <p>shop bán đồng hồ</p>
                </div>
            </div>

            <nav class="nav-links" aria-label="Điều hướng chính">
                <?php $__currentLoopData = $navItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e($item['href']); ?>" data-nav><?php echo e($item['label']); ?></a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </nav>

            <div class="nav-actions" aria-label="Tài khoản và giỏ hàng">
                <?php if(auth()->guard()->check()): ?>
                    <a class="nav-icon-link" href="<?php echo e(route('orders.index')); ?>" aria-label="Giỏ hàng">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="9" cy="20" r="1.5"></circle>
                            <circle cx="18" cy="20" r="1.5"></circle>
                            <path d="M3 4h2l2.2 10.2a2 2 0 0 0 2 1.6h7.7a2 2 0 0 0 2-1.5L21 8H6.2"></path>
                        </svg>
                    </a>

                    <a class="nav-icon-link" href="<?php echo e(route('dashboard')); ?>" aria-label="Tài khoản">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="8" r="4"></circle>
                            <path d="M4 21c1.8-4 5.2-6 8-6s6.2 2 8 6"></path>
                        </svg>
                    </a>
                <?php else: ?>
                    <div class="auth-links">
                        <a class="auth-link" href="<?php echo e($loginUrl); ?>">Đăng nhập</a>
                        <a class="auth-link is-primary" href="<?php echo e($registerUrl); ?>">Đăng ký</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <main>
        <section class="hero" id="home">
            <article class="panel hero-copy">
                <div class="eyebrow">Danh sách cập nhật gần đây kèm số lượng bài học và ghi danh.</div>
                <h2>Khám phá cửa hàng đồng hồ với giao diện sáng, gọn và dễ điều hướng.</h2>
                <p>
                    Đây là giao diện tạm cho shop đồng hồ: thanh menu nổi, danh mục sản phẩm,
                    khu vực thương hiệu và phần đăng ký ở cuối trang. Khi cuộn xuống, menu sẽ bám theo đầu trang
                    và tự đổi trạng thái theo section đang xem.
                </p>

                <div class="hero-actions">
                    <a class="button button-primary" href="#categories">Xem danh mục</a>
                    <a class="button button-secondary" href="#register">Đăng ký ngay</a>
                </div>
            </article>

            <aside class="panel hero-side">
                <div class="mini-overview">
                    <div class="label">Tổng quan</div>
                    <div class="value">3 lượt ghi danh</div>
                </div>

                <div class="stats">
                    <?php $__currentLoopData = $demoStats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="stat-card">
                            <div class="label"><?php echo e($stat['label']); ?></div>
                            <div class="value"><?php echo e($stat['value']); ?></div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                <div class="floating-note">
                    <strong>Menu bám theo trang</strong>
                    <span>Mở rộng thêm hoặc thay dữ liệu thật sau này mà không cần đổi bố cục chính.</span>
                </div>
            </aside>
        </section>

        <section class="section" id="categories">
            <div class="section-head">
                <div>
                    <h2 class="section-title">Danh mục nổi bật</h2>
                    <p class="section-desc">Bố cục card giống ảnh mẫu, ưu tiên nhìn nhanh trạng thái, giá và số lượng sản phẩm.</p>
                </div>
            </div>

            <div class="course-grid">
                <?php $__currentLoopData = $featuredCourses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <article class="course-card">
                        <div class="course-art <?php echo e($course['accent']); ?>">
                            <div class="course-badge"><?php echo e($course['badge']); ?></div>
                            <div class="course-status"><?php echo e($course['status']); ?></div>
                        </div>
                        <div class="course-body">
                            <div class="course-status-row">
                                <span class="pill <?php echo e($course['status_class']); ?>"><?php echo e($course['status']); ?></span>
                            </div>
                            <h3 class="course-title"><?php echo e($course['title']); ?></h3>

                            <div class="course-meta">
                                <div class="meta-box">
                                    <div class="meta-label">Giá</div>
                                    <div class="meta-value"><?php echo e($course['price']); ?></div>
                                </div>
                                <div class="meta-box">
                                    <div class="meta-label">Học viên</div>
                                    <div class="meta-value"><?php echo e($course['students']); ?></div>
                                </div>
                            </div>

                            <a class="course-link" href="#register">Xem chi tiết →</a>
                        </div>
                    </article>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </section>

        <section class="section" id="brands">
            <div class="section-head">
                <div>
                    <h2 class="section-title">Thương hiệu và bộ sưu tập</h2>
                    <p class="section-desc">Một khối nội dung dài hơn để menu sticky thể hiện rõ khi cuộn.</p>
                </div>
            </div>

            <div class="two-col">
                <div class="lesson-list">
                    <?php $__currentLoopData = $lessons; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lesson): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <article class="lesson-item">
                            <div class="lesson-number"><?php echo e($lesson['number']); ?></div>
                            <div>
                                <h3><?php echo e($lesson['title']); ?></h3>
                                <p><?php echo e($lesson['description']); ?></p>
                            </div>
                            <div class="lesson-meta"><?php echo e($lesson['meta']); ?></div>
                        </article>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                <aside class="panel sidebar-panel">
                    <div class="sidebar-box">
                        <strong>Giao diện theo luồng cuộn</strong>
                        <p>Thanh menu sẽ bám theo đầu trang, giữ trạng thái active và hỗ trợ điều hướng nhanh tới từng section.</p>
                    </div>
                    <div class="sidebar-box">
                        <strong>Phù hợp làm demo</strong>
                        <p>Bạn có thể dùng ngay để trình bày báo cáo, sau đó thay nội dung tạm bằng dữ liệu thật của hệ thống.</p>
                    </div>
                    <div class="sidebar-box">
                        <strong>Tùy biến nhanh</strong>
                        <p>Chỉ cần đổi mảng dữ liệu trong controller là có thể thêm khóa học, bài học hoặc tab mới.</p>
                    </div>
                </aside>
            </div>
        </section>

        <section class="section" id="register">
            <div class="section-head">
                <div>
                    <h2 class="section-title">Đăng ký học</h2>
                    <p class="section-desc">Khu vực cuối trang để menu có hành vi theo dõi từ trên xuống đến cuối.</p>
                </div>
            </div>

            <div class="steps">
                <?php $__currentLoopData = $registrationSteps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <article class="step-card">
                        <div class="number">0<?php echo e($index + 1); ?></div>
                        <h3><?php echo e($step['title']); ?></h3>
                        <p><?php echo e($step['description']); ?></p>
                    </article>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <div class="callout">
                <div>
                    <h3>Giao diện tạm đã sẵn sàng</h3>
                    <p>Trang này đang ở dạng demo nhanh, phù hợp để bạn nộp bài hoặc trình bày ý tưởng trước khi gắn dữ liệu thật.</p>
                </div>
                <a class="button button-primary" href="#home">Quay về đầu trang</a>
            </div>
        </section>

        <div class="footer-space"></div>
    </main>
</div>

<script>
    const shell = document.getElementById('shell');
    const navLinks = Array.from(document.querySelectorAll('[data-nav]'));
    const sections = navLinks
        .map((link) => document.querySelector(link.getAttribute('href')))
        .filter(Boolean);

    const setActiveLink = (id) => {
        navLinks.forEach((link) => {
            const isActive = link.getAttribute('href') === `#${id}`;
            link.classList.toggle('is-active', isActive);
            if (isActive) {
                link.setAttribute('aria-current', 'page');
            } else {
                link.removeAttribute('aria-current');
            }
        });
    };

    const observer = new IntersectionObserver((entries) => {
        const visible = entries
            .filter((entry) => entry.isIntersecting)
            .sort((a, b) => b.intersectionRatio - a.intersectionRatio)[0];

        if (visible) {
            setActiveLink(visible.target.id);
        }
    }, {
        rootMargin: '-35% 0px -45% 0px',
        threshold: [0.1, 0.2, 0.35, 0.5],
    });

    sections.forEach((section) => observer.observe(section));

    const updateShellState = () => {
        shell.classList.toggle('is-scrolled', window.scrollY > 12);
    };

    updateShellState();
    setActiveLink('home');
    window.addEventListener('scroll', updateShellState, { passive: true });
</script>
</body>
</html><?php /**PATH C:\Users\duyih\Downloads\chuyên đề 1\Webbandongho moi\resources\views\landing\index.blade.php ENDPATH**/ ?>