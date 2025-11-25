<?php
session_start();
require_once 'db_config.php';

// Cek Admin
if (!isset($_SESSION['loggedin']) || $_SESSION['role'] !== 'admin') {
    die("Akses Ditolak.");
}

// 1. KONFIRMASI ORDER
if (isset($_GET['act']) && $_GET['act'] == 'confirm_order') {
    $id = (int)$_GET['id'];
    // Update Order
    $conn->query("UPDATE orders SET status_pesanan = 'Sedang Diproses' WHERE id_order = $id");
    // Update Konfirmasi
    $conn->query("UPDATE konfirmasi_pembayaran SET status = 'Disetujui' WHERE id_order = $id");
    
    header("Location: dashboard.php#section-orders");
}

// 2. BATALKAN ORDER
if (isset($_GET['act']) && $_GET['act'] == 'cancel_order') {
    $id = (int)$_GET['id'];
    
    // Kembalikan Stok (Logika cerdas)
    // 1. Ambil barang di order ini
    $items = $conn->query("SELECT id_produk, jumlah FROM order_items WHERE id_order = $id");
    while($item = $items->fetch_assoc()) {
        // 2. Kembalikan stok ke produk
        $pid = $item['id_produk'];
        $qty = $item['jumlah'];
        $conn->query("UPDATE produk SET stok_p = stok_p + $qty WHERE id_p = $pid");
    }

    // Update status
    $conn->query("UPDATE orders SET status_pesanan = 'Dibatalkan (Admin)' WHERE id_order = $id");
    
    header("Location: dashboard.php#section-orders");
}

// 3. HAPUS REVIEW
if (isset($_GET['act']) && $_GET['act'] == 'delete_review') {
    $id = (int)$_GET['id'];
    $conn->query("DELETE FROM reviews WHERE id_review = $id");
    header("Location: dashboard.php#section-reviews");
}

// 4. UPDATE PRODUK (POST)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'update_product') {
    $id_p = (int)$_POST['id_p'];
    $nama = $_POST['nama_p'];
    $harga = $_POST['harga_p'];
    $stok = $_POST['stok_p'];
    $desc = $_POST['deskripsi_p'];
    $foto = $_POST['foto_text']; // Kita pakai text input dulu biar mudah edit link

    $stmt = $conn->prepare("UPDATE produk SET nama_p=?, harga_p=?, stok_p=?, deskripsi_p=?, foto_p=? WHERE id_p=?");
    $stmt->bind_param("sdissi", $nama, $harga, $stok, $desc, $foto, $id_p);
    
    if($stmt->execute()) {
        echo "<script>alert('Produk Berhasil Diupdate!'); window.location.href='dashboard.php#section-products';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>