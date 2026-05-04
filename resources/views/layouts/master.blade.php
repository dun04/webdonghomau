<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Watch Store') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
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

        * {
            box-sizing: border-box;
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

        /* Override render.css defaults */
        .page { background: var(--bg); color: var(--ink); }

        /* Header & Navbar */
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
            box-sizing: border-box;
        }

        .header-fixed.is-scrolled .navbar,
        body:not(.is-home) .navbar {
            padding: 15px 60px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-shrink: 0;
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
            color: #fff;
            line-height: 1;
        }

        .nav-links {
            display: flex;
            gap: 40px;
            margin: 0;
        }

        .nav-links a {
            font-size: 13px;
            font-weight: 600;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.15em;
            padding: 5px 0;
            transition: all 0.3s ease;
            white-space: nowrap;
        }

        .nav-links a:hover,
        .nav-links a.is-active {
            color: #fff;
        }

        .nav-item-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .order-badge {
            position: absolute;
            top: -5px;
            right: -12px;
            background: #ff4d4f;
            color: white;
            font-size: 10px;
            font-weight: 800;
            padding: 2px 5px;
            border-radius: 10px;
            min-width: 18px;
            text-align: center;
            line-height: 1;
            display: none;
            box-shadow: 0 0 10px rgba(255, 77, 79, 0.5);
            animation: pulse-red 2s infinite;
        }

        @keyframes pulse-red {
            0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(255, 77, 79, 0.7); }
            70% { transform: scale(1.1); box-shadow: 0 0 0 10px rgba(255, 77, 79, 0); }
            100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(255, 77, 79, 0); }
        }

        /* Admin Notification Popup */
        #admin-notification-popup {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: #1a1a1a;
            border: 1px solid var(--primary);
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
            display: none;
            z-index: 9999;
            width: 300px;
            animation: slide-up 0.4s cubic-bezier(0.23, 1, 0.32, 1);
        }

        @keyframes slide-up {
            from { transform: translateY(100px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        .notif-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
            border-bottom: 1px solid var(--line);
            padding-bottom: 8px;
        }

        .notif-header h4 {
            margin: 0;
            color: var(--primary);
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .notif-body {
            color: #ddd;
            font-size: 14px;
            margin-bottom: 15px;
        }

        .notif-footer {
            display: flex;
            gap: 10px;
        }

        .notif-btn {
            flex: 1;
            padding: 8px;
            text-align: center;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }

        .notif-btn-primary { background: var(--primary); color: #000; }
        .notif-btn-secondary { background: rgba(255,255,255,0.1); color: #fff; }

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
            outline: none;
        }

        .search-box input:focus {
            width: 220px;
            background: rgba(255, 255, 255, 0.12);
            border-color: var(--primary);
        }

        .search-box svg {
            position: absolute;
            left: 14px;
            width: 16px;
            height: 16px;
            color: var(--muted);
            pointer-events: none;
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

        .mobile-menu a,
        .mobile-menu form button {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 24px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--muted);
            background: none;
            border: none;
            cursor: pointer;
            padding: 0;
        }

        .mobile-menu a.is-active,
        .mobile-menu a:hover,
        .mobile-menu form button:hover {
            color: var(--primary);
        }

        .mobile-menu .logout-btn {
            color: #ff4d4f;
        }

        .section-head {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 24px;
        }

        .section-head h3 {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 32px;
            color: #fff;
            margin: 0;
        }

        .section-head p {
            color: var(--muted);
            margin: 6px 0 0;
        }

        .content-wrap {
            display: grid;
            gap: 24px;
            min-width: 0;
        }

        .content-wrap > * {
            min-width: 0;
            max-width: 100%;
        }

        .table-card, .page-panel, .stat-card {
            background: var(--panel-solid);
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 24px;
            box-shadow: var(--shadow);
        }

        .table-card {
            width: 100%;
            overflow-x: auto;
        }

        table,
        .table {
            width: 100%;
            border-collapse: collapse;
        }

        table th {
            background: rgba(255,255,255,0.03);
            color: var(--muted);
            text-align: left;
            vertical-align: middle;
            font-size: 15px;
            font-weight: 700;
            padding: 14px 16px;
            border-bottom: 1px solid var(--line);
            white-space: nowrap;
        }

        table td {
            color: #ccc;
            text-align: left;
            vertical-align: middle;
            padding: 14px 16px;
            border-bottom: 1px solid var(--line);
        }

        .table-card table th:first-child,
        .table-card table td:first-child {
            padding-left: 20px;
        }

        .table-card table th:last-child,
        .table-card table td:last-child {
            padding-right: 20px;
        }

        div.pagination {
            margin-top: 20px;
        }

        ul.pagination {
            list-style: none;
            margin: 0 auto;
            padding: 0;
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            align-items: center;
            justify-content: center;
            width: fit-content;
        }

        ul.pagination li {
            list-style: none;
            margin: 0;
            padding: 0;
        }

        ul.pagination li > a,
        ul.pagination li > span {
            min-width: 38px;
            height: 38px;
            padding: 0 12px;
            border-radius: 999px;
            border: 1px solid var(--line);
            color: #ddd;
            background: rgba(255, 255, 255, 0.03);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            font-weight: 600;
            line-height: 1;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        ul.pagination li > a:hover {
            border-color: var(--primary);
            background: rgba(212, 166, 63, 0.14);
            color: #fff;
        }

        ul.pagination li.active > span {
            border-color: var(--primary);
            background: var(--primary);
            color: #111;
            font-weight: 700;
        }

        ul.pagination li.disabled > span {
            color: var(--muted);
            background: rgba(255, 255, 255, 0.02);
            opacity: 0.7;
            cursor: not-allowed;
        }

        .form-group label,
        .admin-form label {
            display: block;
            color: #ececec;
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            margin-bottom: 8px;
        }

        .admin-form {
            width: 100%;
        }

        .admin-form .form-grid,
        .admin-form .admin-form-columns {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px 20px;
        }

        .admin-form .form-group {
            min-width: 0;
            margin-bottom: 0;
        }

        .admin-form .form-span-2 {
            grid-column: 1 / -1;
        }

        .form-group input,
        .form-group select,
        .form-group textarea,
        .admin-form input,
        .admin-form select,
        .admin-form textarea {
            width: 100%;
            min-height: 44px;
            padding: 10px 14px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--line);
            color: #fff;
            transition: border-color 0.2s ease, background 0.2s ease, box-shadow 0.2s ease;
        }

        .form-group textarea,
        .admin-form textarea {
            min-height: 110px;
            resize: vertical;
        }

        .form-group input::placeholder,
        .form-group textarea::placeholder,
        .admin-form input::placeholder,
        .admin-form textarea::placeholder {
            color: #8f8f8f;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus,
        .admin-form input:focus,
        .admin-form select:focus,
        .admin-form textarea:focus {
            border-color: var(--primary);
            background: rgba(255, 255, 255, 0.08);
            box-shadow: 0 0 0 3px rgba(212, 166, 63, 0.2);
            outline: none;
        }

        /* Ensure option text in native dropdown lists stays readable when expanded. */
        .form-group select option,
        .admin-form select option,
        .form-group select optgroup,
        .admin-form select optgroup {
            color: #111 !important;
            background: #fff !important;
        }

        .form-group select option:checked,
        .admin-form select option:checked {
            color: #111 !important;
            background: #f6ddb0 !important;
            font-weight: 700;
        }

        .admin-form input[type="file"] {
            padding: 8px;
            line-height: 1.3;
        }

        .admin-form input[type="file"]::file-selector-button {
            border: 1px solid rgba(212, 166, 63, 0.45);
            border-radius: 8px;
            background: rgba(212, 166, 63, 0.12);
            color: #f2cf82;
            font-weight: 700;
            padding: 8px 14px;
            margin-right: 10px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .admin-form input[type="file"]::file-selector-button:hover {
            background: rgba(212, 166, 63, 0.22);
            border-color: rgba(212, 166, 63, 0.75);
            color: #fff;
        }

        .admin-form .summary-actions {
            margin-top: 16px;
        }

        @media (max-width: 900px) {
            .admin-form .form-grid,
            .admin-form .admin-form-columns {
                grid-template-columns: 1fr;
                gap: 14px;
            }

            .admin-form .form-span-2 {
                grid-column: 1;
            }
        }

        .btn, .btn-primary {
            background: var(--primary);
            color: #000;
            border: none;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            border-radius: 4px;
            padding: 10px 20px;
            height: auto;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn:hover, .btn-primary:hover {
            background: #fff;
            color: #000;
            transform: translateY(-2px);
        }

        .ghost-btn {
            background: transparent;
            color: var(--primary);
            border: 1px solid var(--primary);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            border-radius: 4px;
            padding: 10px 20px;
            height: auto;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .ghost-btn:hover {
            background: var(--primary);
            color: #000;
            transform: translateY(-2px);
        }

        .nav-icon-link {
            color: var(--muted);
            display: flex;
            align-items: center;
            position: relative;
            transition: all 0.3s ease;
            cursor: pointer;
            padding: 0;
            background: none;
            border: none;
        }

        .nav-icon-link:hover {
            color: #fff;
            transform: translateY(-2px);
        }

        .nav-icon-link svg {
            width: 20px;
            height: 20px;
        }

        .account-toggle {
            width: 38px;
            height: 38px;
            justify-content: center;
            border-radius: 999px;
        }

        .account-toggle svg {
            width: 22px;
            height: 22px;
            stroke: currentColor;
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

        .btn-login {
            color: #fff;
        }

        .btn-register {
            background: #fff;
            color: #000;
        }

        .btn-register:hover {
            background: var(--primary);
            color: #fff;
        }

        .guest-auth-links {
            display: flex;
            gap: 20px;
            align-items: center;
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
            box-shadow: 0 15px 50px rgba(0,0,0,0.8);
            display: none;
            flex-direction: column;
            min-width: 200px;
            padding: 10px 0;
            z-index: 1000;
            margin-top: 15px;
            border-radius: 4px;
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

        .account-dropdown.show,
        .account-menu.is-open .account-dropdown {
            display: flex;
        }

        .account-dropdown a, .account-dropdown form {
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
            background: none;
            border: none;
            padding: 12px 20px;
            width: 100%;
            text-align: left;
            font-weight: 600;
            cursor: pointer;
            display: block;
            transition: all 0.2s;
        }

        .account-dropdown .logout-btn:hover {
            background: rgba(255, 77, 79, 0.1);
            color: #ff4d4f;
        }

        .flash-banner.is-success { background: rgba(40, 167, 69, 0.2); color: #28a745; border-color: #28a745; }
        .flash-banner.is-error { background: rgba(220, 53, 69, 0.2); color: #dc3545; border-color: #dc3545; }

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

        /* Footer */
        footer {
            padding: 80px 60px;
            border-top: 1px solid var(--line);
            text-align: center;
            background: #000;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            gap: 60px;
            max-width: 1200px;
            margin: 0 auto;
            text-align: left;
            padding: 0 20px;
        }

        .footer-brand h3 {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 24px;
            color: var(--primary);
            margin-bottom: 20px;
        }

        .footer-brand h3 span {
            color: #fff;
        }

        .footer-brand p {
            color: var(--muted);
            line-height: 1.8;
            font-size: 14px;
        }

        .footer-title {
            font-family: 'Space Grotesk', sans-serif;
            color: #fff;
            margin-bottom: 25px;
            text-transform: uppercase;
            font-size: 16px;
            letter-spacing: 0.1em;
        }

        .contact-list {
            list-style: none;
            padding: 0;
            color: var(--muted);
            font-size: 14px;
            line-height: 2.2;
        }

        .contact-item {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .contact-icon {
            width: 16px;
            height: 16px;
            color: var(--primary);
        }

        .social-list {
            display: flex;
            gap: 15px;
            margin-bottom: 30px;
        }

        .social-link {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #333;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            transition: all 0.3s;
        }

        .social-link:hover {
            transform: translateY(-3px);
            color: #fff;
        }

        .social-link svg {
            width: 18px;
            height: 18px;
        }

        .footer-links-column {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .footer-links-column a {
            color: var(--muted);
            font-size: 13px;
            text-decoration: none;
            transition: color 0.3s;
        }

        .footer-links-column a:hover {
            color: var(--primary);
        }

        .footer-bottom {
            margin-top: 60px;
            padding-top: 30px;
            border-top: 1px solid var(--line);
            color: var(--muted);
            font-size: 12px;
            text-align: center;
        }

        @media (max-width: 992px) {
            .footer-grid {
                grid-template-columns: 1fr 1fr;
            }

            .nav-links {
                display: none;
            }

            .mobile-toggle {
                display: flex;
            }

            .header-fixed.is-scrolled .navbar, body:not(.is-home) .navbar { padding: 15px 25px; }
            .navbar { padding: 20px 25px; }

            .search-box input {
                width: 40px;
                padding-left: 35px;
            }

            .search-box input:focus {
                width: 140px;
            }

            .guest-auth-links {
                display: none;
            }
        }

        @media (max-width: 768px) {
            .footer-grid {
                grid-template-columns: 1fr;
                gap: 40px;
            }

            .navbar {
                padding: 20px 25px;
            }

            .header-fixed.is-scrolled .navbar {
                padding: 15px 25px;
            }

            .mobile-menu a,
            .mobile-menu form button {
                font-size: 24px;
            }
        }

        @media (max-width: 480px) {
            .brand-copy h1 { font-size: 16px; }
            .search-box { display: none; }
            .nav-actions { gap: 15px; }
        }
        .section {
            margin-top: 100px; /* Offset for fixed header */
            width: min(1500px, calc(100% - 80px));
            margin-left: auto;
            margin-right: auto;
            padding: 20px 0 60px;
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

    if ($isLoggedIn && \Illuminate\Support\Facades\Route::has('profile')) {
        $accountProfileHref = route('profile');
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

<div class="header-fixed">
    <header class="navbar">
        <a href="{{ route('dashboard') }}" class="brand">
            <svg class="brand-logo" viewBox="0 0 24 24" fill="currentColor">
                <path d="M12,2C6.47,2,2,6.47,2,12s4.47,10,10,10s10-4.47,10-10S17.53,2,12,2z M12,20c-4.41,0-8-3.59-8-8s3.59-8,8-8s8,3.59,8,8 S16.41,20,12,20z M12.5,7H11v6l5.2,3.1l0.8-1.2L12.5,12.5V7z"/>
            </svg>
            <div class="brand-copy">
                <h1>WATCH STORE</h1>
            </div>
        </a>

        @if ($isLoggedIn)
            <nav class="nav-links">
                @foreach ($navItems as $item)
                    <div class="nav-item-wrapper">
                        <a href="{{ $item['href'] }}" class="{{ $item['active'] ? 'is-active' : '' }}">{{ $item['label'] }}</a>
                        @if ($isAdmin && $item['label'] === 'Đơn hàng')
                            <span class="order-badge" id="adminOrderBadge">0</span>
                        @endif
                    </div>
                @endforeach
            </nav>
        @endif

        <div class="nav-actions">
            <form class="search-box" method="get" action="{{ route('products.index') }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="7"></circle>
                    <path d="M20 20l-3.5-3.5"></path>
                </svg>
                <input type="search" name="q" value="{{ request('q', request('search')) }}" placeholder="Tìm kiếm...">
            </form>

            @if ($isLoggedIn)
                <div class="nav-icons-wrap">
                    <div class="account-menu">
                        <button class="nav-icon-link account-toggle" id="accountToggle" type="button" aria-label="Tài khoản" aria-expanded="false">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="8" r="4"></circle>
                                <path d="M4 21c1.8-4 5.2-6 8-6s6.2 2 8 6"></path>
                            </svg>
                        </button>

                        <div class="account-dropdown" id="accountDropdown">
                            <a href="{{ $isAdmin ? $adminUsersHref : $accountProfileHref }}">{{ $isAdmin ? 'Quản lý người dùng' : 'Trang cá nhân' }}</a>
                            @if ($isAdmin)
                                <a href="{{ $adminReviewsHref }}">Quản lý đánh giá</a>
                                <a href="{{ $adminReportsHref }}">Thống kê và báo cáo</a>
                                <div class="divider"></div>
                                <a href="{{ $accountProfileHref }}">Trang cá nhân</a>
                            @endif
                            @unless($isAdmin)
                                <a href="{{ route('orders.index') }}">Đơn hàng của tôi</a>
                            @endunless
                            <div class="divider"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="logout-btn" type="submit">Đăng xuất</button>
                            </form>
                        </div>
                    </div>
                </div>
            @else
                <nav class="guest-auth-links">
                    <a href="{{ route('login') }}" class="btn-auth btn-login {{ request()->routeIs('login') ? 'is-active' : '' }}">Đăng nhập</a>
                    <a href="{{ route('register') }}" class="btn-auth btn-register {{ request()->routeIs('register') ? 'is-active' : '' }}">Đăng ký</a>
                </nav>
            @endif

            <button class="mobile-toggle" id="mobileToggle" type="button" aria-label="Mở menu điều hướng">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </header>
</div>

<div class="mobile-menu" id="mobileMenu">
    @foreach ($navItems as $item)
        <a href="{{ $item['href'] }}" class="{{ $item['active'] ? 'is-active' : '' }}">{{ $item['label'] }}</a>
    @endforeach

    @if ($isLoggedIn)
        <div style="width: 40px; height: 1px; background: var(--line); margin: 10px 0;"></div>
        <a href="{{ $isAdmin ? $adminUsersHref : $accountProfileHref }}">{{ $isAdmin ? 'Quản lý người dùng' : 'Trang cá nhân' }}</a>
        @if ($isAdmin)
            <a href="{{ $adminReviewsHref }}">Quản lý đánh giá</a>
            <a href="{{ $adminReportsHref }}">Thống kê và báo cáo</a>
            <a href="{{ $accountProfileHref }}">Trang cá nhân</a>
        @else
            <a href="{{ route('orders.index') }}">Đơn hàng của tôi</a>
        @endif
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="logout-btn" type="submit">Đăng xuất</button>
        </form>
    @else
        <div style="width: 40px; height: 1px; background: var(--line); margin: 10px 0;"></div>
        <a href="{{ route('login') }}">Đăng nhập</a>
        <a href="{{ route('register') }}">Đăng ký</a>
    @endif
</div>

    <section class="section">
        @if (session('success'))
            <div class="flash-banner is-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="flash-banner is-error">{{ session('error') }}</div>
        @endif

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

<!-- Lightbox Markup -->
<div class="admin-lightbox" id="adminLightbox">
    <div class="admin-lightbox-content">
        <div class="admin-lightbox-close" id="closeLightbox">&times;</div>
        <img src="" alt="Enlarged Image" id="lightboxImg">
    </div>
</div>

@include('partials.ai-chatbot')

@if ($isAdmin)
    <div id="admin-notification-popup">
        <div class="notif-header">
            <h4 id="admin-notif-title">Thông báo mới</h4>
            <button onclick="closeAdminNotif()" style="background:none; border:none; color:var(--muted); cursor:pointer; font-size:20px;">&times;</button>
        </div>
        <div class="notif-body" id="admin-notif-body">
            Bạn có <strong id="notif-order-count">0</strong> đơn hàng mới đang chờ xử lý.
        </div>
        <div class="notif-footer">
            <a href="{{ route('orders.index') }}" id="admin-notif-link" class="notif-btn notif-btn-primary">Xem ngay</a>
            <div class="notif-btn notif-btn-secondary" onclick="closeAdminNotif()">Bỏ qua</div>
        </div>
    </div>

    <script>
        let lastPendingCount = 0;
        let isFirstCheck = true;
        let adminNotifQueue = [];
        let isAdminNotifShowing = false;

        function checkNewOrders() {
            // Check pending count for badge
            fetch('{{ route('orders.pending-count') }}')
                .then(response => response.json())
                .then(data => {
                    const badge = document.getElementById('adminOrderBadge');
                    const count = data.count;

                    if (badge) {
                        badge.innerText = count;
                        badge.style.display = count > 0 ? 'block' : 'none';
                    }

                    if (!isFirstCheck && count > lastPendingCount) {
                        // For the general "new order" count, we only show it if there isn't more specific notification coming from the DB
                        // But since we are adding persistent notifications now, we should poll them too.
                    }

                    lastPendingCount = count;
                    isFirstCheck = false;
                })
                .catch(err => console.error('Error fetching order count:', err));

            // Poll for persistent notifications (like cancellations)
            fetch('{{ route('notifications.latest') }}')
                .then(response => response.json())
                .then(data => {
                    if (data.notifications && data.notifications.length > 0) {
                        adminNotifQueue.push(...data.notifications);
                        showNextAdminNotif();
                    }
                })
                .catch(err => console.error('Admin notification poll error:', err));
        }

        function showNextAdminNotif() {
            if (adminNotifQueue.length === 0 || isAdminNotifShowing) return;

            isAdminNotifShowing = true;
            const notif = adminNotifQueue.shift();

            const popup = document.getElementById('admin-notification-popup');
            const titleEl = document.getElementById('admin-notif-title');
            const bodyEl = document.getElementById('admin-notif-body');
            const linkEl = document.getElementById('admin-notif-link');

            if (popup && titleEl && bodyEl && linkEl) {
                titleEl.innerText = notif.title;
                bodyEl.innerText = notif.message;
                linkEl.href = notif.link || '{{ route('orders.index') }}';

                popup.style.display = 'block';

                // Mark as read
                fetch(`/notifications/${notif.id}/read`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                });

                // Auto hide after 10 seconds
                setTimeout(() => {
                    closeAdminNotif();
                }, 10000);
            }
        }

        function closeAdminNotif() {
            const popup = document.getElementById('admin-notification-popup');
            if (popup) popup.style.display = 'none';
            isAdminNotifShowing = false;
            setTimeout(showNextAdminNotif, 500);
        }

        // Check every 5 seconds for high sensitivity
        if ({{ $isAdmin ? 'true' : 'false' }}) {
            checkNewOrders();
            setInterval(checkNewOrders, 5000);
        }
    </script>
@endif

@if ($isAdmin)
    @include('partials.site-footer')
@endif

<script>
    const navbar = document.querySelector('.header-fixed');
    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
            navbar.classList.add('is-scrolled');
        } else {
            navbar.classList.remove('is-scrolled');
        }
    }, { passive: true });

    document.addEventListener('DOMContentLoaded', function() {
        const lightbox = document.getElementById('adminLightbox');
        const lightboxImg = document.getElementById('lightboxImg');
        const closeBtn = document.getElementById('closeLightbox');
        const accountToggle = document.getElementById('accountToggle');
        const accountDropdown = document.getElementById('accountDropdown');
        const mobileToggle = document.getElementById('mobileToggle');
        const mobileMenu = document.getElementById('mobileMenu');

        if (accountToggle && accountDropdown) {
            accountToggle.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();

                const isShown = accountDropdown.classList.toggle('show');
                accountToggle.setAttribute('aria-expanded', isShown ? 'true' : 'false');

                if (mobileMenu && mobileMenu.classList.contains('active')) {
                    mobileMenu.classList.remove('active');
                    mobileToggle?.classList.remove('active');
                }
            });
        }

        if (mobileToggle && mobileMenu) {
            mobileToggle.addEventListener('click', function() {
                const isActive = mobileMenu.classList.toggle('active');
                mobileToggle.classList.toggle('active', isActive);

                if (accountDropdown && accountDropdown.classList.contains('show')) {
                    accountDropdown.classList.remove('show');
                    accountToggle?.setAttribute('aria-expanded', 'false');
                }
            });

            mobileMenu.querySelectorAll('a, form button').forEach(menuControl => {
                menuControl.addEventListener('click', () => {
                    mobileToggle.classList.remove('active');
                    mobileMenu.classList.remove('active');
                });
            });
        }

        // Tìm tất cả ảnh trong bảng hoặc form admin
        document.querySelectorAll('.table-card img, .form-group img, .page-panel img').forEach(img => {
            img.addEventListener('click', function() {
                if (!lightbox || !lightboxImg) {
                    return;
                }

                lightboxImg.src = this.src;
                lightbox.classList.add('is-active');
                document.body.style.overflow = 'hidden'; // Chống cuộn trang khi đang xem ảnh
            });
        });

        function hideLightbox() {
            if (!lightbox) {
                return;
            }

            lightbox.classList.remove('is-active');
            document.body.style.overflow = '';
        }

        if (closeBtn) {
            closeBtn.addEventListener('click', hideLightbox);
        }

        if (lightbox) {
            lightbox.addEventListener('click', function(e) {
                if (e.target === lightbox) {
                    hideLightbox();
                }
            });
        }

        document.addEventListener('click', function(e) {
            if (accountToggle && accountDropdown && !accountToggle.contains(e.target) && !accountDropdown.contains(e.target)) {
                accountDropdown.classList.remove('show');
                accountToggle.setAttribute('aria-expanded', 'false');
            }

            if (mobileToggle && mobileMenu && !mobileToggle.contains(e.target) && !mobileMenu.contains(e.target)) {
                mobileToggle.classList.remove('active');
                mobileMenu.classList.remove('active');
            }
        });

        // Đóng bằng phím ESC
        document.addEventListener('keydown', function(e) {
            if (e.key !== 'Escape') {
                return;
            }

            hideLightbox();

            if (accountDropdown) {
                accountDropdown.classList.remove('show');
            }

            if (accountToggle) {
                accountToggle.setAttribute('aria-expanded', 'false');
            }

            if (mobileToggle && mobileMenu) {
                mobileToggle.classList.remove('active');
                mobileMenu.classList.remove('active');
            }
        });
    });
</script>

<script src="{{ asset('assets/js/render.js') }}" defer></script>
</body>
</html>
