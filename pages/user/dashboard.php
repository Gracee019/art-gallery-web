<?php
// === SEGMEN 2 (USER LOGIN): DASHBOARD PROFIL USER ===
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';

require_role('user');

$pdo = getDB();
$sessionUser = current_user();
$userId = (int) $sessionUser['id'];

// === AMBIL DATA PROFIL TERBARU DARI DATABASE ===
$stmt = $pdo->prepare('SELECT id, nama, npm, alamat, telp, email, foto, created_at FROM users WHERE id = :id LIMIT 1');
$stmt->execute(['id' => $userId]);
$profil = $stmt->fetch();

// === HITUNG TOTAL KARYA & ARTIKEL MILIK USER ===
$stmtGaleri = $pdo->prepare('SELECT COUNT(*) FROM galeri WHERE user_id = :id');
$stmtGaleri->execute(['id' => $userId]);
$totalKarya = (int) $stmtGaleri->fetchColumn();

$stmtArtikel = $pdo->prepare('SELECT COUNT(*) FROM artikel WHERE user_id = :id');
$stmtArtikel->execute(['id' => $userId]);
$totalArtikel = (int) $stmtArtikel->fetchColumn();

$pageTitle = 'Dashboard User';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="section-header">
    <h1>Dashboard Seniman</h1>
    <div class="actions-row">
        <a href="<?= e(base_url('pages/user/profil.php')) ?>" class="btn btn-outline btn-sm">Edit Profil</a>
        <a href="<?= e(base_url('pages/user/galeri_crud.php')) ?>" class="btn btn-primary btn-sm">+ Kelola Galeri</a>
        <a href="<?= e(base_url('pages/user/artikel_crud.php')) ?>" class="btn btn-accent btn-sm">+ Kelola Artikel</a>
    </div>
</div>

<div class="grid grid-2">
    <div class="card">
        <div class="card-body" style="display:flex; gap:1.25rem; align-items:center; flex-wrap:wrap;">
            <?php if (!empty($profil['foto'])): ?>
                <img class="avatar-lg" src="<?= e(base_url('uploads/profiles/' . $profil['foto'])) ?>" alt="<?= e($profil['nama']) ?>">
            <?php else: ?>
                <div class="avatar-lg" style="display:grid; place-items:center; background:var(--surface-alt); font-weight:800; font-size:2rem;">
                    <?= e(strtoupper(substr($profil['nama'] ?? 'U', 0, 1))) ?>
                </div>
            <?php endif; ?>
            <div>
                <h2><?= e($profil['nama'] ?? '') ?></h2>
                <p class="text-muted">NPM: <?= e($profil['npm'] ?? '') ?></p>
                <p class="text-muted">Email: <?= e($profil['email'] ?? '') ?></p>
                <p class="text-muted">Telepon: <?= e($profil['telp'] ?? '') ?></p>
                <p class="text-muted">Alamat: <?= e($profil['alamat'] ?? '') ?></p>
            </div>
        </div>
    </div>

    <div class="grid grid-2">
        <div class="stat-card">
            <div class="text-muted">Karya Galeri Saya</div>
            <div class="stat-value"><?= $totalKarya ?></div>
            <a href="<?= e(base_url('pages/user/galeri_crud.php')) ?>">Kelola karya &rarr;</a>
        </div>
        <div class="stat-card">
            <div class="text-muted">Artikel Saya</div>
            <div class="stat-value"><?= $totalArtikel ?></div>
            <a href="<?= e(base_url('pages/user/artikel_crud.php')) ?>">Kelola artikel &rarr;</a>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
