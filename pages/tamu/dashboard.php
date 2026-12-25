<?php
// === SEGMEN 1 (TAMU): DASHBOARD PUBLIK ===
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';

$pageTitle = 'Beranda Galeri';
require_once __DIR__ . '/../../includes/header.php';

$pdo = getDB();

// === AMBIL STATISTIK RINGKAS PUBLIK ===
$totalKarya = (int) $pdo->query('SELECT COUNT(*) FROM galeri')->fetchColumn();
$totalSeniman = (int) $pdo->query('SELECT COUNT(*) FROM users WHERE role = "user" AND status = "aktif"')->fetchColumn();
$totalArtikel = (int) $pdo->query('SELECT COUNT(*) FROM artikel WHERE status = "published"')->fetchColumn();

// === AMBIL 6 KARYA TERBARU ===
$karyaTerbaru = $pdo->query(
    'SELECT g.*, u.nama AS pembuat
     FROM galeri g
     JOIN users u ON u.id = g.user_id
     ORDER BY g.created_at DESC
     LIMIT 6'
)->fetchAll();

// === AMBIL 3 ARTIKEL TERBARU ===
$artikelTerbaru = $pdo->query(
    'SELECT a.*, u.nama AS penulis
     FROM artikel a
     JOIN users u ON u.id = a.user_id
     WHERE a.status = "published"
     ORDER BY a.created_at DESC
     LIMIT 3'
)->fetchAll();
?>

<section class="hero">
    <div>
        <h1>Atelier Galeri Seni Digital</h1>
        <p>Jelajahi karya lukisan, ilustrasi, fotografi, dan sketsa terbaik dari para kreator. Daftar untuk mulai memamerkan karya Anda sendiri.</p>
    </div>
    <div class="actions-row">
        <a href="<?= e(base_url('pages/tamu/gallery.php')) ?>" class="btn btn-accent">Lihat Galeri</a>
        <a href="<?= e(base_url('pages/tamu/register.php')) ?>" class="btn btn-outline" style="color:#fff; border-color:rgba(255,255,255,0.4);">Daftar Seniman</a>
    </div>
</section>

<!-- === RINGKASAN STATISTIK === -->
<section class="grid grid-3">
    <div class="stat-card">
        <div class="text-muted">Total Karya Dipamerkan</div>
        <div class="stat-value"><?= $totalKarya ?></div>
    </div>
    <div class="stat-card">
        <div class="text-muted">Seniman Aktif</div>
        <div class="stat-value"><?= $totalSeniman ?></div>
    </div>
    <div class="stat-card">
        <div class="text-muted">Artikel Seni</div>
        <div class="stat-value"><?= $totalArtikel ?></div>
    </div>
</section>

<!-- === KARYA TERBARU === -->
<div class="section-header">
    <h2>Karya Terbaru</h2>
    <a href="<?= e(base_url('pages/tamu/gallery.php')) ?>">Lihat semua karya &rarr;</a>
</div>

<?php if (empty($karyaTerbaru)): ?>
    <div class="card"><div class="card-body text-muted">Belum ada karya yang diunggah. Silakan login atau daftar untuk mengunggah karya pertama.</div></div>
<?php else: ?>
    <section class="grid grid-3">
        <?php foreach ($karyaTerbaru as $item): ?>
            <article class="card">
                <img class="card-img" src="<?= e(base_url('uploads/galeri/' . $item['gambar'])) ?>" alt="<?= e($item['judul']) ?>">
                <div class="card-body">
                    <span class="badge"><?= e($item['kategori']) ?></span>
                    <h3 style="margin-top:0.5rem;"><?= e($item['judul']) ?></h3>
                    <p class="text-muted">Karya oleh <?= e($item['pembuat']) ?></p>
                </div>
            </article>
        <?php endforeach; ?>
    </section>
<?php endif; ?>

<!-- === ARTIKEL TERBARU === -->
<div class="section-header">
    <h2>Catatan &amp; Artikel Seni</h2>
</div>
<section class="grid grid-3">
    <?php foreach ($artikelTerbaru as $art): ?>
        <article class="card">
            <?php if (!empty($art['gambar'])): ?>
                <img class="card-img" src="<?= e(base_url('uploads/artikel/' . $art['gambar'])) ?>" alt="<?= e($art['judul']) ?>">
            <?php endif; ?>
            <div class="card-body">
                <h3><?= e($art['judul']) ?></h3>
                <p class="text-muted" style="margin:0.35rem 0;">Oleh <?= e($art['penulis']) ?> &bull; <?= date('d M Y', strtotime($art['created_at'])) ?></p>
                <p><?= e(mb_strimwidth($art['isi'], 0, 130, '...')) ?></p>
            </div>
        </article>
    <?php endforeach; ?>
</section>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
