<?php
// === FUNGSI PEMBANTU UMUM (URL, SANITASI, FLASH, UPLOAD) ===
declare(strict_types=1);

/**
 * Menghitung BASE_URL secara dinamis agar bekerja di php -S maupun Apache subdir.
 */
function base_url(string $path = ''): string
{
    static $basePath = null;

    if ($basePath === null) {
        $docRoot = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'] ?? '') ?: '');
        $appRoot = str_replace('\\', '/', realpath(__DIR__ . '/..') ?: '');

        if ($docRoot !== '' && strpos($appRoot, $docRoot) === 0) {
            $basePath = substr($appRoot, strlen($docRoot));
        } else {
            $basePath = '';
        }
        $basePath = rtrim($basePath, '/');
    }

    $cleanPath = ltrim($path, '/');
    return $cleanPath === '' ? ($basePath === '' ? '/' : $basePath . '/') : $basePath . '/' . $cleanPath;
}

/**
 * Sanitasi output HTML untuk mencegah XSS.
 */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/**
 * Redirect ke path relatif terhadap root proyek.
 */
function redirect(string $path): void
{
    header('Location: ' . base_url($path));
    exit;
}

/**
 * Menyimpan pesan flash di session.
 */
function set_flash(string $type, string $message): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $_SESSION['flash'] = [
        'type'    => $type,
        'message' => $message,
    ];
}

/**
 * Mengambil dan menghapus pesan flash dari session.
 */
function get_flash(): ?array
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (!empty($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Membuat slug URL yang rapi dari judul artikel.
 */
function buat_slug(string $judul): string
{
    $slug = strtolower(trim($judul));
    $slug = preg_replace('/[^a-z0-9\s-]/', '', $slug) ?? '';
    $slug = preg_replace('/[\s-]+/', '-', $slug) ?? '';
    $slug = trim($slug, '-');
    return ($slug !== '' ? $slug : 'artikel') . '-' . substr(uniqid(), -5);
}

/**
 * Mengunggah dan memvalidasi file gambar (format, MIME, dan ukuran maksimal).
 *
 * @return array{ok: bool, filename?: string, size?: int, error?: string}
 */
function upload_gambar(array $file, string $subdir, int $maxBytes = 2097152): array
{
    // === VALIDASI ERROR UPLOAD ===
    if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'error' => 'Gagal mengunggah file gambar.'];
    }

    // === VALIDASI UKURAN FILE (DEFAULT MAX 2MB) ===
    if (($file['size'] ?? 0) <= 0 || $file['size'] > $maxBytes) {
        $maxMb = round($maxBytes / 1048576, 1);
        return ['ok' => false, 'error' => "Ukuran gambar harus antara 1 byte hingga {$maxMb} MB."];
    }

    // === VALIDASI MIME TYPE AKTUAL FILE ===
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    $allowedMimes = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
        'image/gif'  => 'gif',
    ];

    if (!isset($allowedMimes[$mime])) {
        return ['ok' => false, 'error' => 'Format file harus berupa gambar (JPG, PNG, WEBP, atau GIF).'];
    }

    // === MEMBUAT DIREKTORI TUJUAN JIKA BELUM ADA ===
    $targetDir = realpath(__DIR__ . '/..') . '/uploads/' . trim($subdir, '/');
    if (!is_dir($targetDir) && !mkdir($targetDir, 0755, true)) {
        return ['ok' => false, 'error' => 'Gagal membuat direktori penyimpanan upload.'];
    }

    $filename = date('YmdHis') . '_' . bin2hex(random_bytes(6)) . '.' . $allowedMimes[$mime];
    $destination = $targetDir . '/' . $filename;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        return ['ok' => false, 'error' => 'Gagal memindahkan file ke folder uploads.'];
    }

    return [
        'ok'       => true,
        'filename' => $filename,
        'size'     => (int) $file['size'],
    ];
}

/**
 * Menghapus file upload lama secara aman jika ada.
 */
function hapus_file_upload(?string $filename, string $subdir): void
{
    if (empty($filename)) {
        return;
    }
    $path = realpath(__DIR__ . '/..') . '/uploads/' . trim($subdir, '/') . '/' . basename($filename);
    if (is_file($path)) {
        @unlink($path);
    }
}
