<?php
// === ENDPOINT PROSES REGISTER USER BARU (VALIDASI KETAT UAS) ===
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('pages/tamu/register.php');
}

// === VALIDASI CSRF TOKEN ===
if (!verify_csrf($_POST['csrf_token'] ?? null)) {
    set_flash('error', 'Token keamanan tidak valid. Muat ulang halaman.');
    redirect('pages/tamu/register.php');
}

// === SANITASI & AMBIL INPUT REGISTER ===
$nama    = trim((string) ($_POST['nama'] ?? ''));
$npm     = trim((string) ($_POST['npm'] ?? ''));
$alamat  = trim((string) ($_POST['alamat'] ?? ''));
$telp    = trim((string) ($_POST['telp'] ?? ''));
$email   = trim((string) ($_POST['email'] ?? ''));
$pass1   = (string) ($_POST['pass1'] ?? '');
$pass2   = (string) ($_POST['pass2'] ?? '');
$captcha = strtoupper(trim((string) ($_POST['captcha'] ?? '')));

// === VALIDASI CAPTCHA ===
$expectedCaptcha = strtoupper((string) ($_SESSION['captcha_code'] ?? ''));
unset($_SESSION['captcha_code']);
if ($captcha === '' || $expectedCaptcha === '' || !hash_equals($expectedCaptcha, $captcha)) {
    set_flash('error', 'Kode CAPTCHA salah atau kedaluwarsa.');
    redirect('pages/tamu/register.php');
}

// === VALIDASI FIELD WAJIB, FORMAT TELP, EMAIL, & PASSWORD ===
if ($nama === '' || $npm === '' || $alamat === '') {
    set_flash('error', 'Nama, NPM, dan Alamat wajib diisi.');
    redirect('pages/tamu/register.php');
}

if (!preg_match('/^[0-9]{10,15}$/', $telp)) {
    set_flash('error', 'Format nomor telepon tidak valid (wajib angka 10-15 digit).');
    redirect('pages/tamu/register.php');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    set_flash('error', 'Format email tidak valid (contoh: nama@domain.com).');
    redirect('pages/tamu/register.php');
}

if (strlen($pass1) < 6 || $pass1 !== $pass2) {
    set_flash('error', 'Password minimal 6 karakter dan Konfirmasi Password harus sama.');
    redirect('pages/tamu/register.php');
}

// === VALIDASI & UPLOAD FOTO PROFIL (WAJIB GAMBAR MAX 2MB) ===
if (empty($_FILES['foto']) || $_FILES['foto']['error'] === UPLOAD_ERR_NO_FILE) {
    set_flash('error', 'Foto profil wajib diunggah.');
    redirect('pages/tamu/register.php');
}

$upload = upload_gambar($_FILES['foto'], 'profiles', 2097152);
if (!$upload['ok']) {
    set_flash('error', $upload['error'] ?? 'Upload foto gagal.');
    redirect('pages/tamu/register.php');
}

$pdo = getDB();

// === CEK DUPLIKASI EMAIL ATAU NPM ===
$cek = $pdo->prepare('SELECT id FROM users WHERE email = :email OR npm = :npm LIMIT 1');
$cek->execute(['email' => $email, 'npm' => $npm]);
if ($cek->fetch()) {
    hapus_file_upload($upload['filename'], 'profiles');
    set_flash('error', 'Email atau NPM sudah terdaftar. Gunakan data lain.');
    redirect('pages/tamu/register.php');
}

// === SIMPAN USER BARU KE MYSQL ===
$hash = password_hash($pass1, PASSWORD_DEFAULT);
$stmt = $pdo->prepare(
    'INSERT INTO users (nama, npm, alamat, telp, email, password, foto, role, status)
     VALUES (:nama, :npm, :alamat, :telp, :email, :password, :foto, "user", "aktif")'
);
$stmt->execute([
    'nama'     => $nama,
    'npm'      => $npm,
    'alamat'   => $alamat,
    'telp'     => $telp,
    'email'    => $email,
    'password' => $hash,
    'foto'     => $upload['filename'],
]);

set_flash('success', 'Registrasi berhasil! Silakan klik tombol Login untuk masuk.');
redirect('pages/tamu/dashboard.php');
