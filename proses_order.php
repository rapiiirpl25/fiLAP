<?php
session_start();
require_once 'db_config.php';

// 1. Cek Login & Data POST
if (!isset($_SESSION['user_id']) || !isset($_SESSION['username'])) {
    header("Location: account.php");
    exit();
}
if ($_SERVER["REQUEST_METHOD"] != "POST" || empty($_POST['id_produk'])) {
    header("Location: beranda.php");
    exit();
}

// 2. Ambil data
$user_id = (int)$_SESSION['user_id'];
$username = $_SESSION['username']; 
$id_produk = (int)$_POST['id_produk'];
$harga_final = (float)$_POST['harga_final'];
$metode_pembayaran = $_POST['metode_pembayaran'];

// 3. Cek Alamat dari tabel 'users'
$sql_user = "SELECT alamat FROM users WHERE user_id = ?";
$stmt_user = $conn->prepare($sql_user);
$stmt_user->bind_param("i", $user_id);
$stmt_user->execute();
$result_user = $stmt_user->get_result();
$user = $result_user->fetch_assoc();
$alamat_pengiriman = $user['alamat'];
$stmt_user->close();

// 4. Validasi Alamat
if (empty($alamat_pengiriman)) {
    header("Location: order.php?id_produk=" . $id_produk . "&error=no_address");
    exit();
}

// 5. Mulai Transaksi Database
$conn->begin_transaction();

try {
    // Langkah 1: Buat pesanan baru
    $status_pesanan = 'Menunggu Pembayaran';
    
    $sql_order = "INSERT INTO orders (username, total_harga, status_pesanan, metode_pembayaran, alamat_pengiriman) 
                  VALUES (?, ?, ?, ?, ?)";
    $stmt_order = $conn->prepare($sql_order);
    $stmt_order->bind_param("sdsss", $username, $harga_final, $status_pesanan, $metode_pembayaran, $alamat_pengiriman);
    $stmt_order->execute();
    
    $new_order_id = $conn->insert_id;
    $stmt_order->close();
    
    // Langkah 2: Masukkan item
    $jumlah = 1;
    $sql_items = "INSERT INTO order_items (id_order, id_produk, jumlah, harga_saat_beli) 
                  VALUES (?, ?, ?, ?)";
    $stmt_items = $conn->prepare($sql_items);
    $stmt_items->bind_param("iiid", $new_order_id, $id_produk, $jumlah, $harga_final);
    $stmt_items->execute();
    $stmt_items->close();

    // Langkah 3: Kurangi stok
    $sql_stock = "UPDATE " . TABLE_PRODUK . " SET stok_p = stok_p - ? WHERE id_p = ?";
    $stmt_stock = $conn->prepare($sql_stock);
    $stmt_stock->bind_param("ii", $jumlah, $id_produk);
    $stmt_stock->execute();
    $stmt_stock->close();

    // Jika semua berhasil, simpan perubahan
    $conn->commit();
    
    // [PERBAIKAN PENTING] Sertakan id_order di sini!
    header("Location: order_sukses.php?id_order=" . $new_order_id);
    exit();

} catch (mysqli_sql_exception $exception) {
    $conn->rollback();
    $conn->close();
    
    echo "Terjadi kesalahan. Pesanan dibatalkan. Error: " . $exception->getMessage();
    exit();
}
?>