<?php
require_once 'db_config.php';
session_start();

$username = $_POST['username'];
$password = $_POST['password'];

if (empty($username) || empty($password)) {
    header("Location: account.php?error=empty");
    exit();
}

// 1. Ambil data dari tabel 'users'
$sql = "SELECT user_id, username, password, role FROM users WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 1) {
    $user = $result->fetch_assoc();

    // 2. Verifikasi password
    if (password_verify($password, $user['password'])) {
        // Password cocok!
        session_regenerate_id(true);
        
        // 3. Simpan SEMUA data penting ke session
        $_SESSION['loggedin'] = true;
        $_SESSION['user_id']  = $user['user_id'];  // <-- INI KUNCINYA
        $_SESSION['username'] = $user['username'];
        $_SESSION['role']     = $user['role'];

        header("Location: beranda.php");
        exit();

        if (password_verify($password, $user['password'])) {
        // Password cocok!
        session_regenerate_id(true);
        
        // 3. Simpan SEMUA data penting ke session
        $_SESSION['loggedin'] = true;
        $_SESSION['user_id']  = $user['user_id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role']     = $user['role'];

        // --- [PERBAIKAN: CEK ROLE SEBELUM PINDAH HALAMAN] ---
        if ($user['role'] === 'admin') {
            // Jika Admin -> Ke Dashboard
            header("Location: dashboard.php");
        } else {
            // Jika User Biasa -> Ke Beranda
            header("Location: beranda.php");
        }
        exit();
    }
    }
}

// Jika gagal (user tidak ada atau password salah)
header("Location: account.php?error=wrongpass");
exit();
?>