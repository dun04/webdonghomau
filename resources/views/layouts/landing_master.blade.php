<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Watch Store</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root {
            --bg: #050505;
            --panel: rgba(255, 255, 255, 0.03);
            --panel-solid: #111111;
            --ink: #ffffff;
            --muted: #888888;
            --line: rgba(255, 255, 255, 0.08);
            --primary: #d4a63f;
            --primary-glow: rgba(212, 166, 63, 0.3);
            --shadow: 0 24px 70px rgba(0, 0, 0, 0.7);
        }

        /* User Notification Styles */
        .user-notification-popup {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 350px;
            background: #1a1a1a;
            border-left: 4px solid var(--primary);
            box-shadow: 0 10px 40px rgba(0,0,0,0.5);
            z-index: 9999;
            padding: 20px;
            transform: translateX(400px);
            transition: transform 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .user-notification-popup.show {
            transform: translateX(0);
        }

        .user-notification-popup.type-success { border-left-color: #52c41a; }
        .user-notification-popup.type-error { border-left-color: #ff4d4f; }
        .user-notification-popup.type-warning { border-left-color: #faad14; }

        .user-notification-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .user-notification-title {
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 700;
            color: #fff;
            font-size: 16px;
        }

        .user-notification-close {
            color: var(--muted);
            cursor: pointer;
            font-size: 18px;
            line-height: 1;
        }

        .user-notification-message {
            color: #ccc;
            font-size: 14px;
            line-height: 1.5;
        }

        .user-notification-footer {
            margin-top: 5px;
            display: flex;
            justify-content: flex-end;
        }

        .user-notification-link {
            color: var(--primary);
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--ink);
            background: var(--bg);
            line-height: 1.6;
            overflow-x: hidden;
        }

        a {
            color: inherit;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        /* Navbar - Glassmorphism */
        .header-fixed {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1000;
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            background: transparent;
        }

        .header-fixed.is-scrolled,
        body:not(.is-home) .header-fixed {
            background: rgba(5, 5, 5, 0.7);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--line);
        }

        .navbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 20px 60px;
            width: 100%;
            transition: padding 0.3s ease;
            max-width: 1600px;
            margin: 0 auto;
        }

        .header-fixed.is-scrolled .navbar,
        body:not(.is-home) .navbar {
            padding: 15px 60px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-logo {
            width: 32px;
            height: 32px;
            color: var(--primary);
        }

        .brand-copy h1 {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 20px;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            margin: 0;
        }

        .nav-links {
            display: flex;
            gap: 40px;
        }

        .nav-links a {
            font-size: 13px;
            font-weight: 600;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.15em;
        }

        .nav-links a:hover,
        .nav-links a.is-active {
            color: #fff;
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .search-box {
            position: relative;
            display: flex;
            align-items: center;
        }

        .search-box input {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid var(--line);
            border-radius: 40px;
            padding: 8px 16px 8px 40px;
            color: #fff;
            font-size: 13px;
            width: 160px;
            transition: all 0.3s ease;
        }

        .search-box input:focus {
            width: 220px;
            background: rgba(255, 255, 255, 0.12);
            border-color: var(--primary);
            outline: none;
        }

        .search-box svg {
            position: absolute;
            left: 14px;
            width: 16px;
            height: 16px;
            color: var(--muted);
        }

        .account-menu {
            position: relative;
            display: flex;
            align-items: center;
        }

        .account-dropdown {
            position: absolute;
            top: 100%;
            right: 0;
            background: #111111;
            border: 1px solid var(--line);
            min-width: 200px;
            padding: 10px 0;
            display: none;
            flex-direction: column;
            box-shadow: 0 15px 50px rgba(0,0,0,0.8);
            z-index: 10000;
            margin-top: 15px;
            border-radius: 4px;
        }

        .account-dropdown.show {
            display: flex;
        }

        .account-dropdown::before {
            content: '';
            position: absolute;
            top: -15px;
            right: 0;
            width: 100%;
            height: 15px;
            background: transparent;
        }

        .account-dropdown a, .account-dropdown form, .account-dropdown button {
            width: 100%;
        }

        .account-dropdown a, .account-dropdown form button {
            padding: 12px 20px;
            font-size: 14px;
            color: #ccc;
            text-align: left;
            background: none;
            border: none;
            cursor: pointer;
            display: block;
            text-transform: none;
            letter-spacing: normal;
            transition: all 0.2s;
            font-family: inherit;
        }

        .account-dropdown a:hover, .account-dropdown form button:hover {
            background: rgba(255,255,255,0.08);
            color: #fff;
        }

        .account-dropdown .divider {
            height: 1px;
            background: var(--line);
            margin: 5px 0;
        }

        .account-dropdown .logout-btn {
            color: #ff4d4f;
        }

        .nav-icon-link {
            color: var(--muted);
            display: flex;
            align-items: center;
            position: relative;
        }

        .nav-icon-link:hover {
            color: #fff;
            transform: translateY(-2px);
        }

        .nav-icon-link svg {
            width: 20px;
            height: 20px;
        }

        .cart-badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background: var(--primary);
            color: #000;
            font-size: 10px;
            font-weight: 800;
            width: 16px;
            height: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
        }

        .btn-auth {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            padding: 10px 24px;
            border-radius: 2px;
            transition: all 0.3s ease;
        }

        .btn-login { color: #fff; }
        .btn-register { background: #fff; color: #000; }
        .btn-register:hover { background: var(--primary); color: #fff; }

        /* Hero Section (Cinematic) */
        .hero-cinematic {
            position: relative;
            height: 100vh;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .hero-video-container {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
        }

        .hero-bg-video {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0;
            transition: opacity 1.3s ease;
        }

        .hero-bg-video.is-active {
            opacity: 1;
        }

        .hero-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to bottom,
                rgba(0,0,0,0.6) 0%,
                rgba(0,0,0,0.3) 50%,
                var(--bg) 100%
            );
            z-index: 1;
        }

        .hero-content {
            position: relative;
            z-index: 5;
            text-align: center;
            max-width: 1000px;
            padding: 0 20px;
        }

        .hero-tagline {
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 0.5em;
            color: var(--primary);
            text-transform: uppercase;
            margin-bottom: 20px;
            display: block;
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInUp 1s forwards 0.5s;
        }

        .hero-content p {
            font-size: clamp(16px, 1.5vw, 18px);
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 45px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInUp 1s forwards 1.1s;
            text-shadow: 0 2px 10px rgba(0,0,0,0.5);
        }

        .hero-content h2 {
            font-family: 'Space Grotesk', sans-serif;
            font-size: clamp(40px, 10vw, 100px);
            line-height: 0.9;
            letter-spacing: -0.05em;
            margin-bottom: 30px;
            font-weight: 700;
            text-transform: uppercase;
            opacity: 0;
            transform: translateY(30px);
            animation: fadeInUp 1s forwards 0.8s;
            color: #ffffff;
            text-shadow: 0 4px 20px rgba(0,0,0,0.6);
        }

        .hero-content h2.hero-type-title {
            opacity: 0;
            transform: translateY(18px);
            animation: none;
            min-height: 1.05em;
            white-space: pre-wrap;
            transition: opacity 0.45s ease, transform 0.45s ease;
            will-change: opacity, transform;
        }

        .hero-content h2.hero-type-title.is-typing {
            opacity: 1;
            transform: translateY(0);
        }

        .hero-actions {
            display: flex;
            gap: 20px;
            justify-content: center;
            width: 100%;
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInUp 1s forwards 1.4s;
            position: relative;
            z-index: 100;
        }

        .btn-premium {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 18px 45px;
            font-size: 12px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.2em;
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            position: relative;
            border-radius: 0;
            text-decoration: none;
            cursor: pointer;
            pointer-events: auto !important;
        }

        .btn-gold {
            background: var(--primary);
            color: #000;
        }

        .btn-gold:hover {
            background: #fff;
            transform: translateY(-5px);
            box-shadow: 0 10px 30px var(--primary-glow);
        }

        .btn-outline {
            border: 1px solid rgba(255,255,255,0.2);
            color: #fff;
        }

        .btn-outline:hover {
            background: rgba(255,255,255,0.1);
            border-color: #fff;
            transform: translateY(-5px);
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Page Headers */
        .page-hero {
            padding: 156px 60px 58px;
            background: linear-gradient(to bottom, #0a0a0a, var(--bg));
            border-bottom: 1px solid var(--line);
        }

        body.is-home .page-hero,
        body.hide-page-hero .page-hero {
            display: none;
        }

        .page-hero h2 {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 32px;
            font-weight: 700;
            letter-spacing: 0;
            line-height: 1.2;
            margin-bottom: 8px;
            text-transform: none;
        }

        .page-hero p {
            color: var(--muted);
            font-size: 16px;
            max-width: 600px;
        }

        /* Content Sections */
        .section {
            padding: 58px 60px;
            max-width: 1600px;
            margin: 0 auto;
        }

        /* Product Grid */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 30px;
        }

        .product-card {
            background: var(--panel-solid);
            border: 1px solid var(--line);
            transition: all 0.5s ease;
            position: relative;
            display: flex;
            flex-direction: column;
        }

        .product-card:hover {
            transform: translateY(-10px);
            border-color: rgba(255,255,255,0.2);
            box-shadow: var(--shadow);
        }

        .product-image {
            aspect-ratio: 1/1;
            overflow: hidden;
            background: #000;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.8s ease;
        }

        .product-placeholder {
            font-size: 60px;
        }

        .product-card:hover .product-image img {
            transform: scale(1.1);
        }

        .product-badge {
            position: absolute;
            top: 20px;
            left: 20px;
            background: var(--primary);
            color: #000;
            padding: 5px 12px;
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            z-index: 2;
        }

        .product-info {
            padding: 25px;
            flex-grow: 1;
        }

        .product-cat {
            font-size: 11px;
            color: var(--primary);
            text-transform: uppercase;
            font-weight: 700;
            letter-spacing: 0.1em;
            margin-bottom: 8px;
            display: block;
        }

        .product-name {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 12px;
            color: #fff;
        }

        .product-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 15px;
            border-top: 1px solid var(--line);
        }

        .product-price {
            font-size: 18px;
            font-weight: 700;
            color: #fff;
        }

        .product-sold {
            font-size: 12px;
            color: var(--muted);
        }

        /* Brands/Categories Grid */
        .generic-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 20px;
        }

        .section-header {
            margin-bottom: 60px;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
        }

        .section-header h3 {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 42px;
            font-weight: 700;
            letter-spacing: -0.02em;
            margin-bottom: 10px;
        }

        .section-header p {
            color: var(--muted);
            font-size: 16px;
        }

        .view-all {
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--primary);
            border-bottom: 1px solid var(--primary);
            padding-bottom: 4px;
        }

        .view-all:hover {
            color: #fff;
            border-color: #fff;
        }

        .item-card {
            background: var(--panel-solid);
            border: 1px solid var(--line);
            padding: 0;
            text-align: center;
            transition: all 0.4s ease;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-end;
            min-height: 240px;
            position: relative;
            overflow: hidden;
        }

        .item-card:hover {
            border-color: var(--primary);
        }

        .item-card img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: brightness(0.6);
            transition: all 0.6s ease;
            margin-bottom: 0;
        }

        .item-card:hover img {
            transform: scale(1.1);
            filter: brightness(0.9);
        }

        .item-name {
            position: relative;
            z-index: 2;
            width: 100%;
            padding: 25px 15px;
            background: linear-gradient(to top, rgba(0,0,0,0.9), transparent);
            font-size: 16px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: #fff;
            transition: all 0.3s ease;
        }

        .item-card:hover .item-name {
            color: var(--primary);
            padding-bottom: 30px;
        }

        /* Pagination */
        .pagination {
            margin-top: 50px;
            display: flex;
            justify-content: center;
        }

        .pagination nav ul {
            display: flex;
            list-style: none;
            gap: 10px;
        }

        .pagination a, .pagination span {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--panel-solid);
            border: 1px solid var(--line);
            color: #fff;
            font-size: 14px;
        }

        .pagination .active span {
            background: var(--primary);
            color: #000;
            border-color: var(--primary);
        }

        /* Footer */
        footer {
            padding: 80px 60px;
            border-top: 1px solid var(--line);
            text-align: center;
            background: #000;
        }

        .footer-logo {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 24px;
            font-weight: 700;
            letter-spacing: 0.2em;
            margin-bottom: 20px;
            display: block;
            color: var(--primary);
        }

        .footer-links {
            display: flex;
            justify-content: center;
            gap: 40px;
            margin-bottom: 40px;
        }

        .footer-links a {
            color: var(--muted);
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.1em;
        }

        .footer-links a:hover {
            color: #fff;
        }

        /* Mobile Toggle */
        .mobile-toggle {
            display: none;
            flex-direction: column;
            gap: 5px;
            background: none;
            border: none;
            cursor: pointer;
            padding: 5px;
            z-index: 1100;
            margin-left: 10px;
        }

        .mobile-toggle span {
            display: block;
            width: 22px;
            height: 2px;
            background: #fff;
            transition: 0.3s;
        }

        .mobile-toggle.active span:nth-child(1) {
            transform: translateY(7px) rotate(45deg);
        }

        .mobile-toggle.active span:nth-child(2) {
            opacity: 0;
        }

        .mobile-toggle.active span:nth-child(3) {
            transform: translateY(-7px) rotate(-45deg);
        }

        /* Mobile Menu */
        .mobile-menu {
            position: fixed;
            top: 0;
            right: -100%;
            width: 100%;
            height: 100vh;
            background: #050505;
            z-index: 1050;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 30px;
            transition: right 0.5s cubic-bezier(0.77, 0, 0.175, 1);
        }

        .mobile-menu.active {
            right: 0;
        }

        .mobile-menu a {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 24px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--muted);
        }

        .mobile-menu a.is-active, .mobile-menu a:hover {
            color: var(--primary);
        }

        @media (max-width: 1200px) {
            .nav-links { gap: 20px; }
            .navbar { padding: 20px 40px; }
        }

        @media (max-width: 992px) {
            .nav-links { display: none; }
            .mobile-toggle { display: flex; }
            .header-fixed.is-scrolled .navbar, body:not(.is-home) .navbar { padding: 15px 25px; }
            .navbar { padding: 20px 25px; }
            .search-box input { width: 40px; padding-left: 35px; }
            .search-box input:focus { width: 140px; }
            .btn-auth { display: none; }
        }

        @media (max-width: 768px) {
            .page-hero { padding: 136px 30px 50px; }
            .section { padding: 48px 25px; }
            .page-hero h2 { font-size: 30px; }
            .section-header h3 { font-size: 32px; }
        }

        @media (max-width: 480px) {
            .brand-copy h1 { font-size: 16px; }
            .search-box { display: none; }
            .nav-actions { gap: 15px; }
        }
    </style>
</head>
<body class="{{ request()->routeIs('dashboard') ? 'is-home' : '' }} {{ $extraBodyClass ?? '' }}">

@php
    $navItems = [
        ['label' => 'Trang chủ', 'href' => route('dashboard')],
        ['label' => 'Sản phẩm', 'href' => route('products.index')],
        ['label' => 'Thương hiệu', 'href' => route('brands.index')],
        ['label' => 'Danh mục', 'href' => route('categories.index')],
    ];

    $cartCount = 0;
    if (auth()->check()) {
        $cart = \App\Models\Cart::where('user_id', auth()->id())->where('status', 'active')->first();
        if ($cart) { $cartCount = $cart->items()->sum('quantity'); }
    } else {
        $cartByUser = session('cart_by_user', []);
        $ownerKey = 'session_' . session()->getId();
        if (isset($cartByUser[$ownerKey])) { $cartCount = array_sum($cartByUser[$ownerKey]); }
    }
@endphp

<div class="header-fixed">
    <header class="navbar">
        <a href="/" class="brand">
            <svg class="brand-logo" viewBox="0 0 24 24" fill="currentColor">
                <path d="M12,2C6.47,2,2,6.47,2,12s4.47,10,10,10s10-4.47,10-10S17.53,2,12,2z M12,20c-4.41,0-8-3.59-8-8s3.59-8,8-8s8,3.59,8,8 S16.41,20,12,20z M12.5,7H11v6l5.2,3.1l0.8-1.2L12.5,12.5V7z"/>
            </svg>
            <div class="brand-copy">
                <h1>Watch Store</h1>
            </div>
        </a>

        <nav class="nav-links">
            @foreach ($navItems as $item)
                <a href="{{ $item['href'] }}" class="{{ request()->url() == $item['href'] ? 'is-active' : '' }}">{{ $item['label'] }}</a>
            @endforeach
        </nav>

        <div class="nav-actions">
            <form class="search-box" method="get" action="{{ route('products.index') }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="7"></circle>
                    <path d="M20 20l-3.5-3.5"></path>
                </svg>
                <input type="search" name="q" placeholder="Tìm kiếm..." value="{{ request('q') }}">
            </form>

            @auth
                <a class="nav-icon-link" href="{{ route('cart.index') }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="9" cy="20" r="1.5"></circle>
                        <circle cx="18" cy="20" r="1.5"></circle>
                        <path d="M3 4h2l2.2 10.2a2 2 0 0 0 2 1.6h7.7a2 2 0 0 0 2-1.5L21 8H6.2"></path>
                    </svg>
                    @if($cartCount > 0) <span class="cart-badge">{{ $cartCount }}</span> @endif
                </a>
                <div class="account-menu">
                    <button type="button" class="nav-icon-link account-toggle" id="accountToggle" style="background:none;border:none;cursor:pointer;padding:0;outline:none;">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="8" r="4"></circle>
                            <path d="M4 21c1.8-4 5.2-6 8-6s6.2 2 8 6"></path>
                        </svg>
                    </button>
                    <div class="account-dropdown" id="accountDropdown">
                        <a href="{{ route('profile') }}">Trang cá nhân</a>
                        <a href="{{ route('orders.index') }}">Đơn hàng</a>
                        <div class="divider"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="logout-btn">Đăng xuất</button>
                        </form>
                    </div>
                </div>
            @else
                <a class="btn-auth btn-login" href="{{ route('login') }}">Đăng nhập</a>
                <a class="btn-auth btn-register" href="{{ route('register') }}">Đăng ký</a>
            @endauth

            <button class="mobile-toggle" id="mobileToggle">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </header>
</div>

<div class="mobile-menu" id="mobileMenu">
    @foreach ($navItems as $item)
        <a href="{{ $item['href'] }}" class="{{ request()->url() == $item['href'] ? 'is-active' : '' }}">{{ $item['label'] }}</a>
    @endforeach
    <div style="width: 40px; height: 1px; background: var(--line); margin: 10px 0;"></div>
    @guest
        <a href="{{ route('login') }}">Đăng nhập</a>
        <a href="{{ route('register') }}">Đăng ký</a>
    @endguest
</div>

<main>
    @php
        $heroIntroVideos = collect($hero_intro_videos ?? [])->filter(function ($item) {
            return is_array($item) && ! empty($item['src']);
        })->values();

        if ($heroIntroVideos->isEmpty()) {
            $heroIntroVideos = collect([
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
            ]);
        }

        $initialHeroVideo = $heroIntroVideos->first();
    @endphp

    @if(request()->routeIs('dashboard'))
        <section class="hero-cinematic" id="home">
            <div class="hero-video-container" id="heroVideoStack">
                @foreach ($heroIntroVideos as $index => $heroVideo)
                    <video
                        class="hero-bg-video {{ $index === 0 ? 'is-active' : '' }}"
                        data-hero-bg-video
                        data-hero-tagline="{{ $heroVideo['tagline'] ?? '' }}"
                        data-hero-title="{{ $heroVideo['title'] ?? '' }}"
                        data-hero-description="{{ $heroVideo['description'] ?? '' }}"
                        @if ($index === 0) autoplay @endif
                        muted
                        playsinline
                        preload="auto"
                    >
                        <source src="{{ $heroVideo['src'] }}" type="{{ $heroVideo['type'] ?? 'video/mp4' }}" />
                    </video>
                @endforeach
            </div>
            <div class="hero-overlay"></div>

            <article class="hero-content">
                <span class="hero-tagline" data-hero-tagline-text>{{ $initialHeroVideo['tagline'] ?? 'Bộ sưu tập cao cấp 2026' }}</span>
                <h2
                    class="hero-type-title"
                    data-hero-typing-title="{{ $initialHeroVideo['title'] ?? 'KIỆT TÁC THỜI GIAN' }}"
                >{{ $initialHeroVideo['title'] ?? 'KIỆT TÁC THỜI GIAN' }}</h2>
                <p data-hero-description-text>{{ $initialHeroVideo['description'] ?? 'Khám phá thế giới đồng hồ thượng lưu, nơi mỗi chi tiết là một kiệt tác nghệ thuật, định nghĩa lại khái niệm về thời gian và đẳng cấp.' }}</p>

                <div class="hero-actions">
                    <a class="btn-premium btn-gold" href="{{ route('products.index') }}">Xem sản phẩm</a>
                </div>
            </article>
        </section>

    @endif

    <section class="page-hero">
        <h2>@yield('title')</h2>
        <p>@yield('subtitle')</p>
    </section>

    <div class="section">
        @yield('content')
    </div>
</main>

<footer>
    <div class="footer-grid" style="display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 60px; max-width: 1200px; margin: 0 auto; text-align: left; padding: 0 20px;">
        <section class="footer-brand">
            <h3 style="font-family: 'Space Grotesk', sans-serif; font-size: 24px; color: var(--primary); margin-bottom: 20px;">SHOP <span style="color: #fff;">WATCH STORE</span></h3>
            <p style="color: var(--muted); line-height: 1.8; font-size: 14px;">Hệ thống bán đồng hồ chính hãng uy tín, mẫu mã đa dạng từ cổ điển đến thể thao hiện đại. Hỗ trợ tư vấn và giao hàng toàn quốc.</p>
        </section>

        <section>
            <h4 style="font-family: 'Space Grotesk', sans-serif; color: #fff; margin-bottom: 25px; text-transform: uppercase; font-size: 16px; letter-spacing: 0.1em;">Liên hệ</h4>
            <ul style="list-style: none; padding: 0; color: var(--muted); font-size: 14px; line-height: 2.2;">
                <li style="display: flex; align-items: center; gap: 10px;">
                    <i class="fas fa-phone" style="width: 16px; color: var(--primary);"></i>
                    0383177942
                </li>
                <li style="display: flex; align-items: center; gap: 10px;">
                    <i class="fas fa-envelope" style="width: 16px; color: var(--primary);"></i>
                    duyih122@gmail.com
                </li>
                <li style="display: flex; align-items: center; gap: 10px;">
                    <i class="fas fa-map-marker-alt" style="width: 16px; color: var(--primary);"></i>
                    Hà Nội, Việt Nam
                </li>
            </ul>
        </section>

        <section>
            <h4 style="font-family: 'Space Grotesk', sans-serif; color: #fff; margin-bottom: 25px; text-transform: uppercase; font-size: 16px; letter-spacing: 0.1em;">Kết nối</h4>
            <div style="display: flex; gap: 15px; margin-bottom: 30px;">
                <a href="https://www.facebook.com/Nd0004" target="_blank" style="width: 40px; height: 40px; border-radius: 50%; background: #333; display: flex; align-items: center; justify-content: center; color: #fff; transition: all 0.3s;" onmouseover="this.style.background='#1877F2'" onmouseout="this.style.background='#333'">
                    <i class="fab fa-facebook-f"></i>
                </a>
                <a href="https://www.youtube.com/@Nd0004" target="_blank" style="width: 40px; height: 40px; border-radius: 50%; background: #333; display: flex; align-items: center; justify-content: center; color: #fff; transition: all 0.3s;" onmouseover="this.style.background='#FF0000'" onmouseout="this.style.background='#333'">
                    <i class="fab fa-youtube"></i>
                </a>
                <a href="https://zalo.me/0383177942" target="_blank" style="width: 40px; height: 40px; border-radius: 50%; background: #333; display: flex; align-items: center; justify-content: center; color: #fff; font-weight: bold; transition: all 0.3s;" onmouseover="this.style.background='#0068FF'" onmouseout="this.style.background='#333'">
                    Z
                </a>
            </div>

            <h4 style="font-family: 'Space Grotesk', sans-serif; color: #fff; margin-bottom: 15px; text-transform: uppercase; font-size: 14px; letter-spacing: 0.1em;">Liên kết</h4>
            <div style="display: flex; flex-direction: column; gap: 8px;">
                <a href="{{ route('dashboard') }}" style="color: var(--muted); font-size: 13px; text-decoration: none;" onmouseover="this.style.color='var(--primary)'" onmouseout="this.style.color='var(--muted)'">Trang chủ</a>
                <a href="{{ route('products.index') }}" style="color: var(--muted); font-size: 13px; text-decoration: none;" onmouseover="this.style.color='var(--primary)'" onmouseout="this.style.color='var(--muted)'">Sản phẩm</a>
                <a href="{{ route('brands.index') }}" style="color: var(--muted); font-size: 13px; text-decoration: none;" onmouseover="this.style.color='var(--primary)'" onmouseout="this.style.color='var(--muted)'">Thương hiệu</a>
            </div>
        </section>
    </div>
</footer>

@include('partials.ai-chatbot')

<div class="user-notification-popup" id="userNotificationPopup">
    <div class="user-notification-header">
        <span class="user-notification-title" id="userNotifTitle">Thông báo</span>
        <span class="user-notification-close" id="userNotifClose">&times;</span>
    </div>
    <div class="user-notification-message" id="userNotifMessage"></div>
    <div class="user-notification-footer">
        <a href="#" class="user-notification-link" id="userNotifLink">Xem chi tiết</a>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const popup = document.getElementById('userNotificationPopup');
        const titleEl = document.getElementById('userNotifTitle');
        const messageEl = document.getElementById('userNotifMessage');
        const linkEl = document.getElementById('userNotifLink');
        const closeBtn = document.getElementById('userNotifClose');

        let notificationQueue = [];
        let isShowing = false;

        function showNextNotification() {
            if (notificationQueue.length === 0 || isShowing) return;

            isShowing = true;
            const notif = notificationQueue.shift();

            titleEl.textContent = notif.title;
            messageEl.textContent = notif.message;
            linkEl.href = notif.link || '#';
            linkEl.style.display = notif.link ? 'block' : 'none';

            popup.className = 'user-notification-popup show type-' + (notif.type || 'info');

            // Mark as read in background
            fetch(`/notifications/${notif.id}/read`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            });

            setTimeout(() => {
                hideNotification();
            }, 8000);
        }

        function hideNotification() {
            popup.classList.remove('show');
            setTimeout(() => {
                isShowing = false;
                showNextNotification();
            }, 500);
        }

        closeBtn.onclick = hideNotification;

        function checkNotifications() {
            fetch('{{ route('notifications.latest') }}')
                .then(response => response.json())
                .then(data => {
                    if (data.notifications && data.notifications.length > 0) {
                        notificationQueue.push(...data.notifications);
                        showNextNotification();
                    }
                })
                .catch(err => console.error('Notification check error:', err));
        }

        @auth
            // Check immediately on login/load
            checkNotifications();
            // Then poll every 5 seconds for high sensitivity
            setInterval(checkNotifications, 5000);
        @endauth
    });
</script>

<script>
    const navbar = document.querySelector('.header-fixed');
    window.addEventListener('scroll', () => {
        if (window.scrollY > 100) {
            navbar.classList.add('is-scrolled');
        } else {
            navbar.classList.remove('is-scrolled');
        }
    }, { passive: true });

    document.addEventListener('DOMContentLoaded', function() {
        const accountToggle = document.querySelector('.account-toggle');
        const accountDropdown = document.getElementById('accountDropdown');
        const mobileToggle = document.getElementById('mobileToggle');
        const mobileMenu = document.getElementById('mobileMenu');
        const heroVideos = Array.from(document.querySelectorAll('[data-hero-bg-video]'));
        const heroTagline = document.querySelector('[data-hero-tagline-text]');
        const heroTypingTitle = document.querySelector('[data-hero-typing-title]');
        const heroDescription = document.querySelector('[data-hero-description-text]');
        let heroTypingTimerId = null;
        let heroTypingCycleId = 0;

        const playVideoSafely = (videoElement) => {
            const playPromise = videoElement.play();
            if (playPromise && typeof playPromise.catch === 'function') {
                playPromise.catch(() => {});
            }
        };

        const startHeroTitleLoop = (typingText) => {
            if (!heroTypingTitle) {
                return;
            }

            const normalizedText = (typingText || '').trim();
            const typingChars = Array.from(normalizedText);
            const minVisibleChars = typingChars.length > 0 ? 1 : 0;
            const typingSpeed = 110;
            const spacingTypingSpeed = 55;
            const deletingSpeed = 75;
            const spacingDeletingSpeed = 40;
            const firstLoopDelay = 720;
            const holdFullDuration = 1400;
            const holdMinDuration = 320;
            let visibleChars = 0;
            let isDeleting = false;

            heroTypingCycleId += 1;
            const currentCycleId = heroTypingCycleId;
            window.clearTimeout(heroTypingTimerId);
            heroTypingTitle.dataset.heroTypingTitle = normalizedText;
            heroTypingTitle.textContent = '';
            heroTypingTitle.classList.toggle('is-typing', normalizedText !== '');

            if (typingChars.length === 0) {
                return;
            }

            const queueTypingStep = (callback, delay) => {
                heroTypingTimerId = window.setTimeout(() => {
                    if (currentCycleId !== heroTypingCycleId) {
                        return;
                    }

                    callback();
                }, delay);
            };

            const renderTypingText = () => {
                if (currentCycleId !== heroTypingCycleId) {
                    return;
                }

                heroTypingTitle.textContent = typingChars.slice(0, visibleChars).join('');
            };

            const stepHeroTitleLoop = () => {
                if (currentCycleId !== heroTypingCycleId) {
                    return;
                }

                heroTypingTitle.classList.add('is-typing');

                if (!isDeleting) {
                    visibleChars += 1;
                    renderTypingText();

                    if (visibleChars < typingChars.length) {
                        const nextDelay = typingChars[visibleChars] === ' ' ? spacingTypingSpeed : typingSpeed;
                        queueTypingStep(stepHeroTitleLoop, nextDelay);
                        return;
                    }

                    isDeleting = true;
                    queueTypingStep(stepHeroTitleLoop, holdFullDuration);
                    return;
                }

                if (visibleChars > minVisibleChars) {
                    visibleChars -= 1;
                    renderTypingText();

                    if (visibleChars > minVisibleChars) {
                        const removedChar = typingChars[visibleChars];
                        const nextDelay = removedChar === ' ' ? spacingDeletingSpeed : deletingSpeed;
                        queueTypingStep(stepHeroTitleLoop, nextDelay);
                        return;
                    }
                }

                isDeleting = false;
                queueTypingStep(stepHeroTitleLoop, holdMinDuration);
            };

            queueTypingStep(stepHeroTitleLoop, firstLoopDelay);
        };

        const syncHeroCopy = (videoElement) => {
            if (!videoElement) {
                return;
            }

            if (heroTagline) {
                heroTagline.textContent = videoElement.dataset.heroTagline || '';
            }

            if (heroDescription) {
                heroDescription.textContent = videoElement.dataset.heroDescription || '';
            }

            startHeroTitleLoop(videoElement.dataset.heroTitle || heroTypingTitle?.dataset.heroTypingTitle || '');
        };

        if (heroVideos.length > 1) {
            let activeVideoIndex = 0;

            const activateVideo = (targetIndex) => {
                heroVideos.forEach((videoElement, index) => {
                    const isTarget = index === targetIndex;
                    videoElement.classList.toggle('is-active', isTarget);

                    if (isTarget) {
                        videoElement.currentTime = 0;
                        playVideoSafely(videoElement);
                    } else {
                        videoElement.pause();
                    }
                });

                activeVideoIndex = targetIndex;
                syncHeroCopy(heroVideos[targetIndex]);
            };

            const transitionToNextVideo = () => {
                const nextVideoIndex = (activeVideoIndex + 1) % heroVideos.length;
                activateVideo(nextVideoIndex);
            };

            heroVideos.forEach((videoElement) => {
                videoElement.removeAttribute('loop');
                videoElement.addEventListener('ended', () => {
                    if (heroVideos[activeVideoIndex] === videoElement) {
                        transitionToNextVideo();
                    }
                });
            });

            activateVideo(0);
        } else if (heroVideos.length === 1) {
            syncHeroCopy(heroVideos[0]);
            playVideoSafely(heroVideos[0]);
        } else if (heroTypingTitle) {
            startHeroTitleLoop(heroTypingTitle.dataset.heroTypingTitle || heroTypingTitle.textContent.trim());
        }

        if (accountToggle && accountDropdown) {
            accountToggle.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                accountDropdown.classList.toggle('show');
                if(mobileMenu.classList.contains('active')) {
                    mobileMenu.classList.remove('active');
                    mobileToggle.classList.remove('active');
                }
            });
        }

        if (mobileToggle && mobileMenu) {
            mobileToggle.addEventListener('click', function() {
                mobileToggle.classList.toggle('active');
                mobileMenu.classList.toggle('active');
                if(accountDropdown && accountDropdown.classList.contains('show')) {
                    accountDropdown.classList.remove('show');
                }
            });

            // Close mobile menu on link click
            mobileMenu.querySelectorAll('a').forEach(link => {
                link.addEventListener('click', () => {
                    mobileToggle.classList.remove('active');
                    mobileMenu.classList.remove('active');
                });
            });
        }

        document.addEventListener('click', function(e) {
            if (accountToggle && !accountToggle.contains(e.target) && accountDropdown && !accountDropdown.contains(e.target)) {
                accountDropdown.classList.remove('show');
            }
            if (mobileToggle && !mobileToggle.contains(e.target) && mobileMenu && !mobileMenu.contains(e.target)) {
                mobileToggle.classList.remove('active');
                mobileMenu.classList.remove('active');
            }
        });
    });
</script>

</body>
</html>
