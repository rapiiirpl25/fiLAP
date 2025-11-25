<?php
session_start();
require_once 'db_config.php';

// 1. Pastikan user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: account.php");
    exit();
}

// 2. Ambil semua data dari form yang dikirim
$user_id = (int)$_SESSION['user_id'];
$nama_lengkap = $_POST['nama_lengkap'];
$no_telepon = $_POST['no_telepon'];
$alamat = $_POST['alamat'];
$password_baru = $_POST['password']; // Ini mungkin kosong

// 3. Bangun kueri UPDATE untuk tabel 'users'
// Kita akan update nama, no_telpon, dan alamat.
// Password hanya akan di-update JIKA DIISI.

// Siapkan parameter dan tipe data dasar
$sql = "UPDATE users SET 
            nama_lengkap = ?,
            no_telpon = ?,
            alamat = ?
        WHERE user_id = ?";
$types = "sssi"; // s = string, i = integer
$params = [$nama_lengkap, $no_telepon, $alamat, $user_id];

// 4. Cek apakah pengguna ingin mengganti password
if (!empty($password_baru)) {
    
    // Jika password baru diisi, kita perlu HASH dulu
    $password_hash = password_hash($password_baru, PASSWORD_BCRYPT);
    
    // Ubah kueri SQL untuk menyertakan update password
    $sql = "UPDATE users SET 
                nama_lengkap = ?,
                no_telpon = ?,
                alamat = ?,
                password = ? 
            WHERE user_id = ?";
            
    // Ubah juga tipe dan parameternya
    $types = "ssssi"; // s = string, s, s, s, i
    $params = [$nama_lengkap, $no_telepon, $alamat, $password_hash, $user_id];
}

// 5. Eksekusi kueri
$stmt = $conn->prepare($sql);
// '...' adalah "splat operator", untuk memasukkan array $params ke bind_param
$stmt->bind_param($types, ...$params); 

if ($stmt->execute()) {
    // Berhasil disimpan
    $stmt->close();
    $conn->close();
    // Kembalikan ke halaman profil (bukan edit) dengan pesan sukses
    header("Location: profile.php?status=updated");
    exit();
} else {
    // Gagal disimpan
    $error = $stmt->error;
    $stmt->close();
    $conn->close();
    echo "Terjadi kesalahan saat menyimpan perubahan: " . $error;
    exit();
}
?>