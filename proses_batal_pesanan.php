<?php
session_start();
require_once 'db_config.php';

// 1. Cek Login & POST
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: account.php");
    exit();
}
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: pesanan.php");
    exit();
}

$username = $_SESSION['username'];
$id_order = (int)$_POST['id_order'];

// 2. Validasi: Pastikan pesanan ini milik user dan statusnya masih bisa dibatalkan
$sql_cek = "SELECT status_pesanan FROM orders WHERE id_order = ? AND username = ?";
$stmt_cek = $conn->prepare($sql_cek);
$stmt_cek->bind_param("is", $id_order, $username);
$stmt_cek->execute();
$result_cek = $stmt_cek->get_result();

if ($result_cek->num_rows == 1) {
    $order = $result_cek->fetch_assoc();
    $status = $order['status_pesanan'];

    // Hanya boleh batal jika belum diproses admin
    if ($status == 'Menunggu Pembayaran' || $status == 'Menunggu Verifikasi') {
        
        // 3. Update status menjadi 'Dibatalkan'
        $sql_update = "UPDATE orders SET status_pesanan = 'Dibatalkan' WHERE id_order = ?";
        $stmt_update = $conn->prepare($sql_update);
        $stmt_update->bind_param("i", $id_order);
        
        if ($stmt_update->execute()) {
            // (Opsional) Kembalikan stok produk di sini jika perlu
            // ...
        }
        $stmt_update->close();
    }
}
$stmt_cek->close();
$conn->close();

// Kembali ke halaman pesanan
header("Location: pesanan.php");
exit();
?>