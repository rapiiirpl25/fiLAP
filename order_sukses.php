<?php
session_start();
require_once 'db_config.php';

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: account.php");
    exit();
}

$username = $_SESSION['username'];
$id_order_display = "-"; 
$total_harga_display = "0";
$metode_pembayaran = ""; 

if (isset($_GET['id_order'])) {
    $id_order = (int)$_GET['id_order'];
    $id_order_display = "#" . $id_order; 

    $sql = "SELECT total_harga, metode_pembayaran FROM orders WHERE id_order = ? AND username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("is", $id_order, $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows == 1) {
        $order_data = $result->fetch_assoc();
        $total_harga_display = number_format($order_data['total_harga'], 0, ',', '.');
        $metode_pembayaran = $order_data['metode_pembayaran'];
    }
    $stmt->close();
} else {
    header("Location: beranda.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Berhasil - fiLAP</title>
    <link rel="stylesheet" href="order_sukses.css"> 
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
        <div class="order-page-container">
            <div class="success-container">
                <h1>Pesanan Berhasil!</h1>
                <p>Terima kasih, <?php echo htmlspecialchars($username); ?>.</p>
                <p>Pesanan Anda (Nomor <?php echo $id_order_display; ?>) telah kami terima dan menunggu pembayaran.</p>
                
                <div class="payment-instructions">
                    <h3>Lakukan Pembayaran</h3>
                    <p>Silakan lakukan transfer sejumlah:</p>
                    <h2 class="total-payment">Rp <?php echo $total_harga_display; ?></h2>
                    <p>Ke Rekening Berikut:</p> 

                    <?php if ($metode_pembayaran == 'BCA'): ?>
                        <div class="bank-account">
                            <strong>BCA</strong><br>
                            No. Rek : <strong>250-2512-2008</strong><br>
                            A/n : fiLAP Indonesia
                        </div>
                    <?php elseif ($metode_pembayaran == 'Mandiri'): ?>
                        <div class="bank-account">
                            <strong>Mandiri</strong><br>
                            No. Rek : <strong>025-1225-2008</strong><br>
                            A/n : fiLAP Indonesia 
                        </div>
                    <?php else: ?>
                        <p>Metode pembayaran tidak dikenali. Silakan hubungi admin.</p>
                    <?php endif; ?>
                    
                </div>
                
                <a href="konfirmasi.php" class="btn-confirm">
                    Konfirmasi Pembayaran
                </a>
            </div>
        </div>
    </main>

    <?php include 'footer.php'; ?>

    <script>
        let isConfirming = false;

        // Deteksi jika tombol konfirmasi diklik
        const btnConfirm = document.querySelector('.btn-confirm');
        if (btnConfirm) {
            btnConfirm.addEventListener('click', () => {
                isConfirming = true; // Tandai bahwa user memang ingin lanjut konfirmasi
            });
        }

        // Event listener saat user ingin meninggalkan halaman (reload, close, back)
        window.addEventListener('beforeunload', (e) => {
            // Jika BUKAN sedang menuju konfirmasi, tampilkan peringatan
            if (!isConfirming) {
                e.preventDefault();
                // Pesan standar browser akan muncul ("Changes you made may not be saved" dll.)
                // Browser modern tidak mengizinkan custom message di sini demi keamanan.
                e.returnValue = ''; 
            }
        });
    </script>
</body>
</html>