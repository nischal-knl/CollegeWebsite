<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

if (session_status() === PHP_SESSION_NONE) {
    $secure = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => $secure,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function admin_is_logged_in(): bool
{
    return isset($_SESSION['admin_id'], $_SESSION['admin_email']);
}

function admin_require_login(): void
{
    if (!admin_is_logged_in()) {
        header('Location: login');
        exit;
    }
}

function admin_login(array $admin): void
{
    session_regenerate_id(true);
    $_SESSION['admin_id'] = (int)$admin['id'];
    $_SESSION['admin_email'] = (string)$admin['email'];
}

function admin_logout(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            (bool)$params['secure'],
            (bool)$params['httponly']
        );
    }

    session_destroy();
}

function valid_admin_password(string $inputPassword, string $storedPassword): bool
{
    // Primary mode: hashed password from password_hash().
    if (password_verify($inputPassword, $storedPassword)) {
        return true;
    }

    // Optional fallback for existing plain-text rows during migration.
    return hash_equals($storedPassword, $inputPassword);
}

function admin_h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function admin_csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return (string)$_SESSION['csrf_token'];
}

function admin_verify_csrf(?string $token): bool
{
    if (!isset($_SESSION['csrf_token']) || $token === null) {
        return false;
    }
    return hash_equals((string)$_SESSION['csrf_token'], $token);
}

function admin_log_activity(string $action, string $entityType, ?int $entityId = null, string $details = ''): void
{
    try {
        $pdo = get_pdo();
        $stmt = $pdo->prepare(
            'INSERT INTO admin_activity_logs (admin_id, admin_email, action, entity_type, entity_id, details)
             VALUES (:admin_id, :admin_email, :action, :entity_type, :entity_id, :details)'
        );
        $stmt->execute([
            'admin_id' => (int)($_SESSION['admin_id'] ?? 0),
            'admin_email' => (string)($_SESSION['admin_email'] ?? ''),
            'action' => $action,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'details' => $details !== '' ? $details : null,
        ]);
    } catch (Throwable $e) {
        // Keep app flow working if logging table is not yet created.
    }
}
