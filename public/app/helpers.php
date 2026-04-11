<?php

function h($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function parseSimpleEnvFile(string $filePath): array
{
    if (!is_file($filePath)) {
        return [];
    }

    $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines === false) {
        return [];
    }

    $values = [];
    foreach ($lines as $line) {
        $line = trim((string) $line);
        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }

        $separatorPos = strpos($line, '=');
        if ($separatorPos === false) {
            continue;
        }

        $key = trim(substr($line, 0, $separatorPos));
        if ($key === '') {
            continue;
        }

        $value = trim(substr($line, $separatorPos + 1));
        if (
            $value !== ''
            && (
                (($value[0] ?? '') === '"' && str_ends_with($value, '"'))
                || (($value[0] ?? '') === "'" && str_ends_with($value, "'"))
            )
        ) {
            $value = substr($value, 1, -1);
        }

        $values[$key] = $value;
    }

    return $values;
}

function envValue(string $key, array $fileValues, string $default = ''): string
{
    $runtimeValue = getenv($key);
    if ($runtimeValue !== false && $runtimeValue !== '') {
        return (string) $runtimeValue;
    }

    if (array_key_exists($key, $fileValues) && $fileValues[$key] !== '') {
        return (string) $fileValues[$key];
    }

    return $default;
}

function getDatabaseConnection(string $projectRoot): ?PDO
{
    static $cachedPdo = null;
    static $resolved = false;

    if ($resolved) {
        return $cachedPdo;
    }

    $resolved = true;

    if (!class_exists('PDO')) {
        return null;
    }

    $envValues = parseSimpleEnvFile($projectRoot . DIRECTORY_SEPARATOR . '.env');
    $connection = strtolower(envValue('DB_CONNECTION', $envValues, 'mysql'));
    if ($connection !== 'mysql') {
        return null;
    }

    $database = envValue('DB_DATABASE', $envValues, '');
    if ($database === '') {
        return null;
    }

    $host = envValue('DB_HOST', $envValues, '127.0.0.1');
    $port = (int) envValue('DB_PORT', $envValues, '3306');
    $username = envValue('DB_USERNAME', $envValues, 'root');
    $password = envValue('DB_PASSWORD', $envValues, '');

    try {
        $dsn = 'mysql:host=' . $host . ';port=' . $port . ';dbname=' . $database . ';charset=utf8mb4';
        $cachedPdo = new PDO(
            $dsn,
            $username,
            $password,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]
        );
    } catch (Throwable $exception) {
        $cachedPdo = null;
    }

    return $cachedPdo;
}

function slugifyText(string $value): string
{
    $value = normalizeSearchText($value);
    $value = str_replace(' ', '-', $value);
    $value = (string) preg_replace('/-+/u', '-', $value);

    return trim($value, '-');
}

function setFlashMessage(string $type, string $message): void
{
    $_SESSION['flash_message'] = [
        'type' => $type,
        'message' => $message,
    ];
}

function pullFlashMessage(): ?array
{
    $value = $_SESSION['flash_message'] ?? null;
    unset($_SESSION['flash_message']);

    if (!is_array($value) || empty($value['message'])) {
        return null;
    }

    return [
        'type' => (string) ($value['type'] ?? 'info'),
        'message' => (string) $value['message'],
    ];
}

function authenticateUser(string $projectRoot, string $username, string $password): ?array
{
    $pdo = getDatabaseConnection($projectRoot);
    if (!$pdo) {
        return null;
    }

    $statement = $pdo->prepare(
        'SELECT id, name, username, email, phone, password, role
         FROM users
         WHERE username = :username AND deleted_at IS NULL
         LIMIT 1'
    );
    $statement->execute(['username' => $username]);
    $user = $statement->fetch();

    if (!is_array($user)) {
        return null;
    }

    $passwordHash = (string) ($user['password'] ?? '');
    if ($passwordHash === '' || !password_verify($password, $passwordHash)) {
        return null;
    }

    return [
        'id' => (int) ($user['id'] ?? 0),
        'name' => (string) ($user['name'] ?? ''),
        'username' => (string) ($user['username'] ?? ''),
        'email' => (string) ($user['email'] ?? ''),
        'phone' => (string) ($user['phone'] ?? ''),
        'role' => strtolower((string) ($user['role'] ?? 'user')),
    ];
}

function registerUser(string $projectRoot, string $fullName, string $email, string $username, string $password): array
{
    $pdo = getDatabaseConnection($projectRoot);
    if (!$pdo) {
        return ['ok' => false, 'message' => 'Không kết nối được cơ sở dữ liệu.'];
    }

    try {
        $check = $pdo->prepare(
            'SELECT id FROM users WHERE (username = :username OR email = :email) AND deleted_at IS NULL LIMIT 1'
        );
        $check->execute([
            'username' => $username,
            'email' => $email,
        ]);

        if ($check->fetch()) {
            return ['ok' => false, 'message' => 'Tài khoản hoặc email đã tồn tại.'];
        }

        $insert = $pdo->prepare(
            'INSERT INTO users (name, username, email, phone, password, role, created_at, updated_at)
             VALUES (:name, :username, :email, :phone, :password, :role, NOW(), NOW())'
        );
        $insert->execute([
            'name' => $fullName,
            'username' => $username,
            'email' => $email,
            'phone' => null,
            'password' => password_hash($password, PASSWORD_BCRYPT),
            'role' => 'user',
        ]);

        return ['ok' => true, 'message' => 'Đăng ký thành công.'];
    } catch (Throwable $exception) {
        return ['ok' => false, 'message' => 'Không thể tạo tài khoản mới, vui lòng thử lại.'];
    }
}

function lowerCaseSafe(string $value): string
{
    if (function_exists('mb_strtolower')) {
        return mb_strtolower($value, 'UTF-8');
    }

    return strtolower($value);
}

function normalizeSearchText(string $value): string
{
    $normalized = lowerCaseSafe(trim($value));
    if ($normalized === '') {
        return '';
    }

    $replacePatterns = [
        '/[àáạảãâầấậẩẫăằắặẳẵ]/u' => 'a',
        '/[èéẹẻẽêềếệểễ]/u' => 'e',
        '/[ìíịỉĩ]/u' => 'i',
        '/[òóọỏõôồốộổỗơờớợởỡ]/u' => 'o',
        '/[ùúụủũưừứựửữ]/u' => 'u',
        '/[ỳýỵỷỹ]/u' => 'y',
        '/đ/u' => 'd',
    ];

    foreach ($replacePatterns as $pattern => $replacement) {
        $normalized = (string) preg_replace($pattern, $replacement, $normalized);
    }

    $normalized = (string) preg_replace('/[^a-z0-9\s]/u', ' ', $normalized);
    $normalized = (string) preg_replace('/\s+/u', ' ', $normalized);

    return trim($normalized);
}

function productMatchesSearch(array $product, string $normalizedNeedle): bool
{
    if ($normalizedNeedle === '') {
        return true;
    }

    $haystack = normalizeSearchText(
        (string) ($product['name'] ?? '') . ' '
        . (string) ($product['category'] ?? '') . ' '
        . (string) ($product['description'] ?? '') . ' '
        . (string) ($product['status'] ?? '')
    );

    return $haystack !== '' && str_contains($haystack, $normalizedNeedle);
}

function fetchDatabaseProducts(string $projectRoot): array
{
    $pdo = getDatabaseConnection($projectRoot);
    if (!$pdo) {
        return [];
    }

    try {
        $sql = "
            SELECT
                p.id,
                p.name,
                p.slug,
                p.price,
                p.description,
                p.image,
                p.status,
                p.stock,
                c.name AS category_name
            FROM products AS p
            LEFT JOIN categories AS c
                ON c.id = p.category_id
                AND c.deleted_at IS NULL
            WHERE p.deleted_at IS NULL
              AND (p.status = 'published' OR p.status = 'active' OR p.status IS NULL OR p.status = '')
            ORDER BY p.created_at DESC, p.id DESC
        ";

        $rows = $pdo->query($sql)->fetchAll();

        return is_array($rows) ? $rows : [];
    } catch (Throwable $exception) {
        return [];
    }
}

function saveProductImageUpload(string $projectRoot, string $fieldName = 'image_file'): ?string
{
    $file = $_FILES[$fieldName] ?? null;
    if (!is_array($file)) {
        return null;
    }

    $error = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);
    if ($error === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($error !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Không thể tải ảnh lên, vui lòng thử lại.');
    }

    $tmpName = (string) ($file['tmp_name'] ?? '');
    if ($tmpName === '' || !is_uploaded_file($tmpName)) {
        throw new RuntimeException('Tệp ảnh không hợp lệ.');
    }

    $size = (int) ($file['size'] ?? 0);
    $maxSize = 5 * 1024 * 1024;
    if ($size <= 0 || $size > $maxSize) {
        throw new RuntimeException('Ảnh tải lên phải nhỏ hơn 5MB.');
    }

    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $extension = '';

    if (function_exists('finfo_open')) {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        if ($finfo) {
            $mime = (string) finfo_file($finfo, $tmpName);
            finfo_close($finfo);

            $mimeToExt = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/gif' => 'gif',
                'image/webp' => 'webp',
            ];

            if (isset($mimeToExt[$mime])) {
                $extension = $mimeToExt[$mime];
            }
        }
    }

    if ($extension === '') {
        $originalName = (string) ($file['name'] ?? '');
        $extension = strtolower((string) pathinfo($originalName, PATHINFO_EXTENSION));
    }

    if (!in_array($extension, $allowedExtensions, true)) {
        throw new RuntimeException('Chỉ cho phép ảnh định dạng JPG, PNG, GIF hoặc WEBP.');
    }

    if ($extension === 'jpeg') {
        $extension = 'jpg';
    }

    $uploadDir = $projectRoot . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'products';
    if (!is_dir($uploadDir) && !mkdir($uploadDir, 0775, true) && !is_dir($uploadDir)) {
        throw new RuntimeException('Không thể tạo thư mục lưu ảnh sản phẩm.');
    }

    try {
        $suffix = bin2hex(random_bytes(4));
    } catch (Throwable $exception) {
        $suffix = substr(md5((string) microtime(true)), 0, 8);
    }

    $fileName = 'product-' . date('YmdHis') . '-' . $suffix . '.' . $extension;
    $destinationPath = $uploadDir . DIRECTORY_SEPARATOR . $fileName;

    if (!move_uploaded_file($tmpName, $destinationPath)) {
        throw new RuntimeException('Không thể lưu ảnh lên máy chủ.');
    }

    return '/uploads/products/' . $fileName;
}

function normalizeCodeValue(string $value): string
{
    $normalized = lowerCaseSafe(trim($value));
    if ($normalized === '') {
        return '';
    }

    $normalized = str_replace(['-', ' '], '_', $normalized);

    return (string) preg_replace('/_+/u', '_', $normalized);
}

function isAdminRoleValue(string $role): bool
{
    $normalized = normalizeCodeValue($role);

    return in_array($normalized, ['admin', 'administrator', 'superadmin', 'super_admin', 'quan_tri', '1', 'true', 'yes'], true);
}

function translateProductStatus(string $status): string
{
    $normalized = normalizeCodeValue($status);

    return match ($normalized) {
        'published', 'active' => 'Đang bán',
        'inactive' => 'Ngừng bán',
        'draft' => 'Nháp',
        'out_of_stock' => 'Hết hàng',
        'coming_soon' => 'Sắp mở bán',
        default => $status !== '' ? (string) $status : 'Chưa cập nhật',
    };
}

function translateOrderStatus(string $status): string
{
    $normalized = normalizeCodeValue($status);

    return match ($normalized) {
        'pending' => 'Chờ xác nhận',
        'processing' => 'Đang xử lý',
        'shipping', 'delivering', 'shipped' => 'Đang giao',
        'completed', 'done', 'success' => 'Hoàn tất',
        'cancelled', 'canceled' => 'Đã hủy',
        default => $status !== '' ? (string) $status : 'Chưa cập nhật',
    };
}

function translatePublishStatus(string $status): string
{
    $normalized = normalizeCodeValue($status);

    return match ($normalized) {
        'published', 'active' => 'Đang hiển thị',
        'draft' => 'Nháp',
        'inactive' => 'Đã ẩn',
        default => $status !== '' ? (string) $status : 'Chưa cập nhật',
    };
}

function translateUserRole(string $role): string
{
    return isAdminRoleValue($role) ? 'Quản trị viên' : 'Người dùng';
}

function resolveUserRoleFromDatabase(string $projectRoot, ?array $currentUser): ?string
{
    if (!is_array($currentUser) || empty($currentUser)) {
        return null;
    }

    $pdo = getDatabaseConnection($projectRoot);
    if (!$pdo) {
        return null;
    }

    $userId = (int) ($currentUser['id'] ?? 0);
    $username = trim((string) ($currentUser['username'] ?? ''));
    $email = trim((string) ($currentUser['email'] ?? ''));

    try {
        if ($userId > 0) {
            $statement = $pdo->prepare('SELECT role FROM users WHERE id = :id AND deleted_at IS NULL LIMIT 1');
            $statement->execute(['id' => $userId]);
            $role = $statement->fetchColumn();

            if ($role !== false && trim((string) $role) !== '') {
                return (string) $role;
            }
        }

        if ($username !== '') {
            $statement = $pdo->prepare('SELECT role FROM users WHERE username = :username AND deleted_at IS NULL LIMIT 1');
            $statement->execute(['username' => $username]);
            $role = $statement->fetchColumn();

            if ($role !== false && trim((string) $role) !== '') {
                return (string) $role;
            }
        }

        if ($email !== '') {
            $statement = $pdo->prepare('SELECT role FROM users WHERE email = :email AND deleted_at IS NULL LIMIT 1');
            $statement->execute(['email' => $email]);
            $role = $statement->fetchColumn();

            if ($role !== false && trim((string) $role) !== '') {
                return (string) $role;
            }
        }
    } catch (Throwable $exception) {
        return null;
    }

    return null;
}
