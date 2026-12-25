<?php
// === SEGMEN 3 (ADMIN): CRUD USER ===
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';

require_role('admin');

$pdo = getDB();
$adminId = (int) current_user()['id'];

// === PROSES TAMBAH, EDIT, & HAPUS USER ===
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        set_flash('error', 'Token keamanan tidak valid.');
        redirect('pages/admin/user_crud.php');
    }

    $action = (string) ($_POST['action'] ?? '');

    if ($action === 'create') {
        $nama   = trim((string) ($_POST['nama'] ?? ''));
        $npm    = trim((string) ($_POST['npm'] ?? ''));
        $alamat = trim((string) ($_POST['alamat'] ?? ''));
        $telp   = trim((string) ($_POST['telp'] ?? ''));
        $email  = trim((string) ($_POST['email'] ?? ''));
        $pass   = (string) ($_POST['password'] ?? '');
        $role   = ($_POST['role'] ?? 'user') === 'admin' ? 'admin' : 'user';
        $status = ($_POST['status'] ?? 'aktif') === 'nonaktif' ? 'nonaktif' : 'aktif';

        if ($nama === '' || $npm === '' || $alamat === '' || !preg_match('/^[0-9]{10,15}$/', $telp) || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pass) < 6) {
            set_flash('error', 'Pastikan seluruh data user valid dan password minimal 6 karakter.');
            redirect('pages/admin/user_crud.php');
        }

        $cek = $pdo->prepare('SELECT id FROM users WHERE email = :email OR npm = :npm LIMIT 1');
        $cek->execute(['email' => $email, 'npm' => $npm]);
        if ($cek->fetch()) {
            set_flash('error', 'Email atau NPM sudah digunakan.');
            redirect('pages/admin/user_crud.php');
        }

        $stmt = $pdo->prepare(
            'INSERT INTO users (nama, npm, alamat, telp, email, password, role, status)
             VALUES (:nama, :npm, :alamat, :telp, :email, :password, :role, :status)'
        );
        $stmt->execute([
            'nama'     => $nama,
            'npm'      => $npm,
            'alamat'   => $alamat,
            'telp'     => $telp,
            'email'    => $email,
            'password' => password_hash($pass, PASSWORD_DEFAULT),
            'role'     => $role,
            'status'   => $status,
        ]);

        set_flash('success', 'User baru berhasil ditambahkan.');
        redirect('pages/admin/user_crud.php');
    }

    if ($action === 'update') {
        $id     = (int) ($_POST['id'] ?? 0);
        $nama   = trim((string) ($_POST['nama'] ?? ''));
        $npm    = trim((string) ($_POST['npm'] ?? ''));
        $alamat = trim((string) ($_POST['alamat'] ?? ''));
        $telp   = trim((string) ($_POST['telp'] ?? ''));
        $email  = trim((string) ($_POST['email'] ?? ''));
        $role   = ($_POST['role'] ?? 'user') === 'admin' ? 'admin' : 'user';
        $status = ($_POST['status'] ?? 'aktif') === 'nonaktif' ? 'nonaktif' : 'aktif';
        $pass   = (string) ($_POST['password'] ?? '');

        if ($nama === '' || $npm === '' || $alamat === '' || !preg_match('/^[0-9]{10,15}$/', $telp) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            set_flash('error', 'Data user tidak valid.');
            redirect('pages/admin/user_crud.php');
        }

        if ($pass !== '') {
            $stmt = $pdo->prepare(
                'UPDATE users SET nama = :nama, npm = :npm, alamat = :alamat, telp = :telp, email = :email, role = :role, status = :status, password = :password WHERE id = :id'
            );
            $stmt->execute([
                'nama'     => $nama,
                'npm'      => $npm,
                'alamat'   => $alamat,
                'telp'     => $telp,
                'email'    => $email,
                'role'     => $role,
                'status'   => $status,
                'password' => password_hash($pass, PASSWORD_DEFAULT),
                'id'       => $id,
            ]);
        } else {
            $stmt = $pdo->prepare(
                'UPDATE users SET nama = :nama, npm = :npm, alamat = :alamat, telp = :telp, email = :email, role = :role, status = :status WHERE id = :id'
            );
            $stmt->execute([
                'nama'   => $nama,
                'npm'    => $npm,
                'alamat' => $alamat,
                'telp'   => $telp,
                'email'  => $email,
                'role'   => $role,
                'status' => $status,
                'id'     => $id,
            ]);
        }

        set_flash('success', 'Data user berhasil diperbarui.');
        redirect('pages/admin/user_crud.php');
    }

    if ($action === 'delete') {
        $id = (int) ($_POST['id'] ?? 0);
        if ($id === $adminId) {
            set_flash('error', 'Anda tidak dapat menghapus akun Admin yang sedang login.');
            redirect('pages/admin/user_crud.php');
        }
        $stmtOld = $pdo->prepare('SELECT foto FROM users WHERE id = :id LIMIT 1');
        $stmtOld->execute(['id' => $id]);
        $old = $stmtOld->fetch();
        if ($old) {
            hapus_file_upload($old['foto'], 'profiles');
            $stmtDel = $pdo->prepare('DELETE FROM users WHERE id = :id');
            $stmtDel->execute(['id' => $id]);
            set_flash('success', 'User berhasil dihapus.');
        }
        redirect('pages/admin/user_crud.php');
    }
}

$editUser = null;
if (isset($_GET['edit'])) {
    $stmtEdit = $pdo->prepare('SELECT * FROM users WHERE id = :id LIMIT 1');
    $stmtEdit->execute(['id' => (int) $_GET['edit']]);
    $editUser = $stmtEdit->fetch() ?: null;
}

$users = $pdo->query('SELECT * FROM users ORDER BY created_at DESC')->fetchAll();

$pageTitle = 'CRUD User';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="section-header">
    <h1>Manajemen User (CRUD)</h1>
</div>

<div class="grid grid-2">
    <div class="card">
        <div class="card-body">
            <h3><?= $editUser ? 'Edit User' : 'Tambah User Baru' ?></h3>
            <form method="POST" class="form-stack" style="margin-top:1rem;">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="action" value="<?= $editUser ? 'update' : 'create' ?>">
                <?php if ($editUser): ?>
                    <input type="hidden" name="id" value="<?= (int) $editUser['id'] ?>">
                <?php endif; ?>

                <div class="form-group">
                    <label>Nama</label>
                    <input type="text" name="nama" value="<?= e($editUser['nama'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label>NPM</label>
                    <input type="text" name="npm" value="<?= e($editUser['npm'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" value="<?= e($editUser['email'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label>Telepon</label>
                    <input type="tel" name="telp" pattern="[0-9]{10,15}" value="<?= e($editUser['telp'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label>Alamat</label>
                    <textarea name="alamat" rows="2" required><?= e($editUser['alamat'] ?? '') ?></textarea>
                </div>
                <div class="grid grid-2">
                    <div class="form-group">
                        <label>Role</label>
                        <select name="role">
                            <option value="user" <?= (($editUser['role'] ?? '') === 'user') ? 'selected' : '' ?>>User</option>
                            <option value="admin" <?= (($editUser['role'] ?? '') === 'admin') ? 'selected' : '' ?>>Admin</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status">
                            <option value="aktif" <?= (($editUser['status'] ?? '') === 'aktif') ? 'selected' : '' ?>>Aktif</option>
                            <option value="nonaktif" <?= (($editUser['status'] ?? '') === 'nonaktif') ? 'selected' : '' ?>>Nonaktif</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label>Password <?= $editUser ? '(kosongkan jika tidak diubah)' : '(min. 6 karakter)' ?></label>
                    <input type="password" name="password" minlength="6" <?= $editUser ? '' : 'required' ?>>
                </div>

                <div class="actions-row">
                    <button type="submit" class="btn btn-primary"><?= $editUser ? 'Simpan Perubahan' : 'Tambah User' ?></button>
                    <?php if ($editUser): ?>
                        <a href="<?= e(base_url('pages/admin/user_crud.php')) ?>" class="btn btn-outline">Batal</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Pengguna</th>
                    <th>Role / Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                    <tr>
                        <td>
                            <strong><?= e($u['nama']) ?></strong> (<?= e($u['npm']) ?>)<br>
                            <span class="text-muted"><?= e($u['email']) ?></span>
                        </td>
                        <td><span class="badge"><?= e($u['role']) ?></span> &bull; <?= e($u['status']) ?></td>
                        <td>
                            <div class="actions-row">
                                <a href="<?= e(base_url('pages/admin/user_crud.php?edit=' . (int) $u['id'])) ?>" class="btn btn-outline btn-sm">Edit</a>
                                <?php if ((int) $u['id'] !== $adminId): ?>
                                    <form method="POST" onsubmit="return confirm('Hapus user ini?');">
                                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?= (int) $u['id'] ?>">
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
