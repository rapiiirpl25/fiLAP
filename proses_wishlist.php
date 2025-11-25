<?php
session_start();
require_once 'db_config.php';

// 1. Wajib login
if (!isset($_SESSION['user_id'])) {
    // Jika tidak login, kirim ke halaman login
    header("Location: account.php");
    exit();
}

// 2. Ambil data yang dikirim dari form
$user_id = (int)$_SESSION['user_id'];
$product_id = (int)$_POST['product_id'];
$action = $_POST['action']; // 'add' atau 'remove'

// Ambil URL halaman sebelumnya untuk kembali
$redirect_url = $_POST['redirect_url'];
// Jika URL tidak ada, kembali ke beranda
if (empty($redirect_url)) {
    $redirect_url = 'beranda.php';
}

// 3. Lakukan aksi berdasarkan 'action'
if ($action == 'add') {
    // Tambah item
    $sql = "INSERT IGNORE INTO wishlist (user_id, product_id) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $user_id, $product_id);

} elseif ($action == 'remove') {
    // Hapus satu item
    $sql = "DELETE FROM wishlist WHERE user_id = ? AND product_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $user_id, $product_id);
    
} elseif ($action == 'clear') { 
    // --- [BARU] Hapus SEMUA item wishlist user ini ---
    $sql = "DELETE FROM wishlist WHERE user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
}

// 4. Eksekusi query dan kembali
if (isset($stmt)) {
    $stmt->execute();
    $stmt->close();
}
$conn->close();

header("Location: " . $redirect_url);
exit();
?>