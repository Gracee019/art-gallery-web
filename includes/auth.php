<?php
// === MANAJEMEN SESSION, AUTENTIKASI, OTORISASI ROLE, & CSRF ===
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/functions.php';

/**
 * Mengecek apakah user sudah login.
 */
function is_logged_in(): bool
{
    return isset($_SESSION['user']) && !empty($_SESSION['user']['id']);
}

/**
 * Mengambil data user dari session.
 */
function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

/**
 * Memastikan halaman hanya bisa diakses oleh user yang sudah login.
 */
function require_login(): void
{
    if (!is_logged_in()) {
        set_flash('error', 'Silakan login terlebih dahulu untuk mengakses halaman ini.');
        redirect('pages/tamu/dashboard.php');
    }
}

/**
 * Memastikan halaman hanya bisa diakses oleh role tertentu ('user' atau 'admin').
 */
function require_role(string $role): void
{
    require_login();
    $user = current_user();
    if (($user['role'] ?? '') !== $role) {
        set_flash('error', 'Anda tidak memiliki hak akses ke halaman tersebut.');
        if (($user['role'] ?? '') === 'admin') {
            redirect('pages/admin/dashboard.php');
        }
        redirect('pages/user/dashboard.php');
    }
}

/**
 * Menghasilkan token CSRF untuk form.
 */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Memvalidasi token CSRF pada request POST.
 */
function verify_csrf(?string $token): bool
{
    return !empty($token)
        && !empty($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}
