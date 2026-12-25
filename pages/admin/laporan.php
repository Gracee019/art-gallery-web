<?php
// === SEGMEN 3 (ADMIN): LAPORAN WEBSITE, GRAFIK CHART.JS, & TABEL ===
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';

require_role('admin');

$pdo = getDB();

// === DATA GRAFIK 1: JUMLAH KARYA PER KATEGORI ===
$kategoriRows = $pdo->query(
    'SELECT kategori, COUNT(*) AS total FROM galeri GROUP BY kategori ORDER BY total DESC'
)->fetchAll();
$kategoriLabels = array_column($kategoriRows, 'kategori');
$kategoriTotals = array_map('intval', array_column($kategoriRows, 'total'));

// === DATA GRAFIK 2: RINGKASAN ENTITAS WEBSITE ===
$ringkasanData = [
    (int) $pdo->query('SELECT COUNT(*) FROM users WHERE role = "user"')->fetchColumn(),
    (int) $pdo->query('SELECT COUNT(*) FROM galeri')->fetchColumn(),
    (int) $pdo->query('SELECT COUNT(*) FROM artikel')->fetchColumn(),
    (int) $pdo->query('SELECT COUNT(*) FROM kontak')->fetchColumn(),
];

// === DATA TABEL LAPORAN KONTRIBUTOR ===
$laporanUser = $pdo->query(
    'SELECT u.nama, u.npm, u.email,
            (SELECT COUNT(*) FROM galeri g WHERE g.user_id = u.id) AS jumlah_karya,
            (SELECT COUNT(*) FROM artikel a WHERE a.user_id = u.id) AS jumlah_artikel
     FROM users u
     ORDER BY jumlah_karya DESC, jumlah_artikel DESC'
)->fetchAll();

// === DATA TABEL PESAN CONTACT US ===
$semuaKontak = $pdo->query('SELECT * FROM kontak ORDER BY created_at DESC')->fetchAll();

$pageTitle = 'Laporan & Grafik';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="section-header">
    <h1>Laporan Website &amp; Visualisasi Grafik</h1>
</div>

<div class="grid grid-2">
    <div class="card">
        <div class="card-body">
            <h3>Distribusi Karya per Kategori</h3>
            <canvas id="kategoriChart" height="220"></canvas>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <h3>Statistik Keseluruhan Konten</h3>
            <canvas id="ringkasanChart" height="220"></canvas>
        </div>
    </div>
</div>

<div class="section-header">
    <h2>Tabel Laporan Kontribusi Seniman</h2>
</div>
<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Nama</th>
                <th>NPM</th>
                <th>Email</th>
                <th>Jumlah Karya</th>
                <th>Jumlah Artikel</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($laporanUser as $row): ?>
                <tr>
                    <td><?= e($row['nama']) ?></td>
                    <td><?= e($row['npm']) ?></td>
                    <td><?= e($row['email']) ?></td>
                    <td><?= (int) $row['jumlah_karya'] ?></td>
                    <td><?= (int) $row['jumlah_artikel'] ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div class="section-header">
    <h2>Daftar Pesan Contact Us</h2>
</div>
<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Pengirim</th>
                <th>Subjek</th>
                <th>Pesan</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($semuaKontak)): ?>
                <tr><td colspan="4" class="text-muted">Belum ada pesan masuk.</td></tr>
            <?php else: ?>
                <?php foreach ($semuaKontak as $msg): ?>
                    <tr>
                        <td><strong><?= e($msg['nama']) ?></strong><br><span class="text-muted"><?= e($msg['email']) ?></span></td>
                        <td><?= e($msg['subjek']) ?></td>
                        <td><?= e($msg['pesan']) ?></td>
                        <td class="text-muted"><?= date('d M Y H:i', strtotime($msg['created_at'])) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- === CHART.JS UNTUK GRAFIK LAPORAN ADMIN === -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const katLabels = <?= json_encode($kategoriLabels ?: ['Belum Ada Karya'], JSON_UNESCAPED_UNICODE) ?>;
    const katData = <?= json_encode($kategoriTotals ?: [0]) ?>;

    new Chart(document.getElementById('kategoriChart'), {
        type: 'doughnut',
        data: {
            labels: katLabels,
            datasets: [{
                data: katData,
                backgroundColor: ['#2d4a3e', '#c86d44', '#5b7f6e', '#d99b66', '#8a9a8d']
            }]
        }
    });

    new Chart(document.getElementById('ringkasanChart'), {
        type: 'bar',
        data: {
            labels: ['Seniman', 'Karya Galeri', 'Artikel', 'Pesan Kontak'],
            datasets: [{
                label: 'Total Data',
                data: <?= json_encode($ringkasanData) ?>,
                backgroundColor: '#2d4a3e'
            }]
        },
        options: {
            scales: {
                y: { beginAtZero: true, ticks: { precision: 0 } }
            }
        }
    });
});
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
