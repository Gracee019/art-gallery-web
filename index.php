<?php
// === ROUTER UTAMA APLIKASI (MENGARAHKAN SESUAI SEGMEN ROLE) ===
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

$user = current_user();

if ($user) {
    if ($user['role'] === 'admin') {
        redirect('pages/admin/dashboard.php');
    }
    redirect('pages/user/dashboard.php');
}

redirect('pages/tamu/dashboard.php');
