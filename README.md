# Web Galeri Seni — Atelier Galeri (UAS Pemrograman Web)

Aplikasi web **Galeri Karya Seni** 3 segmen (**Tamu**, **User Login**, **Admin**) dibangun menggunakan **PHP Native (PDO)**, **MySQL**, **HTML5**, **CSS3**, dan **JavaScript** di **Linux Mint**.

Repository GitHub: `https://github.com/Gracee019/art-gallery-web`

## Fitur Utama 3 Segmen
1. **User Tamu**: Dashboard publik, Profil galeri, Gallery dengan filter kategori, Contact Us, dan Register (validasi `nama`, `npm`, `alamat`, `telp`, `email`, `pass1==pass2`, `captcha`, `upload foto <= 2MB`).
2. **User Login**: Dashboard profil, Edit Profil, CRUD Galeri karya sendiri, CRUD Artikel sendiri.
3. **Admin**: Dashboard statistik, Laporan & Grafik (Chart.js) + tabel, CRUD User, CRUD Artikel, CRUD Gambar.

## ERD Singkat
```mermaid
erDiagram
    USERS ||--o{ GALERI : "mengunggah"
    USERS ||--o{ ARTIKEL : "menulis"
```

## Instalasi & Menjalankan di Linux Mint
1. Instal paket yang dibutuhkan:
   ```bash
   sudo apt update && sudo apt install -y php php-mysql php-gd php-mbstring mysql-server git
   ```
2. Buat database & user MySQL, lalu import `database/galeri_seni.sql`:
   ```bash
   sudo mysql -e "CREATE DATABASE IF NOT EXISTS db_galeri_seni; CREATE USER IF NOT EXISTS 'gallery_user'@'localhost' IDENTIFIED BY 'gallery_pass123'; GRANT ALL PRIVILEGES ON db_galeri_seni.* TO 'gallery_user'@'localhost'; FLUSH PRIVILEGES;"
   mysql -u gallery_user -pgallery_pass123 db_galeri_seni < database/galeri_seni.sql
   ```
3. Jalankan server lokal (gunakan tanda kutip karena path folder memiliki spasi):
   ```bash
   cd "/home/gracee/Documents/PERKULIAHAN SEM 5/PW/UAS WEB/web-galeri-seni"
   php -S localhost:8000
   ```
4. Buka `http://localhost:8000` di browser.
   - Akun Admin awal: `admin@galeriseniku.id` / `password`
   - Akun User awal: `seniman@galeriseniku.id` / `password`
