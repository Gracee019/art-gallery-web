<?php
// === SEGMEN 3 (ADMIN): CRUD GAMBAR / KARYA GALERI ===
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';

require_role('admin');

$pdo = getDB();
$adminId = (int) current_user()['id'];
$kategoriOptions = ['Lukisan', 'Ilustrasi', 'Fotografi', 'Sketsa', 'Seni Digital'];

// === PROSES TAMBAH, EDIT, & HAPUS GAMBAR GALERI ===
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        set_flash('error', 'Token keamanan tidak valid.');
        redirect('pages/admin/gambar_crud.php');
    }

    $action = (string) ($_POST['action'] ?? '');

    if ($action === 'create') {
        $judul     = trim((string) ($_POST['judul'] ?? ''));
        $kategori  = trim((string) ($_POST['kategori'] ?? 'Lukisan'));
        $deskripsi = trim((string) ($_POST['deskripsi'] ?? ''));

        if ($judul === '' || !in_array($kategori, $kategoriOptions, true)) {
            set_flash('error', 'Judul dan kategori wajib diisi.');
            redirect('pages/admin/gambar_crud.php');
        }

        $upload = upload_gambar($_FILES['gambar'] ?? [], 'galeri', 2097152);
        if (!$upload['ok']) {
            set_flash('error', $upload['error'] ?? 'Upload gambar gagal.');
            redirect('pages/admin/gambar_crud.php');
        }

        $stmt = $pdo->prepare(
            'INSERT INTO galeri (user_id, judul, kategori, deskripsi, gambar, ukuran_file)
             VALUES (:user_id, :judul, :kategori, :deskripsi, :gambar, :ukuran_file)'
        );
        $stmt->execute([
            'user_id'     => $adminId,
            'judul'       => $judul,
            'kategori'    => $kategori,
            'deskripsi'   => $deskripsi,
            'gambar'      => $upload['filename'],
            'ukuran_file' => $upload['size'],
        ]);

        set_flash('success', 'Gambar karya berhasil ditambahkan.');
        redirect('pages/admin/gambar_crud.php');
    }

    if ($action === 'update') {
        $id        = (int) ($_POST['id'] ?? 0);
        $judul     = trim((string) ($_POST['judul'] ?? ''));
        $kategori  = trim((string) ($_POST['kategori'] ?? 'Lukisan'));
        $deskripsi = trim((string) ($_POST['deskripsi'] ?? ''));

        $stmtOld = $pdo->prepare('SELECT * FROM galeri WHERE id = :id LIMIT 1');
        $stmtOld->execute(['id' => $id]);
        $existing = $stmtOld->fetch();

        if (!$existing || $judul === '' || !in_array($kategori, $kategoriOptions, true)) {
            set_flash('error', 'Data gambar tidak ditemukan atau input tidak valid.');
            redirect('pages/admin/gambar_crud.php');
        }

        $gambarName = $existing['gambar'];
        $ukuranFile = (int) $existing['ukuran_file'];

        if (!empty($_FILES['gambar']) && $_FILES['gambar']['error'] !== UPLOAD_ERR_NO_FILE) {
            $upload = upload_gambar($_FILES['gambar'], 'galeri', 2097152);
            if (!$upload['ok']) {
                set_flash('error', $upload['error'] ?? 'Upload gambar gagal.');
                redirect('pages/admin/gambar_crud.php');
            }
            hapus_file_upload($gambarName, 'galeri');
            $gambarName = $upload['filename'];
            $ukuranFile = $upload['size'];
        }

        $stmtUp = $pdo->prepare(
            'UPDATE galeri SET judul = :judul, kategori = :kategori, deskripsi = :deskripsi, gambar = :gambar, ukuran_file = :ukuran_file WHERE id = :id'
        );
        $stmtUp->execute([
            'judul'       => $judul,
            'kategori'    => $kategori,
            'deskripsi'   => $deskripsi,
            'gambar'      => $gambarName,
            'ukuran_file' => $ukuranFile,
            'id'          => $id,
        ]);

        set_flash('success', 'Gambar karya berhasil diperbarui.');
        redirect('pages/admin/gambar_crud.php');
    }

    if ($action === 'delete') {
        $id = (int) ($_POST['id'] ?? 0);
        $stmtOld = $pdo->prepare('SELECT gambar FROM galeri WHERE id = :id LIMIT 1');
        $stmtOld->execute(['id' => $id]);
        $existing = $stmtOld->fetch();

        if ($existing) {
            hapus_file_upload($existing['gambar'], 'galeri');
            $stmtDel = $pdo->prepare('DELETE FROM galeri WHERE id = :id');
            $stmtDel->execute(['id' => $id]);
            set_flash('success', 'Gambar karya berhasil dihapus.');
        }
        redirect('pages/admin/gambar_crud.php');
    }
}

$editItem = null;
if (isset($_GET['edit'])) {
    $stmtEdit = $pdo->prepare('SELECT * FROM galeri WHERE id = :id LIMIT 1');
    $stmtEdit->execute(['id' => (int) $_GET['edit']]);
    $editItem = $stmtEdit->fetch() ?: null;
}

$items = $pdo->query(
    'SELECT g.*, u.nama AS pembuat
     FROM galeri g
     JOIN users u ON u.id = g.user_id
     ORDER BY g.created_at DESC'
)->fetchAll();

$pageTitle = 'CRUD Gambar Galeri';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="section-header">
    <h1>Manajemen Gambar Galeri (CRUD Admin)</h1>
</div>

<div class="grid grid-2">
    <div class="card">
        <div class="card-body">
            <h3><?= $editItem ? 'Edit Gambar Karya' : 'Tambah Gambar Karya' ?></h3>
            <form method="POST" enctype="multipart/form-data" class="form-stack" style="margin-top:1rem;">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="action" value="<?= $editItem ? 'update' : 'create' ?>">
                <?php if ($editItem): ?>
                    <input type="hidden" name="id" value="<?= (int) $editItem['id'] ?>">
                <?php endif; ?>

                <div class="form-group">
                    <label>Judul Karya</label>
                    <input type="text" name="judul" value="<?= e($editItem['judul'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label>Kategori</label>
                    <select name="kategori" required>
                        <?php foreach ($kategoriOptions as $kat): ?>
                            <option value="<?= e($kat) ?>" <?= (($editItem['kategori'] ?? '') === $kat) ? 'selected' : '' ?>>
                                <?= e($kat) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" rows="3"><?= e($editItem['deskripsi'] ?? '') ?></textarea>
                </div>
                <div class="form-group">
                    <label>File Gambar (maks. 2MB) <?= $editItem ? '(opsional jika ganti)' : '' ?></label>
                    <input type="file" name="gambar" accept="image/jpeg,image/png,image/webp,image/gif" <?= $editItem ? '' : 'required' ?>>
                </div>

                <div class="actions-row">
                    <button type="submit" class="btn btn-primary"><?= $editItem ? 'Simpan Perubahan' : 'Unggah Gambar' ?></button>
                    <?php if ($editItem): ?>
                        <a href="<?= e(base_url('pages/admin/gambar_crud.php')) ?>" class="btn btn-outline">Batal</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Gambar</th>
                    <th>Judul &amp; Pembuat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td><img class="thumb-sm" src="<?= e(base_url('uploads/galeri/' . $item['gambar'])) ?>" alt="<?= e($item['judul']) ?>"></td>
                        <td>
                            <strong><?= e($item['judul']) ?></strong><br>
                            <span class="badge"><?= e($item['kategori']) ?></span>
                            <span class="text-muted">oleh <?= e($item['pembuat']) ?></span>
                        </td>
                        <td>
                            <div class="actions-row">
                                <a href="<?= e(base_url('pages/admin/gambar_crud.php?edit=' . (int) $item['id'])) ?>" class="btn btn-outline btn-sm">Edit</a>
                                <form method="POST" onsubmit="return confirm('Hapus gambar ini?');">
                                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
