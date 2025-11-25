<?php
session_start();
require_once 'db_config.php';

// 1. Cek ID Produk
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: beranda.php");
    exit();
}

$id_produk = (int) $_GET['id'];

// --- LOGIKA SIMPAN REVIEW (POST) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_review'])) {
    if (!isset($_SESSION['loggedin'])) {
        header("Location: account.php");
        exit();
    }

    $u_name = $_SESSION['username'];
    $rating = (int) $_POST['rating'];
    $komentar = $_POST['komentar'];
    $foto_review = null;

    // Upload Foto Review (Opsional)
    if (!empty($_FILES['foto_review']['name'])) {
        $target_dir = "uploads/reviews/";
        if (!is_dir($target_dir))
            mkdir($target_dir, 0777, true);

        $ext = pathinfo($_FILES['foto_review']['name'], PATHINFO_EXTENSION);
        $nama_file = "rev_" . $id_produk . "_" . uniqid() . "." . $ext;

        if (move_uploaded_file($_FILES['foto_review']['tmp_name'], $target_dir . $nama_file)) {
            $foto_review = $nama_file;
        }
    }

    $sql_rev = "INSERT INTO reviews (id_produk, username, rating, komentar, foto_review) VALUES (?, ?, ?, ?, ?)";
    $stmt_rev = $conn->prepare($sql_rev);
    $stmt_rev->bind_param("isiss", $id_produk, $u_name, $rating, $komentar, $foto_review);
    $stmt_rev->execute();
    // Refresh halaman agar tidak resubmit saat refresh
    header("Location: detail_produk.php?id=" . $id_produk);
    exit();
}
// -----------------------------------

// 2. Ambil Data Produk
$sql_produk = "SELECT * FROM " . TABLE_PRODUK . " WHERE id_p = ?";
$stmt_produk = $conn->prepare($sql_produk);
$stmt_produk->bind_param("i", $id_produk);
$stmt_produk->execute();
$result_produk = $stmt_produk->get_result();

if ($result_produk->num_rows == 0) {
    echo "Produk tidak ditemukan.";
    exit();
}
$produk = $result_produk->fetch_assoc();

// Pecah Gambar Slider
$array_gambar = explode(',', $produk['foto_p']);
$jumlah_gambar = count($array_gambar);

// 3. Cek Wishlist
$sudah_di_wishlist = false;
if (isset($_SESSION['user_id'])) {
    $user_id_cek = (int) $_SESSION['user_id'];
    $sql_wish = "SELECT * FROM wishlist WHERE user_id = ? AND product_id = ?";
    $stmt_wish = $conn->prepare($sql_wish);
    $stmt_wish->bind_param("ii", $user_id_cek, $id_produk);
    $stmt_wish->execute();
    if ($stmt_wish->get_result()->num_rows > 0)
        $sudah_di_wishlist = true;
}

// 4. Ambil Data Review
$sql_get_review = "SELECT * FROM reviews WHERE id_produk = ? ORDER BY tanggal_review DESC";
$stmt_get_rev = $conn->prepare($sql_get_review);
$stmt_get_rev->bind_param("i", $id_produk);
$stmt_get_rev->execute();
$result_reviews = $stmt_get_rev->get_result();
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail - <?php echo htmlspecialchars($produk['nama_p']); ?> | fiLAP</title>
    <link rel="stylesheet" href="detail_produk.css">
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

        <div class="product-detail-container">

            <section class="product-image">
                <div class="slider-wrapper">
                    <div class="slider-container">
                        <div class="slider-track" id="slider-track">
                            <?php foreach ($array_gambar as $gambar): ?>
                                <div class="slider-item">
                                    <img src="<?php echo trim($gambar); ?>" alt="Foto Produk">
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php if ($jumlah_gambar > 1): ?>
                        <button class="slider-btn prev" id="slider-prev">&#10094;</button>
                        <button class="slider-btn next" id="slider-next">&#10095;</button>
                    <?php endif; ?>
                </div>

                <a href="order.php?id_produk=<?php echo $produk['id_p']; ?>" class="btn-buy-now" data-lang-key="buyNow">Beli Sekarang</a>

                <div class="product-actions">
                    <?php if (isset($_SESSION['loggedin'])): ?>
                        <form action="proses_wishlist.php" method="POST">
                            <input type="hidden" name="product_id" value="<?php echo $produk['id_p']; ?>">
                            <input type="hidden" name="redirect_url" value="<?php echo htmlspecialchars($_SERVER['REQUEST_URI']); ?>">
                            
                            <?php if ($sudah_di_wishlist): ?>
                                <input type="hidden" name="action" value="remove">
                                <button type="submit" class="btn-wishlist remove" data-lang-key="btnRemoveWishlist">Hapus dari Wishlist 💔</button>
                            <?php else: ?>
                                <input type="hidden" name="action" value="add">
                                <button type="submit" class="btn-wishlist add" data-lang-key="btnAddWishlist">Masukkan ke Wishlist ❤️</button>
                            <?php endif; ?>
                            
                        </form>
                    <?php else: ?>
                        <a href="account.php" class="btn-wishlist add" data-lang-key="btnLoginWishlist">Login untuk Wishlist ❤️</a>
                    <?php endif; ?>
                    
                    <button type="button" class="btn-share" id="tombol-share" data-lang-key="btnShare">Bagikan 🔗</button>
                </div>
            </section>

            <section class="product-info">
                <div class="page-header">
                    <a href="beranda.php" class="btn-back" aria-label="Kembali">&#8592;</a>
                </div>

                <h1 class="product-name"><?php echo htmlspecialchars($produk['nama_p']); ?></h1>
                <p class="product-price">Rp <?php echo number_format($produk['harga_p'], 0, ',', '.'); ?></p>
                
                <p class="product-stok">
                    <strong data-lang-key="labelStock">Stok Tersisa:</strong> <?php echo (int) $produk['stok_p']; ?> unit
                </p>

                <div class="product-description">
                    <h2 data-lang-key="labelDescription">Deskripsi Produk</h2>
                    <p><?php echo nl2br(htmlspecialchars($produk['deskripsi_p'])); ?></p>
                </div>
            </section>
        </div>

        <div class="review-container">
            <h2><span data-lang-key="labelReviews">Ulasan Pelanggan</span> (<?php echo $result_reviews->num_rows; ?>)</h2>

            <?php if (isset($_SESSION['loggedin'])): ?>
                <div class="review-form-box">
                    <h3 data-lang-key="labelWriteReview">Tulis Ulasan Anda</h3>
                    <form action="" method="POST" enctype="multipart/form-data">
                        <div class="rating-input">
                            <label data-lang-key="labelGiveStars">Beri Bintang:</label>
                            <select name="rating" required>
                                <option value="5">⭐⭐⭐⭐⭐ (5/5)</option>
                                <option value="4">⭐⭐⭐⭐ (4/5)</option>
                                <option value="3">⭐⭐⭐ (3/5)</option>
                                <option value="2">⭐⭐ (2/5)</option>
                                <option value="1">⭐ (1/5)</option>
                            </select>
                        </div>
                        <div class="comment-input">
                            <textarea name="komentar" placeholder="Bagaimana pendapat Anda tentang produk ini?" data-lang-key="placeholderReview" required></textarea>
                        </div>
                        <div class="file-input">
                            <label data-lang-key="labelUploadPhoto">Upload Foto (Opsional):</label>
                            <input type="file" name="foto_review" accept="image/*">
                        </div>
                        <button type="submit" name="submit_review" class="btn-submit-review" data-lang-key="btnSendReview">Kirim Ulasan</button>
                    </form>
                </div>
            <?php else: ?>
                <p>
                    <a href="account.php" style="color: #0d6efd; font-weight:bold;" data-lang-key="btnLogin">Login</a> 
                    <span data-lang-key="textLoginForReview">untuk menulis ulasan.</span>
                </p>
            <?php endif; ?>

            <div class="review-list">
                <?php if ($result_reviews->num_rows > 0): ?>
                    <?php while ($row = $result_reviews->fetch_assoc()): ?>
                        <div class="review-item">
                            <div class="review-header">
                                <strong><?php echo htmlspecialchars($row['username']); ?></strong>
                                <span class="stars"><?php echo str_repeat('⭐', $row['rating']); ?></span>
                                <span class="date"><?php echo date('d M Y', strtotime($row['tanggal_review'])); ?></span>
                            </div>
                            <p class="review-text"><?php echo htmlspecialchars($row['komentar']); ?></p>
                            <?php if (!empty($row['foto_review'])): ?>
                                <img src="uploads/reviews/<?php echo htmlspecialchars($row['foto_review']); ?>" class="review-img"
                                    alt="Foto Ulasan">
                            <?php endif; ?>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p class="no-reviews" data-lang-key="textNoReviews">Belum ada ulasan untuk produk ini.</p>
                <?php endif; ?>
            </div>
        </div>
        <div id="reviewLightbox" class="lightbox">
            <span class="lightbox-close">&times;</span>
            <img class="lightbox-content" id="lightboxImg">
        </div>
    </main>

    <?php include 'footer.php'; ?>

    <script>
        // Logika Slider & Share (Disalin dari kode Anda sebelumnya)
        (function init() {
            const track = document.getElementById("slider-track");
            const prevBtn = document.getElementById("slider-prev");
            const nextBtn = document.getElementById("slider-next");
            if (track && prevBtn && nextBtn) {
                const totalItems = <?php echo $jumlah_gambar; ?>;
                let currentIndex = 0;
                function updateButtons() {
                    prevBtn.disabled = (currentIndex === 0);
                    nextBtn.disabled = (currentIndex === totalItems - 1);
                }
                prevBtn.addEventListener('click', () => {
                    if (currentIndex > 0) { currentIndex--; track.style.transform = `translateX(-${currentIndex * 100}%)`; updateButtons(); }
                });
                nextBtn.addEventListener('click', () => {
                    if (currentIndex < totalItems - 1) { currentIndex++; track.style.transform = `translateX(-${currentIndex * 100}%)`; updateButtons(); }
                });
                updateButtons();
            }

            const shareButton = document.getElementById("tombol-share");
            if (shareButton) {
                shareButton.addEventListener('click', () => {
                    if (navigator.share) {
                        navigator.share({ title: 'Lihat Produk Ini!', url: window.location.href });
                    } else {
                        navigator.clipboard.writeText(window.location.href).then(() => alert("Link disalin!"));
                    }
                });
            }
        })();
        // [LOGIKA LIGHTBOX GAMBAR REVIEW]
        const lightbox = document.getElementById('reviewLightbox');
        const lightboxImg = document.getElementById('lightboxImg');
        const closeBtn = document.querySelector('.lightbox-close');

        // Cari semua gambar review
        const reviewImages = document.querySelectorAll('.review-img');

        reviewImages.forEach(img => {
            img.addEventListener('click', function () {
                lightbox.style.display = "block";
                lightboxImg.src = this.src;
            });
        });

        if (closeBtn) {
            closeBtn.addEventListener('click', function () {
                lightbox.style.display = "none";
            });
        }

        // Tutup jika klik di luar gambar
        window.addEventListener('click', function (event) {
            if (event.target == lightbox) {
                lightbox.style.display = "none";
            }
        });
    </script>
</body>

</html>