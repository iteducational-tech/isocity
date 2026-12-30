<?php
/**
 * ISO CITY — Admin Authentication Helpers
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/** Check if an admin is currently logged in */
function isAdminLoggedIn(): bool
{
    return !empty($_SESSION['admin_id']);
}

/** Redirect to login if not authenticated */
function requireAdminLogin(): void
{
    if (!isAdminLoggedIn()) {
        $base = getAdminBaseUrl();
        header("Location: {$base}/login.php");
        exit;
    }
}

/** Return current admin info from session */
function getCurrentAdmin(): array
{
    return [
        'id'    => $_SESSION['admin_id']    ?? 0,
        'name'  => $_SESSION['admin_name']  ?? 'Admin',
        'email' => $_SESSION['admin_email'] ?? '',
        'role'  => $_SESSION['admin_role']  ?? 'admin',
    ];
}

/** Populate session after successful login */
function adminLogin(array $admin): void
{
    session_regenerate_id(true);
    $_SESSION['admin_id']    = $admin['id'];
    $_SESSION['admin_name']  = $admin['name'];
    $_SESSION['admin_email'] = $admin['email'];
    $_SESSION['admin_role']  = $admin['role'];
}

/** Destroy session on logout */
function adminLogout(): void
{
    session_unset();
    session_destroy();
}

// ── CSRF ──────────────────────────────────────────────────

/** Generate (or return existing) CSRF token */
function getCsrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/** Verify submitted CSRF token */
function verifyCsrfToken(string $token): bool
{
    return !empty($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

/** Return base URL for /admin directory */
function getAdminBaseUrl(): string
{
    $proto = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host  = $_SERVER['HTTP_HOST'];
    $script = $_SERVER['SCRIPT_NAME'];
    $pos = strpos($script, '/admin');
    $base = ($pos !== false) ? substr($script, 0, $pos) : '';
    return $proto . '://' . $host . $base . '/admin';
}
