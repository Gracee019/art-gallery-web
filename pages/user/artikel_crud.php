<?php
// === SEGMEN 2 (USER LOGIN): CRUD ARTIKEL MILIK SENDIRI ===
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';

require_role('user');

$pdo = getDB();
$userId = (int) current_user()['id'];

// === PROSES TAMBAH, EDIT, & HAPUS ARTIKEL ===
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        set_flash('error', 'Token keamanan tidak valid.');
        redirect('pages/user/artikel_crud.php');
    }

    $action = (string) ($_POST['action'] ?? '');

    if ($action === 'create') {
        $judul  = trim((string) ($_POST['judul'] ?? ''));
        $isi    = trim((string) ($_POST['isi'] ?? ''));
        $status = ($_POST['status'] ?? 'published') === 'draft' ? 'draft' : 'published';

        if ($judul === '' || $isi === '') {
            set_flash('error', 'Judul dan isi artikel wajib diisi.');
            redirect('pages/user/artikel_crud.php');
        }

        $gambarName = null;
        if (!empty($_FILES['gambar']) && $_FILES['gambar']['error'] !== UPLOAD_ERR_NO_FILE) {
            $upload = upload_gambar($_FILES['gambar'], 'artikel', 2097152);
            if (!$upload['ok']) {
                set_flash('error', $upload['error'] ?? 'Upload gambar artikel gagal.');
                redirect('pages/user/artikel_crud.php');
            }
            $gambarName = $upload['filename'];
        }

        $stmt = $pdo->prepare(
            'INSERT INTO artikel (user_id, judul, slug, isi, gambar, status)
             VALUES (:user_id, :judul, :slug, :isi, :gambar, :status)'
        );
        $stmt->execute([
            'user_id' => $userId,
            'judul'   => $judul,
            'slug'    => buat_slug($judul),
            'isi'     => $isi,
            'gambar'  => $gambarName,
            'status'  => $status,
        ]);

        set_flash('success', 'Artikel berhasil ditambahkan.');
        redirect('pages/user/artikel_crud.php');
    }

    if ($action === 'update') {
        $id     = (int) ($_POST['id'] ?? 0);
        $judul  = trim((string) ($_POST['judul'] ?? ''));
        $isi    = trim((string) ($_POST['isi'] ?? ''));
        $status = ($_POST['status'] ?? 'published') === 'draft' ? 'draft' : 'published';

        $stmtCheck = $pdo->prepare('SELECT * FROM artikel WHERE id = :id AND user_id = :user_id LIMIT 1');
        $stmtCheck->execute(['id' => $id, 'user_id' => $userId]);
        $existing = $stmtCheck->fetch();

        if (!$existing || $judul === '' || $isi === '') {
            set_flash('error', 'Artikel tidak ditemukan atau input tidak valid.');
            redirect('pages/user/artikel_crud.php');
        }

        $gambarName = $existing['gambar'];
        if (!empty($_FILES['gambar']) && $_FILES['gambar']['error'] !== UPLOAD_ERR_NO_FILE) {
            $upload = upload_gambar($_FILES['gambar'], 'artikel', 2097152);
            if (!$upload['ok']) {
                set_flash('error', $upload['error'] ?? 'Upload gambar gagal.');
                redirect('pages/user/artikel_crud.php');
            }
            hapus_file_upload($gambarName, 'artikel');
            $gambarName = $upload['filename'];
        }

        $stmtUp = $pdo->prepare(
            'UPDATE artikel SET judul = :judul, isi = :isi, gambar = :gambar, status = :status
             WHERE id = :id AND user_id = :user_id'
        );
        $stmtUp->execute([
            'judul'   => $judul,
            'isi'     => $isi,
            'gambar'  => $gambarName,
            'status'  => $status,
            'id'      => $id,
            'user_id' => $userId,
        ]);

        set_flash('success', 'Artikel berhasil diperbarui.');
        redirect('pages/user/artikel_crud.php');
    }

    if ($action === 'delete') {
        $id = (int) ($_POST['id'] ?? 0);
        $stmtCheck = $pdo->prepare('SELECT gambar FROM artikel WHERE id = :id AND user_id = :user_id LIMIT 1');
        $stmtCheck->execute(['id' => $id, 'user_id' => $userId]);
        $existing = $stmtCheck->fetch();

        if ($existing) {
            hapus_file_upload($existing['gambar'], 'artikel');
            $stmtDel = $pdo->prepare('DELETE FROM artikel WHERE id = :id AND user_id = :user_id');
            $stmtDel->execute(['id' => $id, 'user_id' => $userId]);
            set_flash('success', 'Artikel berhasil dihapus.');
        }
        redirect('pages/user/artikel_crud.php');
    }
}

$editItem = null;
if (isset($_GET['edit'])) {
    $stmtEdit = $pdo->prepare('SELECT * FROM artikel WHERE id = :id AND user_id = :user_id LIMIT 1');
    $stmtEdit->execute(['id' => (int) $_GET['edit'], 'user_id' => $userId]);
    $editItem = $stmtEdit->fetch() ?: null;
}

$stmtList = $pdo->prepare('SELECT * FROM artikel WHERE user_id = :user_id ORDER BY created_at DESC');
$stmtList->execute(['user_id' => $userId]);
$myArticles = $stmtList->fetchAll();

$pageTitle = 'Kelola Artikel Saya';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="section-header">
    <h1>Kelola Artikel Seni Saya</h1>
</div>

<div class="grid grid-2">
    <div class="card">
        <div class="card-body">
            <h3><?= $editItem ? 'Edit Artikel' : 'Tulis Artikel Baru' ?></h3>
            <form method="POST" enctype="multipart/form-data" class="form-stack" style="margin-top:1rem;">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="action" value="<?= $editItem ? 'update' : 'create' ?>">
                <?php if ($editItem): ?>
                    <input type="hidden" name="id" value="<?= (int) $editItem['id'] ?>">
                <?php endif; ?>

                <div class="form-group">
                    <label>Judul Artikel</label>
                    <input type="text" name="judul" value="<?= e($editItem['judul'] ?? '') ?>" required>
                </div>

                <div class="form-group">
                    <label>Status</label>
                    <select name="status">
                        <option value="published" <?= (($editItem['status'] ?? '') === 'published') ? 'selected' : '' ?>>Published</option>
                        <option value="draft" <?= (($editItem['status'] ?? '') === 'draft') ? 'selected' : '' ?>>Draft</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Isi Artikel</label>
                    <textarea name="isi" rows="6" required><?= e($editItem['isi'] ?? '') ?></textarea>
                </div>

                <div class="form-group">
                    <label>Gambar Sampul (opsional, maks. 2MB)</label>
                    <input type="file" name="gambar" accept="image/jpeg,image/png,image/webp,image/gif">
                </div>

                <div class="actions-row">
                    <button type="submit" class="btn btn-primary"><?= $editItem ? 'Simpan Perubahan' : 'Terbitkan Artikel' ?></button>
                    <?php if ($editItem): ?>
                        <a href="<?= e(base_url('pages/user/artikel_crud.php')) ?>" class="btn btn-outline">Batal</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($myArticles)): ?>
                    <tr><td colspan="3" class="text-muted">Belum ada artikel yang Anda tulis.</td></tr>
                <?php else: ?>
                    <?php foreach ($myArticles as $art): ?>
                        <tr>
                            <td>
                                <strong><?= e($art['judul']) ?></strong><br>
                                <span class="text-muted"><?= date('d M Y', strtotime($art['created_at'])) ?></span>
                            </td>
                            <td><span class="badge"><?= e($art['status']) ?></span></td>
                            <td>
                                <div class="actions-row">
                                    <a href="<?= e(base_url('pages/user/artikel_crud.php?edit=' . (int) $art['id'])) ?>" class="btn btn-outline btn-sm">Edit</a>
                                    <form method="POST" onsubmit="return confirm('Hapus artikel ini?');">
                                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?= (int) $art['id'] ?>">
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
