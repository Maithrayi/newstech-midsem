<?php
declare(strict_types=1);

session_start();
$config = require __DIR__ . '/config.php';

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function db(): PDO
{
    global $config;
    static $pdo;
    if (!$pdo) {
        $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', $config['db_host'], $config['db_port'], $config['db_name']);
        $pdo = new PDO($dsn, $config['db_user'], $config['db_password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
    return $pdo;
}

function url(array $query = []): string
{
    global $config;
    $base = $config['app_url'];
    $path = $base !== '' ? $base . '/index.php' : 'index.php';
    return $path . ($query ? '?' . http_build_query($query) : '');
}

function redirectTo(array $query = []): never
{
    header('Location: ' . url($query));
    exit;
}

function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrfField(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrfToken()) . '">';
}

function verifyCsrf(): void
{
    if (!hash_equals(csrfToken(), (string) ($_POST['csrf_token'] ?? ''))) {
        http_response_code(419);
        exit('Your form session expired. Go back, refresh the page, and try again.');
    }
}

function currentAdmin(): ?array
{
    return $_SESSION['admin'] ?? null;
}

function requireAdmin(): void
{
    if (!currentAdmin()) {
        $_SESSION['flash'] = ['type' => 'warning', 'message' => 'Sign in to open the editor desk.'];
        redirectTo(['page' => 'login']);
    }
}

function flashMessage(): ?array
{
    $message = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $message;
}

function categories(): array
{
    return db()->query('SELECT id, name, slug FROM categories ORDER BY name')->fetchAll();
}

function render(string $view, array $data = []): void
{
    extract($data, EXTR_SKIP);
    $viewFile = __DIR__ . '/views/' . $view . '.php';
    require __DIR__ . '/views/layout.php';
}

function excerpt(string $text, int $length = 145): string
{
    $plain = trim(strip_tags($text));
    return mb_strlen($plain) > $length ? mb_substr($plain, 0, $length - 1) . '…' : $plain;
}

function storeUploadedImage(array $file): ?string
{
    global $config;
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK || ($file['size'] ?? 0) > $config['upload_max_bytes']) {
        throw new RuntimeException('The image could not be uploaded or is larger than 5 MB.');
    }
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    $extensions = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    if (!isset($extensions[$mime])) {
        throw new RuntimeException('Choose a JPG, PNG, or WebP image.');
    }
    $filename = bin2hex(random_bytes(16)) . '.' . $extensions[$mime];
    $target = dirname(__DIR__) . '/uploads/' . $filename;
    if (!move_uploaded_file($file['tmp_name'], $target)) {
        throw new RuntimeException('The image could not be saved. Check that the uploads folder is writable.');
    }
    return $filename;
}
