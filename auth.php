
<?php


require_once __DIR__ . '/functions.php';

/**
 * بررسی ورود مدیر
 */
function isLoggedIn(): bool
{
    return isset($_SESSION['admin_logged_in'])
        && $_SESSION['admin_logged_in'] === true
        && is_file(INSTALL_LOCK);
}

/**
 * جلوگیری از دسترسی کاربران عادی
 */
function requireLogin(): void
{
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

/**
 * تولید توکن امنیتی
 */
function generateCsrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(
            random_bytes(32)
        );
    }

    return $_SESSION['csrf_token'];
}

/**
 * بررسی توکن امنیتی
 */
function verifyCsrfToken(?string $token): bool
{
    return is_string($token)
        && isset($_SESSION['csrf_token'])
        && hash_equals(
            $_SESSION['csrf_token'],
            $token
        );
}

/**
 * خروج مدیر
 */
function logoutAdmin(): void
{
    unset(
        $_SESSION['admin_logged_in'],
        $_SESSION['csrf_token']
    );

    session_regenerate_id(true);
}
