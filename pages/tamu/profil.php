<?php
// === SEGMEN 1 (TAMU): PROFIL GALERI ===
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';

$pageTitle = 'Profil Galeri';
require_once __DIR__ . '/../../includes/header.php';

$pdo = getDB();
$profil = $pdo->query('SELECT * FROM profil_web ORDER BY id ASC LIMIT 1')->fetch();
?>

<div class="section-header">
    <h1>Profil <?= e($profil['nama_galeri'] ?? 'Atelier Galeri Seni') ?></h1>
</div>

<?php if ($profil): ?>
<div class="grid grid-2">
    <div class="card">
        <div class="card-body">
            <h3>Tentang Kami</h3>
            <p class="text-muted" style="margin-bottom:0.8rem;"><?= e($profil['tagline']) ?></p>
            <p><?= nl2br(e($profil['deskripsi'])) ?></p>
            <hr style="margin:1.2rem 0; border:none; border-top:1px solid var(--border);">
            <h4>Alamat &amp; Kontak Kurator</h4>
            <p class="text-muted">Alamat: <?= e($profil['alamat']) ?></p>
            <p class="text-muted">Email: <?= e($profil['email_kontak']) ?></p>
            <p class="text-muted">Telepon: <?= e($profil['telp_kontak']) ?></p>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <h3>Visi</h3>
            <p style="margin-bottom:1.2rem;"><?= nl2br(e($profil['visi'])) ?></p>
            <h3>Misi</h3>
            <p><?= nl2br(e($profil['misi'])) ?></p>
        </div>
    </div>
</div>
<?php else: ?>
<div class="card"><div class="card-body text-muted">Data profil galeri belum tersedia.</div></div>
<?php endif; ?>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
