<?php
// === SEGMEN 2 (USER LOGIN): EDIT PROFIL USER ===
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';

require_role('user');

$pdo = getDB();
$userId = (int) current_user()['id'];

// === PROSES UPDATE PROFIL USER ===
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        set_flash('error', 'Token keamanan tidak valid.');
        redirect('pages/user/profil.php');
    }

    $nama   = trim((string) ($_POST['nama'] ?? ''));
    $npm    = trim((string) ($_POST['npm'] ?? ''));
    $alamat = trim((string) ($_POST['alamat'] ?? ''));
    $telp   = trim((string) ($_POST['telp'] ?? ''));
    $pass   = (string) ($_POST['password'] ?? '');

    if ($nama === '' || $npm === '' || $alamat === '' || !preg_match('/^[0-9]{10,15}$/', $telp)) {
        set_flash('error', 'Pastikan nama, NPM, alamat, dan nomor telepon (10-15 digit) valid.');
        redirect('pages/user/profil.php');
    }

    $stmtOld = $pdo->prepare('SELECT foto FROM users WHERE id = :id LIMIT 1');
    $stmtOld->execute(['id' => $userId]);
    $oldData = $stmtOld->fetch();
    $fotoName = $oldData['foto'] ?? null;

    // === OPSIONAL GANTI FOTO PROFIL ===
    if (!empty($_FILES['foto']) && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE) {
        $upload = upload_gambar($_FILES['foto'], 'profiles', 2097152);
        if (!$upload['ok']) {
            set_flash('error', $upload['error'] ?? 'Upload foto gagal.');
            redirect('pages/user/profil.php');
        }
        hapus_file_upload($fotoName, 'profiles');
        $fotoName = $upload['filename'];
    }

    if ($pass !== '') {
        if (strlen($pass) < 6) {
            set_flash('error', 'Password baru minimal 6 karakter.');
            redirect('pages/user/profil.php');
        }
        $stmt = $pdo->prepare(
            'UPDATE users SET nama = :nama, npm = :npm, alamat = :alamat, telp = :telp, foto = :foto, password = :password WHERE id = :id'
        );
        $stmt->execute([
            'nama'     => $nama,
            'npm'      => $npm,
            'alamat'   => $alamat,
            'telp'     => $telp,
            'foto'     => $fotoName,
            'password' => password_hash($pass, PASSWORD_DEFAULT),
            'id'       => $userId,
        ]);
    } else {
        $stmt = $pdo->prepare(
            'UPDATE users SET nama = :nama, npm = :npm, alamat = :alamat, telp = :telp, foto = :foto WHERE id = :id'
        );
        $stmt->execute([
            'nama'   => $nama,
            'npm'    => $npm,
            'alamat' => $alamat,
            'telp'   => $telp,
            'foto'   => $fotoName,
            'id'     => $userId,
        ]);
    }

    $_SESSION['user']['nama'] = $nama;
    $_SESSION['user']['npm'] = $npm;
    $_SESSION['user']['foto'] = $fotoName;

    set_flash('success', 'Profil berhasil diperbarui.');
    redirect('pages/user/profil.php');
}

$stmt = $pdo->prepare('SELECT * FROM users WHERE id = :id LIMIT 1');
$stmt->execute(['id' => $userId]);
$profil = $stmt->fetch();

$pageTitle = 'Edit Profil';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="section-header">
    <h1>Edit Profil Saya</h1>
</div>

<div class="card" style="max-width:680px;">
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data" class="form-stack">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" value="<?= e($profil['nama'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label>NPM</label>
                <input type="text" name="npm" value="<?= e($profil['npm'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label>No. Telepon</label>
                <input type="tel" name="telp" pattern="[0-9]{10,15}" value="<?= e($profil['telp'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label>Alamat</label>
                <textarea name="alamat" rows="3" required><?= e($profil['alamat'] ?? '') ?></textarea>
            </div>
            <div class="form-group">
                <label>Password Baru (kosongkan jika tidak ingin mengganti)</label>
                <input type="password" name="password" minlength="6">
            </div>
            <div class="form-group">
                <label>Ganti Foto Profil (maks. 2MB)</label>
                <input type="file" name="foto" accept="image/jpeg,image/png,image/webp,image/gif">
            </div>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
