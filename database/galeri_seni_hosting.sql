-- === SKEMA DATABASE MYSQL SIAP IMPORT DI PHPMYADMIN HOSTING ===
-- Catatan: Tanpa CREATE DATABASE / USE agar tidak error izin di shared hosting.
-- Pilih database tujuan di phpMyAdmin terlebih dahulu sebelum klik Import.

-- === TABEL USERS (TAMU TERDAFTAR, USER LOGIN, ADMIN) ===
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    npm VARCHAR(30) NOT NULL UNIQUE,
    alamat TEXT NOT NULL,
    telp VARCHAR(20) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    foto VARCHAR(255) DEFAULT NULL,
    role ENUM('user', 'admin') NOT NULL DEFAULT 'user',
    status ENUM('aktif', 'nonaktif') NOT NULL DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- === TABEL GALERI (KARYA SENI / PICTURE) ===
CREATE TABLE IF NOT EXISTS galeri (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    judul VARCHAR(150) NOT NULL,
    kategori ENUM('Lukisan', 'Ilustrasi', 'Fotografi', 'Sketsa', 'Seni Digital') NOT NULL DEFAULT 'Lukisan',
    deskripsi TEXT DEFAULT NULL,
    gambar VARCHAR(255) NOT NULL,
    ukuran_file INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_galeri_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- === TABEL ARTIKEL (TULISAN & CERITA KARYA) ===
CREATE TABLE IF NOT EXISTS artikel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    judul VARCHAR(200) NOT NULL,
    slug VARCHAR(220) NOT NULL UNIQUE,
    isi TEXT NOT NULL,
    gambar VARCHAR(255) DEFAULT NULL,
    status ENUM('published', 'draft') NOT NULL DEFAULT 'published',
    views INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_artikel_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- === TABEL KONTAK (PESAN CONTACT US DARI TAMU) ===
CREATE TABLE IF NOT EXISTS kontak (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subjek VARCHAR(150) NOT NULL,
    pesan TEXT NOT NULL,
    status ENUM('baru', 'dibaca') NOT NULL DEFAULT 'baru',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- === TABEL PROFIL WEBSITE (INFORMASI HALAMAN PROFIL TAMU) ===
CREATE TABLE IF NOT EXISTS profil_web (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_galeri VARCHAR(150) NOT NULL,
    tagline VARCHAR(255) NOT NULL,
    deskripsi TEXT NOT NULL,
    visi TEXT NOT NULL,
    misi TEXT NOT NULL,
    alamat TEXT NOT NULL,
    email_kontak VARCHAR(100) NOT NULL,
    telp_kontak VARCHAR(20) NOT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- === DATA AWAL PROFIL WEBSITE ===
INSERT INTO profil_web (nama_galeri, tagline, deskripsi, visi, misi, alamat, email_kontak, telp_kontak)
VALUES (
    'Atelier Galeri Seni',
    'Merayakan Ekspresi Visual, Warna, dan Cerita di Balik Karya',
    'Atelier Galeri Seni adalah ruang pamer digital untuk menampilkan karya seni rupa, lukisan, ilustrasi, fotografi, serta catatan kreatif dari para seniman dan mahasiswa.',
    'Menjadi wadah kurasi dan apresiasi karya seni yang terbuka, inspiratif, dan mudah diakses.',
    '1. Memamerkan karya seni secara terstruktur dan estetis.\n2. Mendukung kreator berbagi proses kreatif melalui artikel.\n3. Menghubungkan penikmat seni dengan pembuat karya.',
    'Jl. Seni Rupa No. 15, Surabaya',
    'kurator@galeriseniku.id',
    '081234567890'
);

-- === DATA AWAL AKUN ADMIN & USER (Password: password) ===
INSERT INTO users (nama, npm, alamat, telp, email, password, role, status) VALUES
(
    'Admin Kurator',
    '0000000001',
    'Studio Galeri Pusat',
    '081234567890',
    'admin@galeriseniku.id',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    'admin',
    'aktif'
),
(
    'Raka Pratama',
    '22081010001',
    'Jl. Mawar No. 8',
    '085612345678',
    'seniman@galeriseniku.id',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    'user',
    'aktif'
);

-- === DATA AWAL ARTIKEL ===
INSERT INTO artikel (user_id, judul, slug, isi, status, views) VALUES
(
    2,
    'Mengenal Teknik Cat Minyak untuk Pemula',
    'mengenal-teknik-cat-minyak-untuk-pemula',
    'Cat minyak memberikan kedalaman warna dan fleksibilitas blending yang luar biasa. Mulailah dengan komposisi warna dasar, gunakan medium secukupnya, dan biarkan setiap lapisan mengering secara bertahap.',
    'published',
    24
),
(
    1,
    'Kurasi Pameran Digital: Menjaga Konsistensi Visual',
    'kurasi-pameran-digital-menjaga-konsistensi-visual',
    'Dalam pameran daring, pencahayaan foto karya dan deskripsi kuratorial memegang peranan penting agar pesan artistik tetap tersampaikan kepada pengunjung.',
    'published',
    18
);
