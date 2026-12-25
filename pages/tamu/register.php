<?php
// === SEGMEN 1 (TAMU): FORM REGISTER DENGAN VALIDASI LENGKAP ===
declare(strict_types=1);

$pageTitle = 'Register Seniman';
require_once __DIR__ . '/../../includes/header.php';

if (is_logged_in()) {
    redirect('index.php');
}
?>

<div class="section-header">
    <h1>Pendaftaran Akun Seniman</h1>
</div>

<div class="card" style="max-width:720px;">
    <div class="card-body">
        <form id="registerForm" action="<?= e(base_url('api/register.php')) ?>" method="POST" enctype="multipart/form-data" class="form-stack">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

            <div class="grid grid-2">
                <div class="form-group">
                    <label for="reg_nama">Nama Lengkap</label>
                    <input type="text" id="reg_nama" name="nama" required>
                </div>
                <div class="form-group">
                    <label for="reg_npm">NPM</label>
                    <input type="text" id="reg_npm" name="npm" required>
                </div>
            </div>

            <div class="form-group">
                <label for="reg_alamat">Alamat</label>
                <textarea id="reg_alamat" name="alamat" rows="2" required></textarea>
            </div>

            <div class="grid grid-2">
                <div class="form-group">
                    <label for="reg_telp">No. Telepon (Angka 10-15 digit)</label>
                    <input type="tel" id="reg_telp" name="telp" pattern="[0-9]{10,15}" placeholder="081234567890" required>
                </div>
                <div class="form-group">
                    <label for="reg_email">Email (Format: xxx@xxx.xxx)</label>
                    <input type="email" id="reg_email" name="email" placeholder="nama@domain.com" required>
                </div>
            </div>

            <div class="grid grid-2">
                <div class="form-group">
                    <label for="reg_pass1">Password (min. 6 karakter)</label>
                    <input type="password" id="reg_pass1" name="pass1" minlength="6" required>
                </div>
                <div class="form-group">
                    <label for="reg_pass2">Konfirmasi Password (harus sama)</label>
                    <input type="password" id="reg_pass2" name="pass2" minlength="6" required>
                </div>
            </div>

            <div class="form-group">
                <label for="reg_foto">Upload Foto Profil (JPG/PNG/WEBP, maks. 2MB)</label>
                <input type="file" id="reg_foto" name="foto" accept="image/jpeg,image/png,image/webp,image/gif" required>
            </div>

            <div class="form-group">
                <label for="reg_captcha">Verifikasi CAPTCHA</label>
                <div class="captcha-row">
                    <img
                        id="captchaImage"
                        class="captcha-img"
                        src="<?= e(base_url('api/captcha.php')) ?>"
                        data-src="<?= e(base_url('api/captcha.php')) ?>"
                        alt="CAPTCHA"
                    >
                    <button type="button" id="refreshCaptcha" class="btn btn-outline btn-sm">Ganti Kode</button>
                    <input type="text" id="reg_captcha" name="captcha" placeholder="Masukkan kode" required style="flex:1; min-width:160px;">
                </div>
            </div>

            <button type="submit" class="btn btn-primary">Daftar Sekarang</button>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
