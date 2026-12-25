<?php
// === GENERATOR CAPTCHA BERBASIS SESSION (PNG GD / FALLBACK SVG) ===
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// === MEMBUAT KODE ACAK 5 KARAKTER ===
$chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
$code = '';
for ($i = 0; $i < 5; $i++) {
    $code .= $chars[random_int(0, strlen($chars) - 1)];
}
$_SESSION['captcha_code'] = $code;

header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

if (function_exists('imagecreatetruecolor')) {
    // === RENDER GAMBAR CAPTCHA VIA PHP GD ===
    $width = 140;
    $height = 46;
    $img = imagecreatetruecolor($width, $height);
    $bg = imagecolorallocate($img, 240, 236, 228);
    $fg = imagecolorallocate($img, 45, 74, 62);
    $noise = imagecolorallocate($img, 200, 109, 68);

    imagefilledrectangle($img, 0, 0, $width, $height, $bg);
    for ($i = 0; $i < 6; $i++) {
        imageline($img, random_int(0, $width), random_int(0, $height), random_int(0, $width), random_int(0, $height), $noise);
    }
    imagestring($img, 5, 36, 15, $code, $fg);

    header('Content-Type: image/png');
    imagepng($img);
    imagedestroy($img);
    exit;
}

// === FALLBACK SVG JIKA EKSTENSI GD BELUM AKTIF ===
header('Content-Type: image/svg+xml');
echo '<svg xmlns="http://www.w3.org/2000/svg" width="140" height="46">';
echo '<rect width="140" height="46" fill="#f0ece4" rx="6"/>';
echo '<line x1="8" y1="12" x2="132" y2="34" stroke="#c86d44" stroke-width="1.5"/>';
echo '<line x1="15" y1="38" x2="125" y2="10" stroke="#c86d44" stroke-width="1.2"/>';
echo '<text x="26" y="30" font-family="monospace" font-size="22" font-weight="bold" fill="#2d4a3e" letter-spacing="4">' . htmlspecialchars($code) . '</text>';
echo '</svg>';
