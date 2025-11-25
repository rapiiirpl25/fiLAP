<?php
// Selalu mulai sesi di awal
session_start();

// Hapus semua variabel sesi
$_SESSION = array();

// Hancurkan sesi
session_destroy();

// Arahkan pengguna kembali ke halaman beranda
header("location: beranda.php");
exit;