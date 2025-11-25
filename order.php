<?php
session_start();
require_once 'db_config.php'; 

// 1. Cek Login
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: account.php"); 
    exit();
}

// 2. Cek ID Produk
if (!isset($_GET['id_produk']) || empty($_GET['id_produk'])) {
    header("Location: beranda.php"); 
    exit();
}

$user_id = (int)$_SESSION['user_id'];
$id_produk = (int)$_GET['id_produk'];

// 3. Ambil Produk
$sql_produk = "SELECT nama_p, harga_p, foto_p FROM " . TABLE_PRODUK . " WHERE id_p = ?";
$stmt_produk = $conn->prepare($sql_produk);
$stmt_produk->bind_param("i", $id_produk);
$stmt_produk->execute();
$result_produk = $stmt_produk->get_result();

if ($result_produk->num_rows == 0) {
    header("Location: beranda.php");
    exit();
}
$produk = $result_produk->fetch_assoc();
$stmt_produk->close();

// Proses Gambar
$string_gambar = $produk['foto_p'];
$array_gambar = explode(',', $string_gambar);
$gambar_pertama = trim($array_gambar[0]);

// 4. [PERBAIKAN] Ambil Nama, Telepon, dan Alamat dari tabel 'users'
$sql_user = "SELECT nama_lengkap, no_telpon, alamat FROM users WHERE user_id = ?";
$stmt_user = $conn->prepare($sql_user);
$stmt_user->bind_param("i", $user_id);
$stmt_user->execute();
$result_user = $stmt_user->get_result();

// Default Values
$nama_penerima = "Nama belum diatur";
$no_telpon = "-";
$alamat_display = "Alamat utama belum diatur. <a href='edit_profile.php'>Atur sekarang</a>"; 

if ($result_user->num_rows > 0) {
    $user_data = $result_user->fetch_assoc();
    
    if (!empty($user_data['nama_lengkap'])) {
        $nama_penerima = htmlspecialchars($user_data['nama_lengkap']);
    }
    if (!empty($user_data['no_telpon'])) {
        $no_telpon = htmlspecialchars($user_data['no_telpon']);
    }
    if (!empty($user_data['alamat'])) {
        $alamat_display = nl2br(htmlspecialchars($user_data['alamat']));
    }
}
$stmt_user->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Set Order - fiLAP</title>
    <link rel="stylesheet" href="order.css">
    <script>
        (function () {
            const savedTheme = localStorage.getItem('filap-theme') || 'light';
            document.documentElement.setAttribute('data-theme', savedTheme);
        })();
    </script>
</head>
<body>

    <?php include 'header.php'; ?>

    <main class="main-content">
        <div class="order-page-container">

            <div class="order-container">
                <form action="proses_order.php" method="POST">

                    <section class="order-section order-address">
                        <h3>Informasi Penerima</h3>
                        
                        <div class="receiver-info">
                            <strong><?php echo $nama_penerima; ?></strong> | <span><?php echo $no_telpon; ?></span>
                        </div>
                        
                        <p class="address-text"><?php echo $alamat_display; ?></p>
                        
                        <a href="edit_profile.php" class="btn-ubah-alamat">Ubah Informasi Penerima</a>
                    </section>

                    <section class="order-section order-product-summary">
                        <img src="<?php echo htmlspecialchars($gambar_pertama); ?>"
                        alt="<?php echo htmlspecialchars($produk['nama_p']); ?>">
                        <div class="product-info">
                            <h4><?php echo htmlspecialchars($produk['nama_p']); ?></h4>
                            <p class="price">Rp <?php echo number_format($produk['harga_p'], 0, ',', '.'); ?></p>
                        </div>
                    </section>

                    <section class="order-section payment-method">
                        <h3>Metode Pembayaran</h3>
                        <select name="metode_pembayaran" required>
                            <option value="">Pilih Metode Pembayaran...</option>
                            <option value="BCA">Transfer Bank BCA</option>
                            <option value="Mandiri">Transfer Bank Mandiri</option>
                        </select>
                    </section>

                    <input type="hidden" name="id_produk" value="<?php echo $id_produk; ?>">
                    <input type="hidden" name="harga_final" value="<?php echo $produk['harga_p']; ?>">

                    <button type="submit" class="btn-buy-now">Beli Sekarang</button>

                </form>
            </div>
        </div>
    </main>

    <?php include 'footer.php'; ?>

</body>
</html>