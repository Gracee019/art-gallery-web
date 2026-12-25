# Panduan Deploy Online & Pemulihan Branch

## 1. Struktur Branch Git
- **`main`**: Kondisi awal yang sudah teruji berjalan di lokal Linux Mint. Jangan diubah jika ingin selalu punya titik pemulihan aman.
- **`deploy-prep`**: Branch persiapan deploy online (penambahan `database.local.php` override, environment variables, dan `galeri_seni_hosting.sql`).

### Cara Memulihkan ke Kondisi Semula (`main`)
Jika terjadi kesalahan saat uji coba deploy, jalankan:
```bash
git checkout main
```

---

## 2. Langkah Deploy ke PHP Hosting (cPanel / InfinityFree)
1. **Buat Database MySQL** di Control Panel hosting Anda.
2. **Import Database di phpMyAdmin Online**:
   - Buka phpMyAdmin dari Control Panel hosting.
   - Klik nama database Anda di panel kiri.
   - Buka tab **Import** → pilih file `database/galeri_seni_hosting.sql` → klik **Import / Go**.
3. **Upload File Proyek**:
   - Upload seluruh isi folder `web-galeri-seni/` ke folder `htdocs/` atau `public_html/` di hosting (kecuali `.git/`).
   - Pastikan folder `uploads/profiles/`, `uploads/galeri/`, dan `uploads/artikel/` memiliki permission `755`.
4. **Atur Kredensial Database Hosting**:
   - Salin `config/database.local.example.php` menjadi `config/database.local.php` di server hosting.
   - Isi `DB_HOST`, `DB_NAME`, `DB_USER`, dan `DB_PASS` sesuai data MySQL dari Control Panel hosting.
   - File `config/database.local.php` otomatis diabaikan oleh `.gitignore`, sehingga password hosting tidak ikut ter-push ke GitHub.
