<?php
session_start();
require_once 'db_config.php';

// 1. Cek Login
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: account.php");
    exit();
}

// 2. Ambil ID Order dari URL
if (!isset($_GET['id_order']) || empty($_GET['id_order'])) {
    header("Location: beranda.php"); 
    exit();
}

$id_order = (int)$_GET['id_order'];
$username = $_SESSION['username'];

// 3. Query Kwitansi
$sql = "SELECT 
            o.id_order, o.metode_pembayaran, o.tanggal_pesanan, o.alamat_pengiriman, o.total_harga,
            u.nama_lengkap, u.email, u.no_telpon,
            oi.jumlah, oi.harga_saat_beli,
            p.nama_p
        FROM 
            orders AS o
        JOIN 
            users AS u ON o.username = u.username
        JOIN 
            order_items AS oi ON o.id_order = oi.id_order
        JOIN 
            produk AS p ON oi.id_produk = p.id_p
        WHERE 
            o.id_order = ? AND o.username = ?"; 

$stmt = $conn->prepare($sql);
$stmt->bind_param("is", $id_order, $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Error: Kwitansi tidak ditemukan atau Anda tidak memiliki akses.");
}

$data = $result->fetch_assoc();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kwitansi Pesanan #<?php echo $data['id_order']; ?> - fiLAP</title>
    
    <link rel="stylesheet" href="kwitansi.css"> 
    
    <script>
        (function() {
            const savedTheme = localStorage.getItem('filap-theme') || 'light';
            document.documentElement.setAttribute('data-theme', savedTheme);
        })();
    </script>
</head>
<body>

    <?php include 'header.php'; ?>

    <main class="main-content">
        <div class="settings-wrapper">
            <h1>Kwitansi Pesanan</h1>
            
            <div class="settings-container"> 
                
                <div class="success-message">
                    <strong>Terima Kasih!</strong><br>
                    Bukti pembayaran telah kami terima. Admin akan segera memverifikasi pesanan Anda.
                </div>
                
                <div class="setting-item">
                    <div class="setting-label"><strong>ID Pesanan</strong></div>
                    <div class="setting-control-static">#<?php echo htmlspecialchars($data['id_order']); ?></div>
                </div>
                <div class="setting-item">
                    <div class="setting-label"><strong>Tanggal Pesan</strong></div>
                    <div class="setting-control-static"><?php echo date("d M Y, H:i", strtotime($data['tanggal_pesanan'])); ?></div>
                </div>
                
                <div class="setting-item">
                    <div class="setting-label"><strong>a/n</strong></div>
                    <div class="setting-control-static"><?php echo htmlspecialchars($data['nama_lengkap']); ?></div>
                </div>
                <div class="setting-item">
                    <div class="setting-label"><strong>Email</strong></div>
                    <div class="setting-control-static"><?php echo htmlspecialchars($data['email']); ?></div>
                </div>
                
                <div class="setting-item">
                    <div class="setting-label"><strong>No. Telepon</strong></div>
                    <div class="setting-control-static"><?php echo htmlspecialchars($data['no_telpon'] ?? '-'); ?></div>
                </div>

                <div class="setting-item">
                    <div class="setting-label"><strong>Alamat Pengiriman</strong></div>
                    <div class="setting-control-static profile-address"><?php echo nl2br(htmlspecialchars($data['alamat_pengiriman'])); ?></div>
                </div>
                <div class="setting-item">
                    <div class="setting-label"><strong>Metode Pengiriman</strong></div>
                    <div class="setting-control-static">JNT (Gratis)</div>
                </div>
                <div class="setting-item">
                    <div class="setting-label"><strong>Produk</strong></div>
                    <div class="setting-control-static"><?php echo htmlspecialchars($data['nama_p']); ?></div>
                </div>
                <div class="setting-item">
                    <div class="setting-label"><strong>Jumlah Pembelian</strong></div>
                    <div class="setting-control-static"><?php echo htmlspecialchars($data['jumlah']); ?></div>
                </div>
                <div class="setting-item">
                    <div class="setting-label"><strong>Total Harga</strong></div>
                    <div class="price-highlight">Rp <?php echo number_format($data['total_harga'], 0, ',', '.'); ?></div>
                </div>
                <div class="setting-item">
                    <div class="setting-label"><strong>Metode Pembayaran</strong></div>
                    <div class="setting-control-static"><?php echo htmlspecialchars($data['metode_pembayaran']); ?></div>
                </div>
                <div class="btn-beranda-wrapper">
                    <a href="beranda.php" class="btn-beranda">Kembali ke Beranda</a>
                </div>
            </div>
        </div>
    </main>

    <?php include 'footer.php'; ?>
    
</body>
</html>