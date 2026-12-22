<?php
declare(strict_types=1);

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function base_url(): string
{
    $configured = getenv('APP_BASE_URL');
    if (is_string($configured) && $configured !== '') {
        return rtrim($configured, '/');
    }

    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    $scheme = $https ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    return $scheme . '://' . $host;
}

function redirect(string $path): never
{
    header('Location: ' . $path);
    exit;
}

function flash_set(string $key, string $message): void
{
    \App\Auth::start();
    $_SESSION['flash'][$key] = $message;
}

function flash_get(string $key): ?string
{
    \App\Auth::start();
    if (!isset($_SESSION['flash'][$key])) {
        return null;
    }
    $msg = $_SESSION['flash'][$key];
    unset($_SESSION['flash'][$key]);
    return is_string($msg) ? $msg : null;
}

function old(string $key, string $default = ''): string
{
    \App\Auth::start();
    $value = $_SESSION['old'][$key] ?? $default;
    return is_string($value) ? $value : $default;
}

function set_old(array $data): void
{
    \App\Auth::start();
    $_SESSION['old'] = $data;
}

function clear_old(): void
{
    \App\Auth::start();
    unset($_SESSION['old']);
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(\App\Auth::csrfToken()) . '">';
}

function method_field(string $method): string
{
    return '<input type="hidden" name="_method" value="' . e(strtoupper($method)) . '">';
}

function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

function request_method(): string
{
    $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
    if ($method === 'POST') {
        $override = $_POST['_method'] ?? '';
        if (is_string($override) && $override !== '') {
            $method = strtoupper($override);
        }
    }
    return $method;
}

function json_response(array $payload, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function require_csrf_or_fail(): void
{
    $token = $_POST['_csrf'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null;
    if (!\App\Auth::verifyCsrf(is_string($token) ? $token : null)) {
        if (wants_json()) {
            json_response(['ok' => false, 'error' => 'Token CSRF non valido. Ricarica la pagina.'], 403);
        }
        http_response_code(403);
        echo 'Token CSRF non valido.';
        exit;
    }
}

function wants_json(): bool
{
    $accept = $_SERVER['HTTP_ACCEPT'] ?? '';
    $xhr = $_SERVER['HTTP_X_REQUESTED_WITH'] ?? '';
    return str_contains($accept, 'application/json') || strtolower($xhr) === 'fetch' || strtolower($xhr) === 'xmlhttprequest';
}

function str_uuid(int $bytes = 4): string
{
    return strtoupper(bin2hex(random_bytes($bytes)));
}

function sanitize_hex_color(string $color): ?string
{
    $color = trim($color);
    if (preg_match('/^#[0-9A-Fa-f]{6}$/', $color)) {
        return strtoupper($color);
    }
    return null;
}

function slug_class_name(string $name): string
{
    $name = trim($name);
    $name = preg_replace('/[^A-Za-z0-9]+/', '', $name) ?? '';
    $name = strtoupper($name);
    if ($name === '') {
        $name = 'CLASSE';
    }
    return substr($name, 0, 20);
}

function format_datetime(string $sqliteDatetime): string
{
    try {
        $dt = new DateTimeImmutable($sqliteDatetime, new DateTimeZone('UTC'));
        return $dt->setTimezone(new DateTimeZone('Europe/Rome'))->format('d/m/Y H:i');
    } catch (Throwable $e) {
        return $sqliteDatetime;
    }
}

function not_found(string $message = 'Pagina non trovata.'): never
{
    http_response_code(404);
    $title = '404 - Non trovato';
    $contentView = __DIR__ . '/../views/errors/404.php';
    $errorMessage = $message;
    require __DIR__ . '/../views/layout.php';
    exit;
}
