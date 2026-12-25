<?php
// === SEGMEN 3 (ADMIN): DASHBOARD STATISTIK WEBSITE ===
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';

require_role('admin');

$pdo = getDB();

// === STATISTIK UTAMA UNTUK ADMIN ===
$totalUsers   = (int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
$totalGaleri  = (int) $pdo->query('SELECT COUNT(*) FROM galeri')->fetchColumn();
$totalArtikel = (int) $pdo->query('SELECT COUNT(*) FROM artikel')->fetchColumn();
$totalKontak  = (int) $pdo->query('SELECT COUNT(*) FROM kontak')->fetchColumn();

$recentUsers = $pdo->query('SELECT id, nama, npm, email, role, status, created_at FROM users ORDER BY created_at DESC LIMIT 5')->fetchAll();
$recentKontak = $pdo->query('SELECT * FROM kontak ORDER BY created_at DESC LIMIT 5')->fetchAll();

$pageTitle = 'Dashboard Admin';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="section-header">
    <h1>Dashboard Administrator</h1>
    <div class="actions-row">
        <a href="<?= e(base_url('pages/admin/laporan.php')) ?>" class="btn btn-primary btn-sm">Lihat Laporan &amp; Grafik</a>
        <a href="<?= e(base_url('pages/admin/user_crud.php')) ?>" class="btn btn-outline btn-sm">Kelola User</a>
    </div>
</div>

<!-- === KARTU STATISTIK === -->
<section class="grid grid-4">
    <div class="stat-card">
        <div class="text-muted">Total Pengguna</div>
        <div class="stat-value"><?= $totalUsers ?></div>
    </div>
    <div class="stat-card">
        <div class="text-muted">Total Karya Galeri</div>
        <div class="stat-value"><?= $totalGaleri ?></div>
    </div>
    <div class="stat-card">
        <div class="text-muted">Total Artikel</div>
        <div class="stat-value"><?= $totalArtikel ?></div>
    </div>
    <div class="stat-card">
        <div class="text-muted">Pesan Contact Us</div>
        <div class="stat-value"><?= $totalKontak ?></div>
    </div>
</section>

<div class="grid grid-2" style="margin-top:1.8rem;">
    <div>
        <h3 style="margin-bottom:0.8rem;">Pengguna Terbaru</h3>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Role</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentUsers as $u): ?>
                        <tr>
                            <td>
                                <strong><?= e($u['nama']) ?></strong><br>
                                <span class="text-muted"><?= e($u['email']) ?></span>
                            </td>
                            <td><span class="badge"><?= e($u['role']) ?></span></td>
                            <td><?= e($u['status']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div>
        <h3 style="margin-bottom:0.8rem;">Pesan Masuk Terbaru</h3>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Pengirim</th>
                        <th>Subjek</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($recentKontak)): ?>
                        <tr><td colspan="3" class="text-muted">Belum ada pesan Contact Us.</td></tr>
                    <?php else: ?>
                        <?php foreach ($recentKontak as $k): ?>
                            <tr>
                                <td>
                                    <strong><?= e($k['nama']) ?></strong><br>
                                    <span class="text-muted"><?= e($k['email']) ?></span>
                                </td>
                                <td><?= e($k['subjek']) ?></td>
                                <td class="text-muted"><?= date('d M Y', strtotime($k['created_at'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
