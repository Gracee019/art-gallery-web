<?php
// === SEGMEN 1 (TAMU): GALLERY KARYA SENI + FILTER KATEGORI ===
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';

$pageTitle = 'Galeri Karya Seni';
require_once __DIR__ . '/../../includes/header.php';

$pdo = getDB();
$kategoriList = ['Semua', 'Lukisan', 'Ilustrasi', 'Fotografi', 'Sketsa', 'Seni Digital'];
$selectedKategori = trim((string) ($_GET['kategori'] ?? 'Semua'));

if (!in_array($selectedKategori, $kategoriList, true)) {
    $selectedKategori = 'Semua';
}

// === QUERY GALERI BERDASARKAN FILTER KATEGORI ===
if ($selectedKategori === 'Semua') {
    $stmt = $pdo->query(
        'SELECT g.*, u.nama AS pembuat
         FROM galeri g
         JOIN users u ON u.id = g.user_id
         ORDER BY g.created_at DESC'
    );
    $items = $stmt->fetchAll();
} else {
    $stmt = $pdo->prepare(
        'SELECT g.*, u.nama AS pembuat
         FROM galeri g
         JOIN users u ON u.id = g.user_id
         WHERE g.kategori = :kategori
         ORDER BY g.created_at DESC'
    );
    $stmt->execute(['kategori' => $selectedKategori]);
    $items = $stmt->fetchAll();
}
?>

<div class="section-header">
    <h1>Galeri Karya Seni</h1>
    <div class="filter-bar">
        <?php foreach ($kategoriList as $kat): ?>
            <a
                href="<?= e(base_url('pages/tamu/gallery.php?kategori=' . urlencode($kat))) ?>"
                class="filter-pill <?= $selectedKategori === $kat ? 'active' : '' ?>"
            >
                <?= e($kat) ?>
            </a>
        <?php endforeach; ?>
    </div>
</div>

<?php if (empty($items)): ?>
    <div class="card"><div class="card-body text-muted">Belum ada karya pada kategori <strong><?= e($selectedKategori) ?></strong>.</div></div>
<?php else: ?>
    <section class="grid grid-3">
        <?php foreach ($items as $item): ?>
            <article class="card">
                <img class="card-img" src="<?= e(base_url('uploads/galeri/' . $item['gambar'])) ?>" alt="<?= e($item['judul']) ?>">
                <div class="card-body">
                    <span class="badge"><?= e($item['kategori']) ?></span>
                    <h3 style="margin-top:0.5rem;"><?= e($item['judul']) ?></h3>
                    <p class="text-muted" style="margin-bottom:0.5rem;">Oleh <?= e($item['pembuat']) ?></p>
                    <p><?= e($item['deskripsi'] ?: 'Tidak ada deskripsi tambahan.') ?></p>
                </div>
            </article>
        <?php endforeach; ?>
    </section>
<?php endif; ?>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
