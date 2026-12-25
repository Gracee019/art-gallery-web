<?php
// === SEGMEN 1 (TAMU): CONTACT US ===
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';

$pdo = getDB();

// === PROSES PENGIRIMAN PESAN CONTACT US ===
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        set_flash('error', 'Token keamanan tidak valid.');
        redirect('pages/tamu/contact.php');
    }

    $nama   = trim((string) ($_POST['nama'] ?? ''));
    $email  = trim((string) ($_POST['email'] ?? ''));
    $subjek = trim((string) ($_POST['subjek'] ?? ''));
    $pesan  = trim((string) ($_POST['pesan'] ?? ''));

    if ($nama === '' || $subjek === '' || $pesan === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        set_flash('error', 'Semua kolom wajib diisi dengan format email yang benar.');
        redirect('pages/tamu/contact.php');
    }

    $stmt = $pdo->prepare(
        'INSERT INTO kontak (nama, email, subjek, pesan, status)
         VALUES (:nama, :email, :subjek, :pesan, "baru")'
    );
    $stmt->execute([
        'nama'   => $nama,
        'email'  => $email,
        'subjek' => $subjek,
        'pesan'  => $pesan,
    ]);

    set_flash('success', 'Pesan Anda berhasil dikirim ke Admin Galeri.');
    redirect('pages/tamu/contact.php');
}

$pageTitle = 'Contact Us';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="section-header">
    <h1>Hubungi Kami (Contact Us)</h1>
</div>

<div class="card" style="max-width:680px;">
    <div class="card-body">
        <form method="POST" class="form-stack">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <div class="form-group">
                <label for="contact_nama">Nama Lengkap</label>
                <input type="text" id="contact_nama" name="nama" required>
            </div>
            <div class="form-group">
                <label for="contact_email">Email</label>
                <input type="email" id="contact_email" name="email" placeholder="nama@domain.com" required>
            </div>
            <div class="form-group">
                <label for="contact_subjek">Subjek</label>
                <input type="text" id="contact_subjek" name="subjek" required>
            </div>
            <div class="form-group">
                <label for="contact_pesan">Pesan</label>
                <textarea id="contact_pesan" name="pesan" rows="5" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Kirim Pesan</button>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
