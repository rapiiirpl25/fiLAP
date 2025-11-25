<?php
require_once 'db_config.php';

// Ambil data dari form pendaftaran
$username = $_POST['username'];
$nama_lengkap = $_POST['name'];
$email = $_POST['email'];
$password_plain = $_POST['password'];

// Validasi dasar
if (empty($username) || empty($nama_lengkap) || empty($email) || empty($password_plain)) {
    header("Location: account.php?error=empty_signup");
    exit();
}

// HASH PASSWORD! Ini wajib untuk keamanan.
$password_hash = password_hash($password_plain, PASSWORD_BCRYPT);

// Masukkan ke tabel 'users' baru
$sql = "INSERT INTO users (username, nama_lengkap, email, password) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssss", $username, $nama_lengkap, $email, $password_hash);

if ($stmt->execute()) {
    // Pendaftaran berhasil, arahkan ke login
    $stmt->close();
    $conn->close();
    header("Location: account.php?success=registered");
    exit();
} else {
    // Gagal (kemungkinan username/email sudah ada)
    $stmt->close();
    $conn->close();
    // PERUBAHAN DI SINI: Kembalikan ke formdaftar.php, bukan account.php
    header("Location: formdaftar.php?error=exists");
    exit();
}
?>