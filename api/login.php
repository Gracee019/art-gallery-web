<?php
// === ENDPOINT PROSES LOGIN USER & ADMIN ===
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('pages/tamu/dashboard.php');
}

// === VALIDASI CSRF TOKEN ===
if (!verify_csrf($_POST['csrf_token'] ?? null)) {
    set_flash('error', 'Sesi formulir tidak valid. Silakan coba lagi.');
    redirect('pages/tamu/dashboard.php');
}

$email = trim((string) ($_POST['email'] ?? ''));
$password = (string) ($_POST['password'] ?? '');

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
    set_flash('error', 'Email dan password wajib diisi dengan benar.');
    redirect('pages/tamu/dashboard.php');
}

// === QUERY USER BERDASARKAN EMAIL ===
$pdo = getDB();
$stmt = $pdo->prepare('SELECT id, nama, npm, email, password, foto, role, status FROM users WHERE email = :email LIMIT 1');
$stmt->execute(['email' => $email]);
$user = $stmt->fetch();

if (!$user || !password_verify($password, $user['password'])) {
    set_flash('error', 'Email atau password salah.');
    redirect('pages/tamu/dashboard.php');
}

if ($user['status'] !== 'aktif') {
    set_flash('error', 'Akun Anda sedang dinonaktifkan oleh Admin.');
    redirect('pages/tamu/dashboard.php');
}

// === SIMPAN DATA USER KE SESSION ===
session_regenerate_id(true);
$_SESSION['user'] = [
    'id'    => (int) $user['id'],
    'nama'  => $user['nama'],
    'npm'   => $user['npm'],
    'email' => $user['email'],
    'foto'  => $user['foto'],
    'role'  => $user['role'],
];

set_flash('success', 'Selamat datang kembali, ' . $user['nama'] . '!');
if ($user['role'] === 'admin') {
    redirect('pages/admin/dashboard.php');
}
redirect('pages/user/dashboard.php');
