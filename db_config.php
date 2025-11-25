<?php
// dbconfig.php

// Konfigurasi koneksi database
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'kp1');

// Definisikan KEDUA tabel di sini agar jelas
define('TABLE_SIGNUP', 'signup'); // Tabel data utama pengguna
define('TABLE_SIGNIN', 'signin'); // Tabel untuk mencatat login berhasil
define('TABLE_PRODUK', 'produk'); // <-- TAMBAHKAN BARIS INI
define('TABLE_USERS', 'users'); // Tabel utama pengguna

// Buat koneksi
$conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// Cek koneksi
if ($conn->connect_error) {
    error_log("Koneksi database gagal: " . $conn->connect_error);
    // Tampilkan pesan error umum ke pengguna
    die("Tidak dapat terhubung ke server. Silakan coba lagi nanti.");
}
?>