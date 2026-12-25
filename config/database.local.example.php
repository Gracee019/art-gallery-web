<?php
// === TEMPLATE KONFIGURASI DATABASE UNTUK HOSTING / DEPLOY ===
// Salin file ini menjadi config/database.local.php di server hosting,
// lalu isi sesuai data MySQL dari Control Panel (cPanel / InfinityFree).

define('DB_HOST', 'sqlXXX.nama-hosting.com');
define('DB_PORT', '3306');
define('DB_NAME', 'nama_database_hosting');
define('DB_USER', 'username_mysql_hosting');
define('DB_PASS', 'password_mysql_hosting');
