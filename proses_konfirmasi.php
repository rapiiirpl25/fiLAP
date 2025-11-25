<?php
session_start();
require_once 'db_config.php';

// 1. Cek Login & Request
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: account.php");
    exit();
}
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: konfirmasi.php");
    exit();
}

$username = $_SESSION['username'];
$id_order = $_POST['id_order'];

// --- [LOGIKA BARU: VERIFIKASI ID ORDER] ---
// Cek apakah ID Order ini ada DAN milik user yang sedang login
$sql_cek = "SELECT id_order FROM orders WHERE id_order = ? AND username = ?";
$stmt_cek = $conn->prepare($sql_cek);
$stmt_cek->bind_param("is", $id_order, $username);
$stmt_cek->execute();
$result_cek = $stmt_cek->get_result();

if ($result_cek->num_rows == 0) {
    // JIKA SALAH: Jangan lanjut upload, kembalikan ke form dengan pesan error
    $stmt_cek->close();
    $conn->close();
    header("Location: konfirmasi.php?status=invalid_order");
    exit();
}
$stmt_cek->close();
// ------------------------------------------

// 2. Proses Upload (Lanjut jika ID benar)
$target_dir = "uploads/bukti/"; 
$original_filename = basename($_FILES["bukti_transfer"]["name"]);
$file_type = strtolower(pathinfo($original_filename, PATHINFO_EXTENSION));

// Buat nama unik
$nama_file_baru = $id_order . "_" . $username . "_" . uniqid() . "." . $file_type;
$target_file = $target_dir . $nama_file_baru;

// Validasi Ekstensi
if($file_type != "jpg" && $file_type != "png" && $file_type != "jpeg") {
    header("Location: konfirmasi.php?status=invalid_type"); // Opsional: handle tipe file salah
    exit();
}

// Upload dan Simpan
if (move_uploaded_file($_FILES["bukti_transfer"]["tmp_name"], $target_file)) {
    try {
        $sql = "INSERT INTO konfirmasi_pembayaran (id_order, username, nama_file_bukti) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iss", $id_order, $username, $nama_file_baru);
        
        if ($stmt->execute()) {
            // Update status pesanan agar admin tahu ada konfirmasi baru
            $sql_update = "UPDATE orders SET status_pesanan = 'Menunggu Verifikasi' WHERE id_order = ?";
            $stmt_up = $conn->prepare($sql_update);
            $stmt_up->bind_param("i", $id_order);
            $stmt_up->execute();

            $stmt->close();
            $conn->close();
            header("Location: kwitansi.php?id_order=" . $id_order);
            exit();
        } 
    } catch (Exception $e) {
        die("Error Database: " . $e->getMessage());
    }
} else {
    die("Gagal mengupload file.");
}
?>