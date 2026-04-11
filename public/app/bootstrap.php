<?php

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$projectRoot = dirname(__DIR__, 2);
$path = trim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/', '/');
$segments = $path === '' ? [] : explode('/', $path);
$section = $segments[0] ?? 'dashboard';
$productSlug = $section === 'product' ? trim((string) ($segments[1] ?? '')) : '';
$isLoggedIn = !empty($_SESSION['user']) || !empty($_SESSION['auth_user']);
$loginUrl = '/login';
$registerUrl = '/register';
$currentUser = $_SESSION['auth_user'] ?? $_SESSION['user'] ?? null;
$currentRole = normalizeCodeValue((string) ($currentUser['role'] ?? ''));
$isAdmin = $isLoggedIn && isAdminRoleValue($currentRole);
$cartOwnerKey = '';

if ($isLoggedIn && !$isAdmin) {
    $resolvedRole = resolveUserRoleFromDatabase($projectRoot, is_array($currentUser) ? $currentUser : null);

    if ($resolvedRole !== null && $resolvedRole !== '') {
        $currentRole = normalizeCodeValue($resolvedRole);
        $isAdmin = isAdminRoleValue($currentRole);

        if (is_array($currentUser)) {
            $currentUser['role'] = $resolvedRole;
            if (isset($_SESSION['auth_user']) && is_array($_SESSION['auth_user'])) {
                $_SESSION['auth_user']['role'] = $resolvedRole;
            }
            if (isset($_SESSION['user']) && is_array($_SESSION['user'])) {
                $_SESSION['user']['role'] = $resolvedRole;
            }
        }
    }
}

if ($isLoggedIn && is_array($currentUser)) {
    $userId = (int) ($currentUser['id'] ?? 0);
    if ($userId > 0) {
        $cartOwnerKey = 'user-' . $userId;
    } else {
        $identifier = trim((string) ($currentUser['username'] ?? $currentUser['email'] ?? ''));
        if ($identifier !== '') {
            $cartOwnerKey = 'user-' . md5(lowerCaseSafe($identifier));
        }
    }
}
$searchQuery = trim((string) ($_GET['q'] ?? ''));
$normalizedSearchNeedle = normalizeSearchText($searchQuery);
$hasSearchQuery = $normalizedSearchNeedle !== '';

$allowedSections = [
    'dashboard',
    'products',
    'product',
    'categories',
    'orders',
    'brands',
    'cart',
    'checkout',
    'profile',
    'login',
    'register',
    'logout',
    'admin-products',
    'admin-orders',
    'admin-brands',
    'admin-users',
];
if (!in_array($section, $allowedSections, true)) {
    $section = 'dashboard';
}

$navItems = $isAdmin
    ? [
        ['label' => 'Trang chủ', 'href' => '/', 'key' => 'dashboard'],
        ['label' => 'Sản phẩm', 'href' => '/admin-products', 'key' => 'admin-products'],
        ['label' => 'Đơn hàng', 'href' => '/admin-orders', 'key' => 'admin-orders'],
        ['label' => 'Thương hiệu', 'href' => '/admin-brands', 'key' => 'admin-brands'],
        ['label' => 'Người dùng', 'href' => '/admin-users', 'key' => 'admin-users'],
    ]
    : [
        ['label' => 'Trang chủ', 'href' => '/', 'key' => 'dashboard'],
        ['label' => 'Sản phẩm', 'href' => '/products', 'key' => 'products'],
        ['label' => 'Danh mục', 'href' => '/categories', 'key' => 'categories'],
        ['label' => 'Thương hiệu', 'href' => '/brands', 'key' => 'brands'],
        ['label' => 'Đơn hàng', 'href' => '/orders', 'key' => 'orders'],
    ];

$stats = [
    ['label' => 'Sản phẩm đang bán', 'value' => '128', 'note' => '24 mẫu mới trong tháng'],
    ['label' => 'Đơn hàng hôm nay', 'value' => '36', 'note' => 'Tỷ lệ hoàn tất 98%'],
    ['label' => 'Doanh thu', 'value' => '284,5 triệu', 'note' => 'Tăng 12% so với tuần trước'],
    ['label' => 'Danh mục', 'value' => '8', 'note' => 'Cập nhật theo bộ sưu tập'],
];

$featuredProducts = [
    [
        'name' => 'Rolex Oyster Perpetual',
        'category' => 'Luxury',
        'price' => '145.000.000 đ',
        'status' => 'Bán chạy',
        'accent' => 'accent-gold',
    ],
    [
        'name' => 'Seiko Presage',
        'category' => 'Classic',
        'price' => '12.900.000 đ',
        'status' => 'Mới về',
        'accent' => 'accent-blue',
    ],
    [
        'name' => 'Casio Edifice',
        'category' => 'Sport',
        'price' => '4.250.000 đ',
        'status' => 'Bán chạy',
        'accent' => 'accent-emerald',
    ],
    [
        'name' => 'Tissot PRX',
        'category' => 'Modern',
        'price' => '18.600.000 đ',
        'status' => 'Còn hàng',
        'accent' => 'accent-coral',
    ],
];

$recentOrders = [];

$categoryNotes = [
    ['title' => 'Luxury', 'text' => 'Phân khúc cao cấp, trưng bày nổi bật.'],
    ['title' => 'Classic', 'text' => 'Thiết kế cổ điển, ưu tiên lịch lãm.'],
    ['title' => 'Sport', 'text' => 'Đồng hồ bền bỉ cho nhịp sống năng động.'],
];

$userCategories = array_map(
    static function (array $item): array {
        return [
            'name' => (string) ($item['title'] ?? 'Danh mục'),
            'description' => (string) ($item['text'] ?? 'Danh mục đồng hồ chính hãng.'),
            'status_label' => 'Đang bán',
            'product_count' => 0,
        ];
    },
    $categoryNotes
);

$heroBanners = [
    ['src' => '/images/banner1.jpg', 'alt' => 'Banner đồng hồ nam thời trang'],
    ['src' => '/images/banner2.jpg', 'alt' => 'Banner đồng hồ nam hiện đại'],
    ['src' => '/images/banner3.jpg', 'alt' => 'Banner đồng hồ cao cấp'],
];

$fallbackProducts = [
    [
        'slug' => 'rolex-oyster-perpetual',
        'name' => 'Rolex Oyster Perpetual',
        'category' => 'Luxury',
        'price' => 145000000,
        'status' => 'Bán chạy',
        'accent' => 'accent-gold',
        'stock' => 8,
        'description' => 'Thiết kế kinh điển, bộ máy automatic chính xác, vỏ thép 904L cao cấp và chống nước tốt.',
    ],
    [
        'slug' => 'seiko-presage',
        'name' => 'Seiko Presage',
        'category' => 'Classic',
        'price' => 12900000,
        'status' => 'Mới về',
        'accent' => 'accent-blue',
        'stock' => 14,
        'description' => 'Mặt số tinh xảo lấy cảm hứng thủ công Nhật Bản, phù hợp công việc và sự kiện trang trọng.',
    ],
    [
        'slug' => 'casio-edifice',
        'name' => 'Casio Edifice',
        'category' => 'Sport',
        'price' => 4250000,
        'status' => 'Bán chạy',
        'accent' => 'accent-emerald',
        'stock' => 22,
        'description' => 'Phong cách thể thao hiện đại, bền bỉ, dễ phối đồ và phù hợp người dùng năng động.',
    ],
    [
        'slug' => 'tissot-prx',
        'name' => 'Tissot PRX',
        'category' => 'Modern',
        'price' => 18600000,
        'status' => 'Còn hàng',
        'accent' => 'accent-coral',
        'stock' => 11,
        'description' => 'Thiết kế integrated bracelet mang hơi thở thập niên 70, bộ máy Powermatic vận hành ổn định.',
    ],
    [
        'slug' => 'citizen-tsuyosa',
        'name' => 'Citizen Tsuyosa',
        'category' => 'Modern',
        'price' => 8900000,
        'status' => 'Mới về',
        'accent' => 'accent-blue',
        'stock' => 17,
        'description' => 'Màu sắc trẻ trung, mặt số nổi bật, kính sapphire và máy automatic đáng tin cậy.',
    ],
    [
        'slug' => 'orient-bambino',
        'name' => 'Orient Bambino',
        'category' => 'Classic',
        'price' => 6900000,
        'status' => 'Còn hàng',
        'accent' => 'accent-emerald',
        'stock' => 19,
        'description' => 'Dáng dress watch thanh lịch với mặt kính cong, phù hợp phong cách cổ điển tinh tế.',
    ],
    [
        'slug' => 'g-shock-ga-2100',
        'name' => 'G-Shock GA-2100',
        'category' => 'Sport',
        'price' => 3500000,
        'status' => 'Bán chạy',
        'accent' => 'accent-coral',
        'stock' => 28,
        'description' => 'Kết cấu Carbon Core Guard siêu bền, chống sốc tốt, phù hợp hoạt động ngoài trời.',
    ],
    [
        'slug' => 'longines-spirit',
        'name' => 'Longines Spirit',
        'category' => 'Luxury',
        'price' => 52000000,
        'status' => 'Còn hàng',
        'accent' => 'accent-gold',
        'stock' => 7,
        'description' => 'Phong cách phi công cổ điển kết hợp hoàn thiện cao cấp và bộ máy chuẩn chronometer.',
    ],
];

$allProducts = $fallbackProducts;
$dbProducts = fetchDatabaseProducts($projectRoot);

if (!empty($dbProducts)) {
    $accentPalette = ['accent-gold', 'accent-blue', 'accent-emerald', 'accent-coral'];
    $allProducts = [];

    foreach ($dbProducts as $index => $productRow) {
        $name = trim((string) ($productRow['name'] ?? 'Sản phẩm'));
        $slug = trim((string) ($productRow['slug'] ?? ''));
        $stock = (int) ($productRow['stock'] ?? 0);
        $rawStatus = strtolower(trim((string) ($productRow['status'] ?? '')));
        $description = trim((string) ($productRow['description'] ?? ''));
        $category = trim((string) ($productRow['category_name'] ?? ''));
        $image = trim((string) ($productRow['image'] ?? ''));

        if ($slug === '') {
            $slug = strtolower(trim((string) preg_replace('/[^a-zA-Z0-9]+/', '-', $name), '-'));
            if ($slug === '') {
                $slug = 'product-' . ((int) ($productRow['id'] ?? ($index + 1)));
            }
        }

        if ($description === '') {
            $description = 'Sản phẩm chính hãng, thông tin chi tiết đang được cập nhật.';
        }

        if ($image !== '' && !preg_match('/^https?:\/\//i', $image) && !str_starts_with($image, '/')) {
            $image = '/storage/' . ltrim($image, '/');
        }

        if ($category === '') {
            $category = 'Chưa phân loại';
        }

        if ($stock <= 0) {
            $displayStatus = 'Hết hàng';
        } elseif (in_array($rawStatus, ['', 'published', 'active'], true)) {
            $displayStatus = $stock < 5 ? 'Sắp hết' : 'Đang bán';
        } else {
            $displayStatus = translateProductStatus($rawStatus);
        }

        $allProducts[] = [
            'id' => (int) ($productRow['id'] ?? 0),
            'slug' => $slug,
            'name' => $name,
            'category' => $category,
            'price' => (float) ($productRow['price'] ?? 0),
            'status' => $displayStatus,
            'accent' => $accentPalette[$index % count($accentPalette)],
            'stock' => $stock,
            'description' => $description,
            'image' => $image,
        ];
    }
}

$filteredProducts = $allProducts;
if ($hasSearchQuery) {
    $filteredProducts = array_values(array_filter(
        $allProducts,
        static fn (array $product): bool => productMatchesSearch($product, $normalizedSearchNeedle)
    ));
}

$dashboardProducts = array_slice($filteredProducts, 0, 4);
$searchResultCount = count($filteredProducts);

$productsBySlug = [];
foreach ($allProducts as $productItem) {
    $productsBySlug[$productItem['slug']] = $productItem;
}

$currentProduct = null;
if ($section === 'product') {
    $currentProduct = $productsBySlug[$productSlug] ?? null;

    if ($currentProduct === null) {
        $section = 'products';
    }
}

$brandHighlights = [
    ['name' => 'Rolex', 'country' => 'Thụy Sĩ', 'line' => 'Luxury & Heritage', 'note' => 'Bền bỉ, giữ giá tốt và nhận diện cao.'],
    ['name' => 'Tissot', 'country' => 'Thụy Sĩ', 'line' => 'Classic & Everyday', 'note' => 'Thiết kế thanh lịch, hợp tầm giá trung cao.'],
    ['name' => 'Seiko', 'country' => 'Nhật Bản', 'line' => 'Presage & Prospex', 'note' => 'Máy ổn định, chất lượng hoàn thiện tốt.'],
    ['name' => 'Casio', 'country' => 'Nhật Bản', 'line' => 'G-Shock & Edifice', 'note' => 'Độ bền cao, phong cách thể thao hiện đại.'],
];

$cartItems = [];

if (!isset($_SESSION['cart_by_user']) || !is_array($_SESSION['cart_by_user'])) {
    $_SESSION['cart_by_user'] = [];
}

if ($cartOwnerKey !== '') {
    $cartData = $_SESSION['cart_by_user'][$cartOwnerKey] ?? [];
    if (!is_array($cartData)) {
        $cartData = [];
    }

    foreach ($cartData as $slug => $quantity) {
        $slug = (string) $slug;
        $quantity = max(0, (int) $quantity);
        if ($quantity <= 0 || !isset($productsBySlug[$slug])) {
            continue;
        }

        $product = $productsBySlug[$slug];
        $cartItems[] = [
            'slug' => $slug,
            'name' => (string) ($product['name'] ?? 'Sản phẩm'),
            'image' => (string) ($product['image'] ?? ''),
            'quantity' => $quantity,
            'unit_price' => (float) ($product['price'] ?? 0),
        ];
    }
}

$cartSubtotal = array_reduce($cartItems, static function ($carry, $item) {
    return $carry + ($item['quantity'] * $item['unit_price']);
}, 0);
$cartShippingFee = $cartSubtotal > 0 ? 50000 : 0;
$cartTotal = $cartSubtotal + $cartShippingFee;

$currentYear = date('Y');

function renderAuthInput(string $label, string $name, string $placeholder, string $type = 'text', bool $showToggle = false): string
{
    $fieldId = 'field-' . $name;
    $toggleButton = $showToggle
        ? <<<HTML
<button class="toggle-password" type="button" data-toggle-password aria-label="Hiện hoặc ẩn mật khẩu">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M1.5 12s3.5-7 10.5-7 10.5 7 10.5 7-3.5 7-10.5 7S1.5 12 1.5 12Z"></path>
        <circle cx="12" cy="12" r="3"></circle>
    </svg>
</button>
HTML
        : '';

    $inputClass = $showToggle ? 'auth-input has-toggle' : 'auth-input';

    return <<<HTML
<div class="auth-field">
    <label for="{$fieldId}">{$label}</label>
    <div class="auth-input-shell">
        <input id="{$fieldId}" class="{$inputClass}" type="{$type}" name="{$name}" placeholder="{$placeholder}" autocomplete="off" required>
        {$toggleButton}
    </div>
</div>
HTML;
}

function renderAuthPage(string $mode, ?string $errorMessage = null): void
{
    $isLogin = $mode === 'login';
    $pageTitle = $isLogin ? 'Đăng Nhập' : 'Đăng Ký';
    $pageSubtitle = $isLogin ? 'Đăng Nhập Vào Hệ Thống' : 'Tạo Tài Khoản Mới';
    $buttonText = $isLogin ? 'Đăng Nhập' : 'Xác Nhận';
    $footerLabel = $isLogin ? 'BẠN CHƯA CÓ TÀI KHOẢN?' : 'ĐÃ CÓ TÀI KHOẢN?';
    $footerLinkText = $isLogin ? 'ĐĂNG KÝ NGAY' : 'ĐĂNG NHẬP';
    $footerLinkHref = $isLogin ? '/register' : '/login';
    $homeHint = $isLogin ? 'Xem không có tài khoản? Ấn vào để về trang chủ' : 'Nhấn để quay lại trang chủ sau khi hoàn tất';
    $formAction = '/' . $mode;

    $fieldsHtml = $isLogin
        ? renderAuthInput('Tài Khoản', 'username', 'Nhập Tên Tài Khoản')
            . renderAuthInput('Mật Khẩu', 'password', 'Nhập Mật Khẩu Của Bạn', 'password', true)
            . <<<HTML
<div class="auth-row">
    <label class="remember">
        <input type="checkbox" name="remember">
        <span>Ghi Nhớ Tài Khoản</span>
    </label>
    <a class="forgot-link" href="#">Bạn Quên Mật Khẩu?</a>
</div>
HTML
        : renderAuthInput('Họ Tên', 'full_name', 'Nhập Họ Tên Của Bạn')
            . renderAuthInput('Email', 'email', 'Nhập Email Của Bạn', 'email')
            . renderAuthInput('Tài Khoản', 'username', 'Nhập Tên Tài Khoản')
            . renderAuthInput('Mật Khẩu', 'password', 'Nhập Mật Khẩu', 'password', true)
            . renderAuthInput('Xác Nhận Mật Khẩu', 'password_confirm', 'Nhập Lại Mật Khẩu', 'password', true);

    $errorHtml = $errorMessage !== null
        ? '<div class="auth-alert">' . h($errorMessage) . '</div>'
        : '';

    echo <<<HTML
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{$pageTitle} - Watch Store</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --line: rgba(36, 87, 245, 0.22);
            --text: #2a2430;
            --muted: #6d6473;
            --accent: #2457f5;
            --accent-2: #1238b7;
            --shadow: 0 24px 80px rgba(30, 20, 40, 0.12);
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            min-height: 100%;
        }

        body {
            margin: 0;
            font-family: 'Manrope', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 16px;
            background:
                radial-gradient(circle at 12% 18%, rgba(36, 87, 245, 0.13), transparent 24%),
                radial-gradient(circle at 88% 82%, rgba(18, 56, 183, 0.10), transparent 22%),
                linear-gradient(180deg, #f9fbff 0%, #eef2fb 60%, #e8edf9 100%);
        }

        body::before {
            content: '';
            position: fixed;
            inset: 0;
            pointer-events: none;
            background-image:
                linear-gradient(rgba(255, 255, 255, 0.28) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.24) 1px, transparent 1px);
            background-size: 82px 82px;
            opacity: 0.14;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .auth-shell {
            width: min(100%, 760px);
            display: flex;
            justify-content: center;
            position: relative;
            z-index: 1;
        }

        .auth-card {
            width: min(640px, 100%);
            border-radius: 28px;
            border: 1px solid rgba(36, 87, 245, 0.16);
            background: linear-gradient(180deg, #ffffff, #fcfdff);
            box-shadow: var(--shadow);
            padding: 34px 30px 26px;
            position: relative;
            overflow: hidden;
            animation: auth-card-in 0.32s ease;
        }

        .auth-card::before,
        .auth-card::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
            filter: blur(2px);
        }

        .auth-card::before {
            width: 220px;
            height: 220px;
            background: rgba(36, 87, 245, 0.10);
            top: -92px;
            left: -72px;
        }

        .auth-card::after {
            width: 176px;
            height: 176px;
            background: rgba(36, 87, 245, 0.07);
            right: -56px;
            bottom: -74px;
        }

        .auth-head {
            text-align: center;
            margin-bottom: 24px;
            position: relative;
            z-index: 1;
        }

        .auth-head h1 {
            margin: 0;
            font-family: 'Space Grotesk', sans-serif;
            font-size: clamp(42px, 5vw, 56px);
            letter-spacing: -0.03em;
            line-height: 1;
        }

        .auth-head p {
            margin: 10px 0 0;
            color: #5c77d6;
            line-height: 1.2;
            font-size: clamp(18px, 2.3vw, 26px);
        }

        .auth-alert {
            margin-bottom: 18px;
            padding: 12px 14px;
            border-radius: 14px;
            background: rgba(36, 87, 245, 0.08);
            border: 1px solid rgba(36, 87, 245, 0.22);
            color: #1238b7;
            font-weight: 700;
            position: relative;
            z-index: 1;
        }

        .auth-form {
            display: grid;
            gap: 16px;
            position: relative;
            z-index: 1;
        }

        .auth-field label {
            display: block;
            margin: 0 0 8px;
            color: #332c39;
            font-size: 18px;
            font-weight: 800;
        }

        .auth-input-shell {
            position: relative;
        }

        .auth-input {
            width: 100%;
            height: 56px;
            border-radius: 15px;
            border: 1.5px solid var(--line);
            background: rgba(255, 255, 255, 0.92);
            color: var(--text);
            padding: 0 16px;
            font-size: 17px;
            outline: none;
            transition: border-color 0.18s ease, box-shadow 0.18s ease, background 0.18s ease;
        }

        .auth-input.has-toggle {
            padding-right: 54px;
        }

        .auth-input::placeholder {
            color: #b1a3af;
        }

        .auth-input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 4px rgba(36, 87, 245, 0.14);
            background: #fff;
        }

        .toggle-password {
            position: absolute;
            right: 9px;
            top: 50%;
            transform: translateY(-50%);
            width: 36px;
            height: 36px;
            border: 0;
            border-radius: 999px;
            background: transparent;
            color: var(--accent);
            display: grid;
            place-items: center;
            cursor: pointer;
        }

        .toggle-password:hover {
            background: rgba(36, 87, 245, 0.10);
        }

        .toggle-password svg {
            width: 22px;
            height: 22px;
        }

        .auth-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: -2px;
        }

        .remember {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: #3a3240;
            font-weight: 700;
        }

        .remember input {
            width: 16px;
            height: 16px;
            accent-color: var(--accent);
            margin: 0;
        }

        .forgot-link {
            color: #4c556d;
            font-weight: 700;
            transition: color 0.18s ease;
        }

        .forgot-link:hover {
            color: var(--accent-2);
        }

        .auth-button {
            height: 58px;
            border: 0;
            border-radius: 16px;
            background: linear-gradient(180deg, #2a294e, #242744);
            color: #fff;
            font-size: 22px;
            font-weight: 800;
            cursor: pointer;
            letter-spacing: 0.01em;
            transition: filter 0.18s ease, transform 0.18s ease;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.16);
        }

        .auth-button:hover {
            filter: brightness(1.06);
            transform: translateY(-1px);
        }

        .auth-home-hint {
            text-align: center;
            margin: 16px 0 0;
            color: #5e5461;
            font-size: 16px;
            font-weight: 800;
            position: relative;
            z-index: 1;
        }

        .auth-footer {
            margin-top: 22px;
            text-align: center;
            color: #5e5461;
            font-weight: 800;
            letter-spacing: 0.01em;
            position: relative;
            z-index: 1;
        }

        .auth-footer a {
            color: #6a59df;
            margin-left: 6px;
        }

        @keyframes auth-card-in {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 640px) {
            body {
                padding: 14px;
            }

            .auth-card {
                padding: 26px 18px 20px;
                border-radius: 22px;
            }

            .auth-head h1 {
                font-size: clamp(34px, 10vw, 44px);
            }

            .auth-head p {
                font-size: 17px;
            }

            .auth-field label {
                font-size: 17px;
            }

            .auth-input {
                font-size: 16px;
                height: 53px;
            }

            .auth-button {
                font-size: 19px;
                height: 54px;
            }

            .auth-home-hint,
            .auth-footer {
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <div class="auth-shell">
        <section class="auth-card">
            <div class="auth-head">
                <h1>{$pageTitle}</h1>
                <p>{$pageSubtitle}</p>
            </div>

            {$errorHtml}

            <form class="auth-form" method="post" action="{$formAction}">
                {$fieldsHtml}

                <button class="auth-button" type="submit">{$buttonText}</button>
            </form>

            <div class="auth-home-hint">{$homeHint}</div>

            <div class="auth-footer">
                {$footerLabel}<a href="{$footerLinkHref}">{$footerLinkText}</a>
            </div>
        </section>
    </div>

    <script>
        document.querySelectorAll('[data-toggle-password]').forEach((button) => {
            button.addEventListener('click', () => {
                const shell = button.closest('.auth-input-shell');
                const input = shell ? shell.querySelector('input[type="password"], input[data-password]') : null;

                if (!input) {
                    return;
                }

                const isHidden = input.type === 'password';
                input.type = isHidden ? 'text' : 'password';
                input.dataset.password = '1';
            });
        });
    </script>
</body>
</html>
HTML;
}

if (in_array($section, ['login', 'register'], true)) {
    if ($isLoggedIn) {
        header('Location: /');
        exit;
    }

    $errorMessage = null;

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $username = trim((string) ($_POST['username'] ?? ''));
        $password = trim((string) ($_POST['password'] ?? ''));

        if ($section === 'login') {
            if ($username !== '' && $password !== '') {
                $authenticatedUser = authenticateUser($projectRoot, $username, $password);
                if ($authenticatedUser !== null) {
                    $_SESSION['auth_user'] = $authenticatedUser;

                    header('Location: /');
                    exit;
                }

                $errorMessage = 'Tài khoản hoặc mật khẩu không đúng.';
            } else {
                $errorMessage = 'Vui lòng nhập đầy đủ tài khoản và mật khẩu.';
            }
        } else {
            $fullName = trim((string) ($_POST['full_name'] ?? ''));
            $email = trim((string) ($_POST['email'] ?? ''));
            $confirmPassword = trim((string) ($_POST['password_confirm'] ?? ''));

            if ($fullName !== '' && $email !== '' && $username !== '' && $password !== '' && $password === $confirmPassword) {
                $registerResult = registerUser($projectRoot, $fullName, $email, $username, $password);

                if (($registerResult['ok'] ?? false) === true) {
                    $authenticatedUser = authenticateUser($projectRoot, $username, $password);
                    if ($authenticatedUser !== null) {
                        $_SESSION['auth_user'] = $authenticatedUser;
                        header('Location: /');
                        exit;
                    }

                    header('Location: /login');
                    exit;
                }

                $errorMessage = (string) ($registerResult['message'] ?? 'Không thể đăng ký tài khoản mới.');
            } else {
                $errorMessage = 'Vui lòng kiểm tra lại thông tin đăng ký và mật khẩu xác nhận.';
            }
        }
    }

    renderAuthPage($section, $errorMessage);
    exit;
}

if ($section === 'logout') {
    unset($_SESSION['auth_user'], $_SESSION['user']);
    header('Location: /');
    exit;
}

if (in_array($section, ['orders', 'cart', 'checkout', 'profile'], true) && !$isLoggedIn) {
    header('Location: /login');
    exit;
}

if (in_array($section, ['admin-products', 'admin-orders', 'admin-brands', 'admin-users'], true) && !$isAdmin) {
    header('Location: /');
    exit;
}

if ($section === 'profile' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = trim((string) ($_POST['action'] ?? ''));

    if ($action === 'change_password') {
        if (!$isLoggedIn || !is_array($currentUser)) {
            setFlashMessage('error', 'Vui lòng đăng nhập để đổi mật khẩu.');
            header('Location: /login');
            exit;
        }

        $currentPassword = trim((string) ($_POST['current_password'] ?? ''));
        $newPassword = trim((string) ($_POST['new_password'] ?? ''));
        $confirmPassword = trim((string) ($_POST['new_password_confirm'] ?? ''));

        if ($currentPassword === '' || $newPassword === '' || $confirmPassword === '') {
            setFlashMessage('error', 'Vui lòng nhập đầy đủ thông tin đổi mật khẩu.');
            header('Location: /profile');
            exit;
        }

        if ($newPassword !== $confirmPassword) {
            setFlashMessage('error', 'Mật khẩu mới và xác nhận mật khẩu chưa khớp.');
            header('Location: /profile');
            exit;
        }

        if (strlen($newPassword) < 6) {
            setFlashMessage('error', 'Mật khẩu mới cần có ít nhất 6 ký tự.');
            header('Location: /profile');
            exit;
        }

        if ($newPassword === $currentPassword) {
            setFlashMessage('error', 'Mật khẩu mới cần khác mật khẩu hiện tại.');
            header('Location: /profile');
            exit;
        }

        $profilePdo = getDatabaseConnection($projectRoot);

        if (!$profilePdo) {
            setFlashMessage('error', 'Không kết nối được cơ sở dữ liệu.');
            header('Location: /profile');
            exit;
        }

        try {
            $lookupSql = '';
            $lookupParams = [];

            $userId = (int) ($currentUser['id'] ?? 0);
            $username = trim((string) ($currentUser['username'] ?? ''));
            $email = trim((string) ($currentUser['email'] ?? ''));

            if ($userId > 0) {
                $lookupSql = 'SELECT id, password FROM users WHERE id = :id AND deleted_at IS NULL LIMIT 1';
                $lookupParams = ['id' => $userId];
            } elseif ($username !== '') {
                $lookupSql = 'SELECT id, password FROM users WHERE username = :username AND deleted_at IS NULL LIMIT 1';
                $lookupParams = ['username' => $username];
            } elseif ($email !== '') {
                $lookupSql = 'SELECT id, password FROM users WHERE email = :email AND deleted_at IS NULL LIMIT 1';
                $lookupParams = ['email' => $email];
            } else {
                throw new RuntimeException('Không xác định được tài khoản để đổi mật khẩu.');
            }

            $lookupStatement = $profilePdo->prepare($lookupSql);
            $lookupStatement->execute($lookupParams);
            $account = $lookupStatement->fetch();

            if (!is_array($account)) {
                throw new RuntimeException('Không tìm thấy tài khoản để đổi mật khẩu.');
            }

            $storedPassword = (string) ($account['password'] ?? '');
            if ($storedPassword === '' || !password_verify($currentPassword, $storedPassword)) {
                throw new RuntimeException('Mật khẩu hiện tại không đúng.');
            }

            $updateStatement = $profilePdo->prepare(
                'UPDATE users
                 SET password = :password,
                     updated_at = NOW()
                 WHERE id = :id AND deleted_at IS NULL'
            );
            $updateStatement->execute([
                'password' => password_hash($newPassword, PASSWORD_BCRYPT),
                'id' => (int) ($account['id'] ?? 0),
            ]);

            setFlashMessage('success', 'Đổi mật khẩu thành công.');
        } catch (Throwable $exception) {
            $errorText = $exception instanceof RuntimeException
                ? $exception->getMessage()
                : 'Không thể đổi mật khẩu, vui lòng thử lại.';
            setFlashMessage('error', $errorText);
        }

        header('Location: /profile');
        exit;
    }
}

if ($section === 'product' && $currentProduct !== null && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = trim((string) ($_POST['action'] ?? ''));

    if ($action === 'add_to_cart') {
        if (!$isLoggedIn) {
            setFlashMessage('error', 'Vui lòng đăng nhập để thêm sản phẩm vào giỏ hàng.');
            header('Location: /login');
            exit;
        }

        if ($cartOwnerKey === '') {
            setFlashMessage('error', 'Không xác định được tài khoản giỏ hàng.');
            header('Location: /product/' . rawurlencode((string) ($currentProduct['slug'] ?? '')));
            exit;
        }

        if (!isset($_SESSION['cart_by_user'][$cartOwnerKey]) || !is_array($_SESSION['cart_by_user'][$cartOwnerKey])) {
            $_SESSION['cart_by_user'][$cartOwnerKey] = [];
        }

        $slug = (string) ($currentProduct['slug'] ?? '');
        if ($slug !== '') {
            $currentQuantity = (int) ($_SESSION['cart_by_user'][$cartOwnerKey][$slug] ?? 0);
            $_SESSION['cart_by_user'][$cartOwnerKey][$slug] = $currentQuantity + 1;
            setFlashMessage('success', 'Thêm giỏ hàng thành công.');
        } else {
            setFlashMessage('error', 'Không thể thêm sản phẩm này vào giỏ hàng.');
        }

        header('Location: /product/' . rawurlencode($slug));
        exit;
    }
}

if ($section === 'cart' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = trim((string) ($_POST['action'] ?? ''));

    if ($action === 'adjust_cart_quantity') {
        if (!$isLoggedIn || $cartOwnerKey === '') {
            setFlashMessage('error', 'Không xác định được tài khoản giỏ hàng.');
            header('Location: /cart');
            exit;
        }

        $slug = trim((string) ($_POST['slug'] ?? ''));
        $direction = trim((string) ($_POST['direction'] ?? ''));

        if ($slug !== '' && isset($productsBySlug[$slug])) {
            if (!isset($_SESSION['cart_by_user'][$cartOwnerKey]) || !is_array($_SESSION['cart_by_user'][$cartOwnerKey])) {
                $_SESSION['cart_by_user'][$cartOwnerKey] = [];
            }

            $currentQuantity = max(0, (int) ($_SESSION['cart_by_user'][$cartOwnerKey][$slug] ?? 0));
            $newQuantity = $currentQuantity;

            if ($direction === 'increase') {
                $newQuantity = min(99, $currentQuantity + 1);
            } elseif ($direction === 'decrease') {
                $newQuantity = $currentQuantity - 1;
            }

            if ($newQuantity > 0) {
                $_SESSION['cart_by_user'][$cartOwnerKey][$slug] = $newQuantity;
            } else {
                unset($_SESSION['cart_by_user'][$cartOwnerKey][$slug]);
            }
        }

        header('Location: /cart');
        exit;
    }
}

$pdo = getDatabaseConnection($projectRoot);

if ($pdo) {
    try {
        $categoryRows = $pdo->query(
            'SELECT c.id, c.name, c.description, c.status, COUNT(p.id) AS product_count
             FROM categories c
             LEFT JOIN products p ON p.category_id = c.id AND p.deleted_at IS NULL
             WHERE c.deleted_at IS NULL
             GROUP BY c.id, c.name, c.description, c.status
             ORDER BY c.name ASC'
        )->fetchAll() ?: [];

        if (!empty($categoryRows)) {
            $userCategories = array_map(
                static function (array $item): array {
                    $description = trim((string) ($item['description'] ?? ''));
                    if ($description === '') {
                        $description = 'Danh mục đồng hồ chính hãng đang được cập nhật.';
                    }

                    return [
                        'name' => (string) ($item['name'] ?? 'Danh mục'),
                        'description' => $description,
                        'status_label' => translatePublishStatus((string) ($item['status'] ?? 'published')),
                        'product_count' => max(0, (int) ($item['product_count'] ?? 0)),
                    ];
                },
                $categoryRows
            );
        }
    } catch (Throwable $exception) {
        // Keep fallback category list when database query fails.
    }
}

if ($isLoggedIn && $pdo) {
    $userEmail = trim((string) ($currentUser['email'] ?? ''));
    $userPhone = trim((string) ($currentUser['phone'] ?? ''));

    if ($userEmail !== '' || $userPhone !== '') {
        try {
            $statement = $pdo->prepare(
                'SELECT o.id, o.order_number, o.total, o.status, c.name AS customer_name
                 FROM orders o
                 LEFT JOIN customers c ON c.id = o.customer_id
                 WHERE o.deleted_at IS NULL
                   AND (
                        (:email <> "" AND c.email = :email)
                     OR (:phone <> "" AND c.phone = :phone)
                   )
                 ORDER BY o.id DESC'
            );
            $statement->execute([
                'email' => $userEmail,
                'phone' => $userPhone,
            ]);

            $rows = $statement->fetchAll() ?: [];
            $recentOrders = array_map(
                static function (array $item): array {
                    $orderNumber = trim((string) ($item['order_number'] ?? ''));
                    if ($orderNumber === '') {
                        $orderNumber = '#OD-' . str_pad((string) ((int) ($item['id'] ?? 0)), 4, '0', STR_PAD_LEFT);
                    }

                    $status = translateOrderStatus((string) ($item['status'] ?? ''));

                    return [
                        'code' => $orderNumber,
                        'customer' => (string) ($item['customer_name'] ?? ''),
                        'total' => number_format((float) ($item['total'] ?? 0), 0, ',', '.') . ' VND',
                        'status' => $status,
                    ];
                },
                $rows
            );
        } catch (Throwable $exception) {
            $recentOrders = [];
        }
    }
}

if ($isAdmin && $_SERVER['REQUEST_METHOD'] === 'POST' && $pdo) {
    $adminAction = trim((string) ($_POST['admin_action'] ?? ''));
    $redirectTo = '/';

    try {
        switch ($adminAction) {
            case 'product_create': {
                $name = trim((string) ($_POST['name'] ?? ''));
                $categoryId = (int) ($_POST['category_id'] ?? 0);
                $price = (float) ($_POST['price'] ?? 0);
                $stock = max(0, (int) ($_POST['stock'] ?? 0));
                $status = trim((string) ($_POST['status'] ?? 'published'));
                $description = trim((string) ($_POST['description'] ?? ''));
                $image = trim((string) ($_POST['image'] ?? ''));
                $uploadedImage = saveProductImageUpload($projectRoot, 'image_file');
                if ($uploadedImage !== null) {
                    $image = $uploadedImage;
                }

                if ($name === '' || $categoryId <= 0 || $price < 0) {
                    throw new RuntimeException('Dữ liệu sản phẩm chưa hợp lệ.');
                }

                $slugBase = slugifyText($name);
                if ($slugBase === '') {
                    $slugBase = 'san-pham';
                }
                $slug = $slugBase . '-' . substr(md5((string) microtime(true) . $name), 0, 6);

                $statement = $pdo->prepare(
                    'INSERT INTO products (category_id, name, slug, sku, price, description, image, status, stock, created_at, updated_at)
                     VALUES (:category_id, :name, :slug, :sku, :price, :description, :image, :status, :stock, NOW(), NOW())'
                );
                $statement->execute([
                    'category_id' => $categoryId,
                    'name' => $name,
                    'slug' => $slug,
                    'sku' => null,
                    'price' => $price,
                    'description' => $description,
                    'image' => $image !== '' ? $image : null,
                    'status' => $status !== '' ? $status : 'published',
                    'stock' => $stock,
                ]);

                setFlashMessage('success', 'Đã thêm sản phẩm mới.');
                $redirectTo = '/admin-products';
                break;
            }

            case 'product_update': {
                $productId = (int) ($_POST['product_id'] ?? 0);
                $name = trim((string) ($_POST['name'] ?? ''));
                $categoryId = (int) ($_POST['category_id'] ?? 0);
                $price = (float) ($_POST['price'] ?? 0);
                $stock = max(0, (int) ($_POST['stock'] ?? 0));
                $status = trim((string) ($_POST['status'] ?? 'published'));
                $description = trim((string) ($_POST['description'] ?? ''));
                $image = trim((string) ($_POST['image'] ?? ''));
                $uploadedImage = saveProductImageUpload($projectRoot, 'image_file');
                if ($uploadedImage !== null) {
                    $image = $uploadedImage;
                }

                if ($productId <= 0 || $name === '' || $categoryId <= 0 || $price < 0) {
                    throw new RuntimeException('Không thể cập nhật sản phẩm.');
                }

                $statement = $pdo->prepare(
                    'UPDATE products
                     SET category_id = :category_id,
                         name = :name,
                         price = :price,
                         description = :description,
                         image = :image,
                         status = :status,
                         stock = :stock,
                         updated_at = NOW()
                     WHERE id = :id AND deleted_at IS NULL'
                );
                $statement->execute([
                    'category_id' => $categoryId,
                    'name' => $name,
                    'price' => $price,
                    'description' => $description,
                    'image' => $image !== '' ? $image : null,
                    'status' => $status !== '' ? $status : 'published',
                    'stock' => $stock,
                    'id' => $productId,
                ]);

                setFlashMessage('success', 'Đã cập nhật sản phẩm.');
                $redirectTo = '/admin-products';
                break;
            }

            case 'product_delete': {
                $productId = (int) ($_POST['product_id'] ?? 0);
                if ($productId <= 0) {
                    throw new RuntimeException('Không thể xóa sản phẩm.');
                }

                $statement = $pdo->prepare('UPDATE products SET deleted_at = NOW(), updated_at = NOW() WHERE id = :id AND deleted_at IS NULL');
                $statement->execute(['id' => $productId]);

                setFlashMessage('success', 'Đã xóa sản phẩm.');
                $redirectTo = '/admin-products';
                break;
            }

            case 'order_create': {
                $customerName = trim((string) ($_POST['customer_name'] ?? ''));
                $customerEmail = trim((string) ($_POST['customer_email'] ?? ''));
                $customerPhone = trim((string) ($_POST['customer_phone'] ?? ''));
                $total = (float) ($_POST['total'] ?? 0);
                $shipping = max(0, (float) ($_POST['shipping_fee'] ?? 0));
                $status = trim((string) ($_POST['status'] ?? 'pending'));

                if ($customerName === '' || $customerEmail === '' || $total < 0) {
                    throw new RuntimeException('Dữ liệu đơn hàng chưa hợp lệ.');
                }

                $pdo->beginTransaction();
                $findCustomer = $pdo->prepare('SELECT id FROM customers WHERE email = :email AND deleted_at IS NULL LIMIT 1');
                $findCustomer->execute(['email' => $customerEmail]);
                $customerId = (int) ($findCustomer->fetchColumn() ?: 0);

                if ($customerId <= 0) {
                    $createCustomer = $pdo->prepare(
                        'INSERT INTO customers (name, email, phone, created_at, updated_at) VALUES (:name, :email, :phone, NOW(), NOW())'
                    );
                    $createCustomer->execute([
                        'name' => $customerName,
                        'email' => $customerEmail,
                        'phone' => $customerPhone !== '' ? $customerPhone : null,
                    ]);
                    $customerId = (int) $pdo->lastInsertId();
                }

                $subtotal = max(0, $total - $shipping);
                $orderNumber = 'ORD-' . date('YmdHis') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));
                $createOrder = $pdo->prepare(
                    'INSERT INTO orders (customer_id, order_number, subtotal, shipping_fee, total, status, created_at, updated_at)
                     VALUES (:customer_id, :order_number, :subtotal, :shipping_fee, :total, :status, NOW(), NOW())'
                );
                $createOrder->execute([
                    'customer_id' => $customerId,
                    'order_number' => $orderNumber,
                    'subtotal' => $subtotal,
                    'shipping_fee' => $shipping,
                    'total' => $total,
                    'status' => $status !== '' ? $status : 'pending',
                ]);

                $pdo->commit();

                setFlashMessage('success', 'Đã thêm đơn hàng mới.');
                $redirectTo = '/admin-orders';
                break;
            }

            case 'order_update': {
                $orderId = (int) ($_POST['order_id'] ?? 0);
                $total = (float) ($_POST['total'] ?? 0);
                $shipping = max(0, (float) ($_POST['shipping_fee'] ?? 0));
                $status = trim((string) ($_POST['status'] ?? 'pending'));

                if ($orderId <= 0 || $total < 0) {
                    throw new RuntimeException('Không thể cập nhật đơn hàng.');
                }

                $subtotal = max(0, $total - $shipping);
                $statement = $pdo->prepare(
                    'UPDATE orders
                     SET subtotal = :subtotal,
                         shipping_fee = :shipping_fee,
                         total = :total,
                         status = :status,
                         updated_at = NOW()
                     WHERE id = :id AND deleted_at IS NULL'
                );
                $statement->execute([
                    'subtotal' => $subtotal,
                    'shipping_fee' => $shipping,
                    'total' => $total,
                    'status' => $status !== '' ? $status : 'pending',
                    'id' => $orderId,
                ]);

                setFlashMessage('success', 'Đã cập nhật đơn hàng.');
                $redirectTo = '/admin-orders';
                break;
            }

            case 'order_delete': {
                $orderId = (int) ($_POST['order_id'] ?? 0);
                if ($orderId <= 0) {
                    throw new RuntimeException('Không thể xóa đơn hàng.');
                }

                $statement = $pdo->prepare('UPDATE orders SET deleted_at = NOW(), updated_at = NOW() WHERE id = :id AND deleted_at IS NULL');
                $statement->execute(['id' => $orderId]);

                setFlashMessage('success', 'Đã xóa đơn hàng.');
                $redirectTo = '/admin-orders';
                break;
            }

            case 'brand_create': {
                $name = trim((string) ($_POST['name'] ?? ''));
                $description = trim((string) ($_POST['description'] ?? ''));
                $status = trim((string) ($_POST['status'] ?? 'published'));

                if ($name === '') {
                    throw new RuntimeException('Tên thương hiệu không được để trống.');
                }

                $slugBase = slugifyText($name);
                if ($slugBase === '') {
                    $slugBase = 'thuong-hieu';
                }
                $slug = $slugBase . '-' . substr(md5((string) microtime(true) . $name), 0, 6);

                $statement = $pdo->prepare(
                    'INSERT INTO categories (name, slug, description, status, created_at, updated_at)
                     VALUES (:name, :slug, :description, :status, NOW(), NOW())'
                );
                $statement->execute([
                    'name' => $name,
                    'slug' => $slug,
                    'description' => $description !== '' ? $description : null,
                    'status' => $status !== '' ? $status : 'published',
                ]);

                setFlashMessage('success', 'Đã thêm thương hiệu.');
                $redirectTo = '/admin-brands';
                break;
            }

            case 'brand_update': {
                $categoryId = (int) ($_POST['category_id'] ?? 0);
                $name = trim((string) ($_POST['name'] ?? ''));
                $description = trim((string) ($_POST['description'] ?? ''));
                $status = trim((string) ($_POST['status'] ?? 'published'));

                if ($categoryId <= 0 || $name === '') {
                    throw new RuntimeException('Không thể cập nhật thương hiệu.');
                }

                $statement = $pdo->prepare(
                    'UPDATE categories
                     SET name = :name,
                         description = :description,
                         status = :status,
                         updated_at = NOW()
                     WHERE id = :id AND deleted_at IS NULL'
                );
                $statement->execute([
                    'name' => $name,
                    'description' => $description !== '' ? $description : null,
                    'status' => $status !== '' ? $status : 'published',
                    'id' => $categoryId,
                ]);

                setFlashMessage('success', 'Đã cập nhật thương hiệu.');
                $redirectTo = '/admin-brands';
                break;
            }

            case 'brand_delete': {
                $categoryId = (int) ($_POST['category_id'] ?? 0);
                if ($categoryId <= 0) {
                    throw new RuntimeException('Không thể xóa thương hiệu.');
                }

                $statement = $pdo->prepare('UPDATE categories SET deleted_at = NOW(), updated_at = NOW() WHERE id = :id AND deleted_at IS NULL');
                $statement->execute(['id' => $categoryId]);

                setFlashMessage('success', 'Đã xóa thương hiệu.');
                $redirectTo = '/admin-brands';
                break;
            }

            case 'user_create': {
                $name = trim((string) ($_POST['name'] ?? ''));
                $username = trim((string) ($_POST['username'] ?? ''));
                $email = trim((string) ($_POST['email'] ?? ''));
                $phone = trim((string) ($_POST['phone'] ?? ''));
                $role = strtolower(trim((string) ($_POST['role'] ?? 'user')));
                $password = trim((string) ($_POST['password'] ?? ''));

                if ($name === '' || $username === '' || $email === '' || $password === '') {
                    throw new RuntimeException('Thông tin người dùng chưa đầy đủ.');
                }

                if (!in_array($role, ['admin', 'user'], true)) {
                    $role = 'user';
                }

                $statement = $pdo->prepare(
                    'INSERT INTO users (name, username, email, phone, password, role, created_at, updated_at)
                     VALUES (:name, :username, :email, :phone, :password, :role, NOW(), NOW())'
                );
                $statement->execute([
                    'name' => $name,
                    'username' => $username,
                    'email' => $email,
                    'phone' => $phone !== '' ? $phone : null,
                    'password' => password_hash($password, PASSWORD_BCRYPT),
                    'role' => $role,
                ]);

                setFlashMessage('success', 'Đã thêm người dùng mới.');
                $redirectTo = '/admin-users';
                break;
            }

            case 'user_update': {
                $userId = (int) ($_POST['user_id'] ?? 0);
                $name = trim((string) ($_POST['name'] ?? ''));
                $username = trim((string) ($_POST['username'] ?? ''));
                $email = trim((string) ($_POST['email'] ?? ''));
                $phone = trim((string) ($_POST['phone'] ?? ''));
                $role = strtolower(trim((string) ($_POST['role'] ?? 'user')));
                $newPassword = trim((string) ($_POST['password'] ?? ''));

                if ($userId <= 0 || $name === '' || $username === '' || $email === '') {
                    throw new RuntimeException('Không thể cập nhật người dùng.');
                }

                if (!in_array($role, ['admin', 'user'], true)) {
                    $role = 'user';
                }

                if ($newPassword !== '') {
                    $statement = $pdo->prepare(
                        'UPDATE users
                         SET name = :name,
                             username = :username,
                             email = :email,
                             phone = :phone,
                             role = :role,
                             password = :password,
                             updated_at = NOW()
                         WHERE id = :id AND deleted_at IS NULL'
                    );
                    $statement->execute([
                        'name' => $name,
                        'username' => $username,
                        'email' => $email,
                        'phone' => $phone !== '' ? $phone : null,
                        'role' => $role,
                        'password' => password_hash($newPassword, PASSWORD_BCRYPT),
                        'id' => $userId,
                    ]);
                } else {
                    $statement = $pdo->prepare(
                        'UPDATE users
                         SET name = :name,
                             username = :username,
                             email = :email,
                             phone = :phone,
                             role = :role,
                             updated_at = NOW()
                         WHERE id = :id AND deleted_at IS NULL'
                    );
                    $statement->execute([
                        'name' => $name,
                        'username' => $username,
                        'email' => $email,
                        'phone' => $phone !== '' ? $phone : null,
                        'role' => $role,
                        'id' => $userId,
                    ]);
                }

                setFlashMessage('success', 'Đã cập nhật người dùng.');
                $redirectTo = '/admin-users';
                break;
            }

            case 'user_delete': {
                $userId = (int) ($_POST['user_id'] ?? 0);
                if ($userId <= 0) {
                    throw new RuntimeException('Không thể xóa người dùng.');
                }

                $statement = $pdo->prepare('UPDATE users SET deleted_at = NOW(), updated_at = NOW() WHERE id = :id AND deleted_at IS NULL');
                $statement->execute(['id' => $userId]);

                setFlashMessage('success', 'Đã xóa người dùng.');
                $redirectTo = '/admin-users';
                break;
            }
        }
    } catch (Throwable $exception) {
        $errorText = $exception instanceof RuntimeException
            ? $exception->getMessage()
            : 'Không thể xử lý thao tác quản trị, vui lòng thử lại.';
        setFlashMessage('error', $errorText);

        if (in_array($adminAction, ['product_create', 'product_update', 'product_delete'], true)) {
            $redirectTo = '/admin-products';
        } elseif (in_array($adminAction, ['order_create', 'order_update', 'order_delete'], true)) {
            $redirectTo = '/admin-orders';
        } elseif (in_array($adminAction, ['brand_create', 'brand_update', 'brand_delete'], true)) {
            $redirectTo = '/admin-brands';
        } elseif (in_array($adminAction, ['user_create', 'user_update', 'user_delete'], true)) {
            $redirectTo = '/admin-users';
        }
    }

    if ($redirectTo !== '/') {
        header('Location: ' . $redirectTo);
        exit;
    }
}

$flashMessage = pullFlashMessage();

$adminOverview = [
    'products' => 0,
    'orders' => 0,
    'brands' => 0,
    'users' => 0,
];
$adminProducts = [];
$adminOrders = [];
$adminBrands = [];
$adminUsers = [];
$adminCategories = [];

if ($isAdmin && $pdo) {
    $adminCategories = $pdo->query('SELECT id, name, status FROM categories WHERE deleted_at IS NULL ORDER BY name ASC')->fetchAll() ?: [];

    $adminProducts = $pdo->query(
        'SELECT p.id, p.name, p.slug, p.category_id, p.price, p.stock, p.status, p.description, p.image, c.name AS category_name
         FROM products p
         LEFT JOIN categories c ON c.id = p.category_id
         WHERE p.deleted_at IS NULL
         ORDER BY p.id DESC'
    )->fetchAll() ?: [];

    $adminOrders = $pdo->query(
        'SELECT o.id, o.order_number, o.total, o.shipping_fee, o.status,
                c.name AS customer_name, c.email AS customer_email
         FROM orders o
         LEFT JOIN customers c ON c.id = o.customer_id
         WHERE o.deleted_at IS NULL
         ORDER BY o.id DESC'
    )->fetchAll() ?: [];

    $adminBrands = $pdo->query(
        'SELECT id, name, slug, status, description
         FROM categories
         WHERE deleted_at IS NULL
         ORDER BY id DESC'
    )->fetchAll() ?: [];

    $adminUsers = $pdo->query(
        'SELECT id, name, username, email, phone, role
         FROM users
         WHERE deleted_at IS NULL
         ORDER BY id DESC'
    )->fetchAll() ?: [];

    $adminCategories = array_map(
        static function (array $item): array {
            $item['status_label'] = translatePublishStatus((string) ($item['status'] ?? ''));

            return $item;
        },
        $adminCategories
    );

    $adminProducts = array_map(
        static function (array $item): array {
            $item['status_label'] = translateProductStatus((string) ($item['status'] ?? ''));

            return $item;
        },
        $adminProducts
    );

    $adminOrders = array_map(
        static function (array $item): array {
            $item['status_label'] = translateOrderStatus((string) ($item['status'] ?? ''));

            return $item;
        },
        $adminOrders
    );

    $adminBrands = array_map(
        static function (array $item): array {
            $item['status_label'] = translatePublishStatus((string) ($item['status'] ?? ''));

            return $item;
        },
        $adminBrands
    );

    $adminUsers = array_map(
        static function (array $item): array {
            $item['role_label'] = translateUserRole((string) ($item['role'] ?? ''));

            return $item;
        },
        $adminUsers
    );

    $adminOverview = [
        'products' => count($adminProducts),
        'orders' => count($adminOrders),
        'brands' => count($adminBrands),
        'users' => count($adminUsers),
    ];
}

if ($isAdmin && $section === 'admin-products' && $hasSearchQuery) {
    $adminProducts = array_values(array_filter(
        $adminProducts,
        static function (array $item) use ($normalizedSearchNeedle): bool {
            $haystack = normalizeSearchText(
                (string) ($item['name'] ?? '') . ' '
                . (string) ($item['slug'] ?? '') . ' '
                . (string) ($item['category_name'] ?? '')
            );

            return $haystack !== '' && str_contains($haystack, $normalizedSearchNeedle);
        }
    ));
}

$editingProduct = null;
$editingOrder = null;
$editingBrand = null;
$editingAdminUser = null;

if ($section === 'admin-products') {
    $editProductId = (int) ($_GET['edit_product'] ?? 0);
    foreach ($adminProducts as $item) {
        if ((int) ($item['id'] ?? 0) === $editProductId) {
            $editingProduct = $item;
            break;
        }
    }
}

if ($section === 'admin-orders') {
    $editOrderId = (int) ($_GET['edit_order'] ?? 0);
    foreach ($adminOrders as $item) {
        if ((int) ($item['id'] ?? 0) === $editOrderId) {
            $editingOrder = $item;
            break;
        }
    }
}

if ($section === 'admin-brands') {
    $editBrandId = (int) ($_GET['edit_brand'] ?? 0);
    foreach ($adminBrands as $item) {
        if ((int) ($item['id'] ?? 0) === $editBrandId) {
            $editingBrand = $item;
            break;
        }
    }
}

if ($section === 'admin-users') {
    $editUserId = (int) ($_GET['edit_user'] ?? 0);
    foreach ($adminUsers as $item) {
        if ((int) ($item['id'] ?? 0) === $editUserId) {
            $editingAdminUser = $item;
            break;
        }
    }
}
