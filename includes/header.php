<?php
// === TEMPLATE HEADER & NAVIGASI DINAMIS 3 SEGMEN ===
declare(strict_types=1);

require_once __DIR__ . '/auth.php';

$pageTitle = $pageTitle ?? 'Atelier Galeri Seni';
$user = current_user();
$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> — Atelier Galeri Seni</title>
    <link rel="stylesheet" href="<?= e(base_url('assets/css/style.css')) ?>">
</head>
<body>
    <!-- === NAVBAR UTAMA === -->
    <header class="navbar">
        <div class="container nav-inner">
            <a href="<?= e(base_url('index.php')) ?>" class="brand">
                <span class="brand-mark">A</span>
                <span>Atelier Galeri</span>
            </a>

            <button class="nav-toggle" id="navToggle" aria-label="Buka menu">&#9776;</button>

            <nav class="nav-links" id="navLinks">
                <?php if (!$user): ?>
                    <!-- Menu Segmen 1: User Tamu -->
                    <a href="<?= e(base_url('pages/tamu/dashboard.php')) ?>">Dashboard</a>
                    <a href="<?= e(base_url('pages/tamu/profil.php')) ?>">Profil</a>
                    <a href="<?= e(base_url('pages/tamu/gallery.php')) ?>">Gallery</a>
                    <a href="<?= e(base_url('pages/tamu/contact.php')) ?>">Contact Us</a>
                    <a href="<?= e(base_url('pages/tamu/register.php')) ?>">Register</a>
                    <button type="button" class="btn btn-primary btn-sm" id="openLoginModal">Login</button>
                <?php elseif ($user['role'] === 'user'): ?>
                    <!-- Menu Segmen 2: User Login -->
                    <a href="<?= e(base_url('pages/tamu/gallery.php')) ?>">Jelajah Galeri</a>
                    <a href="<?= e(base_url('pages/user/dashboard.php')) ?>">Dashboard User</a>
                    <a href="<?= e(base_url('pages/user/profil.php')) ?>">Edit Profil</a>
                    <a href="<?= e(base_url('pages/user/galeri_crud.php')) ?>">Kelola Galeri</a>
                    <a href="<?= e(base_url('pages/user/artikel_crud.php')) ?>">Kelola Artikel</a>
                    <a href="<?= e(base_url('api/logout.php')) ?>" class="btn btn-outline btn-sm">Logout (<?= e($user['nama']) ?>)</a>
                <?php else: ?>
                    <!-- Menu Segmen 3: Admin -->
                    <a href="<?= e(base_url('pages/admin/dashboard.php')) ?>">Dashboard Admin</a>
                    <a href="<?= e(base_url('pages/admin/laporan.php')) ?>">Laporan &amp; Grafik</a>
                    <a href="<?= e(base_url('pages/admin/user_crud.php')) ?>">CRUD User</a>
                    <a href="<?= e(base_url('pages/admin/artikel_crud.php')) ?>">CRUD Artikel</a>
                    <a href="<?= e(base_url('pages/admin/gambar_crud.php')) ?>">CRUD Gambar</a>
                    <a href="<?= e(base_url('api/logout.php')) ?>" class="btn btn-outline btn-sm">Logout (Admin)</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <!-- === MODAL LOGIN UNTUK USER TAMU === -->
    <?php if (!$user): ?>
    <div class="modal-backdrop" id="loginModal" aria-hidden="true">
        <div class="modal-card">
            <div class="modal-header">
                <h3>Masuk ke Akun Galeri</h3>
                <button type="button" class="modal-close" id="closeLoginModal">&times;</button>
            </div>
            <form action="<?= e(base_url('api/login.php')) ?>" method="POST" class="form-stack">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <div class="form-group">
                    <label for="login_email">Email</label>
                    <input type="email" id="login_email" name="email" placeholder="nama@email.com" required>
                </div>
                <div class="form-group">
                    <label for="login_password">Password</label>
                    <input type="password" id="login_password" name="password" placeholder="Masukkan password" required>
                </div>
                <button type="submit" class="btn btn-primary btn-block">Masuk</button>
                <p class="text-muted text-center">
                    Belum punya akun? <a href="<?= e(base_url('pages/tamu/register.php')) ?>">Daftar di sini</a>
                </p>
            </form>
        </div>
    </div>
    <?php endif; ?>

    <main class="container main-content">
        <?php if ($flash): ?>
            <div class="alert alert-<?= e($flash['type']) ?>">
                <?= e($flash['message']) ?>
            </div>
        <?php endif; ?>
