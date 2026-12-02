<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/header.php';
require_once __DIR__ . '/footer.php';
require_once __DIR__ . '/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function go(string $path): never { header('Location: ' . BASE . $path); exit; }

function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
    return $_SESSION['csrf'];
}
function csrf_field(): string { return '<input type="hidden" name="csrf" value="' . csrf_token() . '">'; }
function csrf_check(): void {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals($_SESSION['csrf'] ?? '', (string)($_POST['csrf'] ?? ''))) {
        http_response_code(419);
        header('Content-Type: application/json');
        exit(json_encode(['ok' => false, 'message' => 'Session expired. Please reload the page.']));
    }
}
if (PHP_SAPI !== 'cli') csrf_check();

function flash(?string $m = null, string $t = 'success') {
    if ($m !== null) { $_SESSION['flash'] = [$t, $m]; return null; }
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

/** Logged-in admin or customer row (with 'role' key), or null. */
function current_user(): ?array {
    static $u = false;
    if ($u === false) {
        $u = null;
        if (!empty($_SESSION['uid']) && !empty($_SESSION['role'])) {
            $table = $_SESSION['role'] === 'admin' ? 'admins' : 'customers';   // fixed whitelist
            $s = db()->prepare("SELECT * FROM $table WHERE id=?");
            $s->execute([$_SESSION['uid']]);
            $u = $s->fetch() ?: null;
            if ($u) {
                $u['role'] = $_SESSION['role'];
                if (($u['status'] ?? 'active') === 'blocked') { $u = null; unset($_SESSION['uid'], $_SESSION['role']); }
            }
        }
    }
    return $u;
}
function require_customer(): array {
    $u = current_user();
    if (!$u) go('/auth/login.php');
    if ($u['role'] !== 'customer') go('/admin/dashboard.php');
    return $u;
}
function require_admin(): array {
    $u = current_user();
    if (!$u) go('/auth/login.php?role=admin');
    if ($u['role'] !== 'admin') { http_response_code(403); exit('Access denied: administrators only.'); }
    return $u;
}
