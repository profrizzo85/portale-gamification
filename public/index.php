<?php
declare(strict_types=1);

use App\Auth;
use App\Controllers\AuthController;
use App\Controllers\BadgeController;
use App\Controllers\ClassController;
use App\Controllers\ExportController;
use App\Controllers\StudentController;

require dirname(__DIR__) . '/src/Database.php';
require dirname(__DIR__) . '/src/Auth.php';
require dirname(__DIR__) . '/src/helpers.php';
require dirname(__DIR__) . '/src/Controllers/AuthController.php';
require dirname(__DIR__) . '/src/Controllers/ClassController.php';
require dirname(__DIR__) . '/src/Controllers/StudentController.php';
require dirname(__DIR__) . '/src/Controllers/BadgeController.php';
require dirname(__DIR__) . '/src/Controllers/ExportController.php';

$debug = getenv('APP_DEBUG') === '1';
ini_set('display_errors', $debug ? '1' : '0');
error_reporting(E_ALL);

set_exception_handler(function (Throwable $e) use ($debug): void {
    http_response_code(500);
    $message = $debug ? $e->getMessage() : 'Si è verificato un errore interno.';
    if (function_exists('wants_json') && wants_json()) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => false, 'error' => $message], JSON_UNESCAPED_UNICODE);
        exit;
    }
    echo '<!doctype html><html lang="it"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Errore</title>';
    echo '<style>body{font-family:system-ui,sans-serif;padding:2rem;max-width:700px;margin:2rem auto;line-height:1.5} .box{background:#fff3f3;border:1px solid #fecaca;padding:1rem 1.25rem;border-radius:10px}</style></head><body>';
    echo '<h1>Errore interno</h1><div class="box"><p>' . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . '</p></div><p><a href="/">Torna alla home</a></p></body></html>';
    exit;
});

Auth::start();
// Inizializza il DB al primo avvio (crea file e tabelle)
\App\Database::pdo();

$method = request_method();
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$path = is_string($path) ? rawurldecode($path) : '/';
$path = rtrim($path, '/');
if ($path === '') {
    $path = '/';
}

$auth = new AuthController();
$classes = new ClassController();
$students = new StudentController();
$badges = new BadgeController();
$export = new ExportController();

// --- Rotte pubbliche ---
if ($method === 'GET' && $path === '/login') {
    $auth->showLogin();
    return;
}
if ($method === 'POST' && $path === '/login') {
    $auth->login();
    return;
}
if ($method === 'GET' && preg_match('#^/student/([A-Za-z0-9_-]+)$#', $path, $m)) {
    $students->publicPage($m[1]);
    return;
}

// Logout (richiede POST + CSRF, ma anche sessione attiva)
if ($method === 'POST' && $path === '/logout') {
    $auth->logout();
    return;
}

// --- Da qui in poi: area docente protetta ---
if (!Auth::check()) {
    // Per richieste GET salva destinazione? (semplice: vai al login)
    if (wants_json()) {
        json_response(['ok' => false, 'error' => 'Autenticazione richiesta.'], 401);
    }
    redirect('/login');
}

// Classi
if ($method === 'GET' && $path === '/') {
    $classes->index();
    return;
}
if ($method === 'POST' && $path === '/classes') {
    $classes->create();
    return;
}
if ($method === 'GET' && preg_match('#^/class/([a-f0-9]+)$#', $path, $m)) {
    $classes->show($m[1]);
    return;
}
if ($method === 'POST' && preg_match('#^/class/([a-f0-9]+)/update$#', $path, $m)) {
    $classes->update($m[1]);
    return;
}
if ($method === 'POST' && preg_match('#^/class/([a-f0-9]+)/delete$#', $path, $m)) {
    $classes->delete($m[1]);
    return;
}

// Studenti
if ($method === 'POST' && preg_match('#^/class/([a-f0-9]+)/students$#', $path, $m)) {
    $students->create($m[1]);
    return;
}
if ($method === 'POST' && preg_match('#^/class/([a-f0-9]+)/students/([A-Za-z0-9_-]+)/delete$#', $path, $m)) {
    $students->delete($m[1], $m[2]);
    return;
}
if ($method === 'POST' && preg_match('#^/class/([a-f0-9]+)/assign$#', $path, $m)) {
    $students->assignBadge($m[1]);
    return;
}
if ($method === 'POST' && preg_match('#^/class/([a-f0-9]+)/students/([A-Za-z0-9_-]+)/badges/([a-f0-9]+)/remove$#', $path, $m)) {
    $students->removeBadge($m[1], $m[2], $m[3]);
    return;
}

// Badge
if ($method === 'GET' && $path === '/badges') {
    $badges->index();
    return;
}
if ($method === 'POST' && $path === '/badges') {
    $badges->create();
    return;
}
if ($method === 'POST' && preg_match('#^/badges/([a-f0-9]+)/update$#', $path, $m)) {
    $badges->update($m[1]);
    return;
}
if ($method === 'POST' && preg_match('#^/badges/([a-f0-9]+)/delete$#', $path, $m)) {
    $badges->delete($m[1]);
    return;
}

// Export
if ($method === 'GET' && preg_match('#^/class/([a-f0-9]+)/export/csv$#', $path, $m)) {
    $export->exportCsv($m[1]);
    return;
}
if ($method === 'GET' && preg_match('#^/class/([a-f0-9]+)/export/print$#', $path, $m)) {
    $export->printCards($m[1]);
    return;
}

not_found();
