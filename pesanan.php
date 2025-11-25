<?php
session_start();
require_once 'db_config.php'; 

// 1. Cek Login
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: account.php");
    exit();
}
$username = $_SESSION['username'];

// 2. Query Pesanan
$sql = "SELECT 
            o.id_order, 
            o.tanggal_pesanan, 
            o.status_pesanan, 
            o.total_harga,
            (SELECT p.nama_p FROM order_items oi JOIN produk p ON oi.id_produk = p.id_p WHERE oi.id_order = o.id_order LIMIT 1) AS nama_produk,
            (SELECT p.foto_p FROM order_items oi JOIN produk p ON oi.id_produk = p.id_p WHERE oi.id_order = o.id_order LIMIT 1) AS foto_produk
        FROM 
            orders AS o
        WHERE 
            o.username = ?
        ORDER BY 
            o.tanggal_pesanan DESC"; 

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pesanan - fiLAP</title>
    
    <link rel="stylesheet" href="pesanan.css">
    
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
            
            <div class="page-header">
                <a href="javascript:history.back()" class="btn-back" aria-label="Kembali">&#8592;</a>
                <h1>Riwayat Pesanan Anda</h1>
            </div>

            <div class="pesanan-container-box">
                <div class="order-list-container">
                    <?php if ($result->num_rows == 0): ?>
                        <div class="order-card-empty">
                            <p>Anda belum memiliki riwayat pesanan.</p>
                            <a href="beranda.php" class="btn-profile">Mulai Belanja</a>
                        </div>
                    <?php else: ?>
                        <?php while ($order = $result->fetch_assoc()): ?>
                            <?php
                            // Logika Gambar
                            $string_gambar = $order['foto_produk'];
                            $array_gambar = explode(',', $string_gambar);
                            $gambar_pertama = trim($array_gambar[0]);
                            
                            // Logika Status
                            $status_asli = $order['status_pesanan'];
                            $status_display = htmlspecialchars($status_asli);
                            $bisa_batal = false; // Default tidak bisa batal

                            // Jika status masih awal, boleh batal
                            if ($status_asli == 'Menunggu Pembayaran' || $status_asli == 'Menunggu Verifikasi') {
                                $status_display = 'Menunggu Konfirmasi'; 
                                $bisa_batal = true;
                            }
                            
                            $status_class = str_replace(' ', '-', strtolower($status_asli));
                            ?>

                            <div class="order-card">
                                <div class="order-card-header">
                                    <span>Pesanan #<?php echo $order['id_order']; ?></span>
                                    
                                    <div class="header-right-group">
                                        <span class="status-<?php echo $status_class; ?>">
                                            <?php echo $status_display; ?>
                                        </span>

                                        <?php if ($bisa_batal): ?>
                                            <form action="proses_batal_pesanan.php" method="POST" onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?');" style="margin:0;">
                                                <input type="hidden" name="id_order" value="<?php echo $order['id_order']; ?>">
                                                <button type="submit" class="btn-batal">Batalkan</button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <div class="order-card-body">
                                    <img src="<?php echo htmlspecialchars($gambar_pertama); ?>" 
                                         alt="<?php echo htmlspecialchars($order['nama_produk']); ?>">
                                    <div class="order-info">
                                        <div class="order-product-name"><?php echo htmlspecialchars($order['nama_produk']); ?></div>
                                        <div class="order-date"><?php echo date("d M Y", strtotime($order['tanggal_pesanan'])); ?></div>
                                    </div>
                                </div>
                                <div class="order-card-footer">
                                    <span>Total Belanja</span>
                                    <strong>Rp <?php echo number_format($order['total_harga'], 0, ',', '.'); ?></strong>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php endif; ?>
                    <?php $stmt->close(); $conn->close(); ?>
                </div>
            </div>
        </div>
    </main>

    <?php include 'footer.php'; ?>

</body>
</html>