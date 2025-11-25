<?php
session_start();
require_once 'db_config.php';

// 1. Wajib login
if (!isset($_SESSION['user_id'])) {
    header("Location: account.php");
    exit();
}

$user_id = (int) $_SESSION['user_id'];

// 2. Query JOIN untuk mengambil data PRODUK berdasarkan data WISHLIST
$sql = "SELECT p.id_p, p.nama_p, p.harga_p, p.foto_p 
        FROM wishlist w
        JOIN " . TABLE_PRODUK . " p ON w.product_id = p.id_p
        WHERE w.user_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

// Hitung jumlah wishlist
$wishlist_count = $result->num_rows;

// Ambil array item
$wishlist_items = [];
$result->data_seek(0);
while ($row_wish = $result->fetch_assoc()) {
    $wishlist_items[] = $row_wish['id_p'];
}
$result->data_seek(0);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Wishlist Saya | fiLAP</title>
    <link rel="stylesheet" href="wishlist.css">
    <script>
        (function () {
            const savedTheme = localStorage.getItem('filap-theme') || 'light';
            document.documentElement.setAttribute('data-theme', savedTheme);
        })();
    </script>
</head>

<body>

    <?php include 'header.php'; ?>

    <div class="main-content">
        <div class="settings-wrapper">
            
            <div class="page-header">
                <a href="beranda.php" class="btn-back" aria-label="Kembali">
                    &#8592;
                </a>
                <h1>Wishlist Saya</h1>
            </div>

            <div class="wishlist-container-box">
                <div class="wishlist-list-container">
                    <?php
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            // Ambil gambar pertama
                            $array_gambar = explode(',', $row["foto_p"]);
                            $gambar_pertama = trim($array_gambar[0]);
                            ?>
                            <div class="wishlist-card">
                                
                                <div class="wishlist-card-header">
                                    <span><?php echo htmlspecialchars($row["nama_p"]); ?></span>
                                </div>

                                <div class="wishlist-card-body">
                                    <a href="detail_produk.php?id=<?php echo $row["id_p"]; ?>" style="text-decoration: none;">
                                        <img src="<?php echo htmlspecialchars($gambar_pertama); ?>" alt="<?php echo htmlspecialchars($row["nama_p"]); ?>" loading="lazy">
                                    </a>
                                    <div class="wishlist-info">
                                        <h3 class="wishlist-product-name"><?php echo htmlspecialchars($row["nama_p"]); ?></h3>
                                        <p class="wishlist-price">Rp <?php echo number_format($row["harga_p"], 0, ',', '.'); ?></p>
                                    </div>
                                </div>

                                <div class="wishlist-card-footer">
                                    <a href="order.php?id_produk=<?php echo $row["id_p"]; ?>" class="btn-buy">Beli Sekarang</a>
                                    <form action="proses_wishlist.php" method="POST" class="wish-form-header">
                                        <input type="hidden" name="product_id" value="<?php echo $row["id_p"]; ?>">
                                        <input type="hidden" name="redirect_url" value="wishlist.php">
                                        <input type="hidden" name="action" value="remove">
                                        <button type="submit" class="wish-btn-header" title="Hapus dari Wishlist">
                                            <span class="heart">Hapus</span>
                                        </button>
                                    </form>
                                </div>

                            </div>
                            <?php
                        }
                    } else {
                        ?>
                        <div class="wishlist-card-empty">
                            <p>Wishlist Anda masih kosong.</p>
                            <a href="beranda.php" class="btn-profile">Mulai Belanja</a>
                        </div>
                        <?php
                    }
                    $stmt->close();
                    $conn->close();
                    ?>
                </div>
            </div>

        </div>
    </div>

    <?php include 'footer.php'; ?>

</body>

</html>