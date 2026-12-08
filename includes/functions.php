<?php
require_once __DIR__ . '/../config/database.php';
date_default_timezone_set('Asia/Dhaka');

if (session_status() !== PHP_SESSION_ACTIVE) {
    $isHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function text_length(string $value): int
{
    if (function_exists('mb_strlen')) return mb_strlen($value, 'UTF-8');
    $length = iconv_strlen($value, 'UTF-8');
    return $length === false ? strlen($value) : $length;
}

function text_excerpt(string $value, int $maxLength): string
{
    if (function_exists('mb_strimwidth')) return mb_strimwidth($value, 0, $maxLength, '…', 'UTF-8');
    $length = iconv_strlen($value, 'UTF-8');
    if ($length === false || $length <= $maxLength) return $value;
    return iconv_substr($value, 0, max(0, $maxLength - 1), 'UTF-8') . '…';
}

function url(string $path = ''): string
{
    $base = rtrim(dirname(dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/\\');
    if ($base === '.' || $base === '/') {
        $base = '';
    }
    // Root-level pages have one dirname too many removed; normalize the project base.
    $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/');
    $segments = explode('/', trim($script, '/'));
    $project = $segments[0] ?? '';
    $base = $project !== '' ? '/' . $project : '';
    return $base . ($path !== '' ? '/' . ltrim($path, '/') : '/');
}

function redirect(string $path): never
{
    header('Location: ' . url($path));
    exit;
}

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function is_logged_in(): bool
{
    return current_user() !== null;
}

function is_admin(): bool
{
    return is_logged_in() && (current_user()['role'] ?? '') === 'admin';
}

function require_login(): void
{
    if (!is_logged_in()) {
        flash('info', 'Please sign in to continue.');
        redirect('login.php');
    }
}

function require_admin(): void
{
    if (!is_admin()) {
        http_response_code(403);
        exit('403 - You do not have permission to access this page.');
    }
}

function csrf_token(): string
{
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf'];
}

function verify_csrf(): void
{
    $submitted = $_POST['_token'] ?? '';
    if (!is_string($submitted) || !hash_equals(csrf_token(), $submitted)) {
        http_response_code(419);
        exit('Your session token has expired. Go back, refresh the page, and try again.');
    }
}

function flash(string $type, string $message): void
{
    $_SESSION['_flash'] = ['type' => $type, 'message' => $message];
}

function get_flash(): ?array
{
    $message = $_SESSION['_flash'] ?? null;
    unset($_SESSION['_flash']);
    return $message;
}

function format_date(string $date, string $format = 'D, M j, Y'): string
{
    return date($format, strtotime($date));
}

function format_time(string $date): string
{
    return date('g:i A', strtotime($date));
}

function category_icon(string $category): string
{
    $icons = [
        'Technology' => '⌘',
        'Career' => '↗',
        'Culture' => '✳',
        'Sports' => '◎',
        'Workshop' => '✦',
        'Community' => '◈',
    ];
    return $icons[$category] ?? '✦';
}

function active_registration_count(PDO $pdo, int $eventId): int
{
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM registrations WHERE event_id = ? AND status = 'active'");
    $stmt->execute([$eventId]);
    return (int) $stmt->fetchColumn();
}
