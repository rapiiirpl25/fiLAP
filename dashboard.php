<?php
session_start();
require_once 'db_config.php';

// 1. CEK HAK AKSES ADMIN
if (!isset($_SESSION['loggedin']) || $_SESSION['role'] !== 'admin') {
    header("Location: beranda.php"); // Tendang user biasa ke beranda
    exit();
}

// --- QUERY DATA ---

// A. Ambil Pesanan (Join dengan Konfirmasi untuk lihat bukti)
$sql_orders = "SELECT o.*, u.nama_lengkap, k.nama_file_bukti, k.status as status_bukti 
               FROM orders o 
               JOIN users u ON o.username = u.username 
               LEFT JOIN konfirmasi_pembayaran k ON o.id_order = k.id_order
               ORDER BY o.id_order DESC";
$res_orders = $conn->query($sql_orders);

// B. Ambil Produk
$sql_produk = "SELECT * FROM produk ORDER BY id_p DESC";
$res_produk = $conn->query($sql_produk);

// C. Ambil Review
$sql_reviews = "SELECT r.*, p.nama_p FROM reviews r 
                JOIN produk p ON r.id_produk = p.id_p 
                ORDER BY r.id_review DESC";
$res_reviews = $conn->query($sql_reviews);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - fiLAP</title>
    <link rel="stylesheet" href="dashboard.css">
</head>
<body>

    <aside class="sidebar">
        <a href="beranda.php" class="brand" style="text-decoration: none;">fiLAP</a>
        <div class="admin-info">
            <p class="info">Halo, <?php echo htmlspecialchars($_SESSION['username']); ?></p>
        </div>
        <nav>
            <a href="#section-orders" class="active">Pesanan Masuk</a>
            <a href="#section-products">Manajemen Produk</a>
            <a href="#section-reviews">Ulasan Pelanggan</a>
            <a href="logout.php" class="logout">Keluar</a>
        </nav>

        <div class="theme-control" style="margin-top: 20px; text-align: center; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 15px;">
            <span class="info" style="font-size: 0.8rem; display: block; margin-bottom: 8px;">Mode Tampilan</span>
            <label class="theme-switch">
                <input type="checkbox" id="admin-theme-toggle">
                <span class="slider round"></span>
            </label>
        </div>
    </aside>

    <main class="admin-content">
        
        <section id="section-orders">
            <h2>Daftar Pesanan</h2>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Pembeli</th>
                            <th>Total</th>
                            <th>Status Order</th>
                            <th>Bukti Transfer</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $res_orders->fetch_assoc()): ?>
                        <tr>
                            <td>#<?php echo $row['id_order']; ?></td>
                            <td>
                                <strong><?php echo htmlspecialchars($row['nama_lengkap']); ?></strong><br>
                                <small>(<?php echo $row['username']; ?>)</small>
                            </td>
                            <td>Rp <?php echo number_format($row['total_harga'],0,',','.'); ?></td>
                            <td>
                                <span class="badge status-<?php echo strtolower(str_replace(' ', '-', $row['status_pesanan'])); ?>">
                                    <?php echo $row['status_pesanan']; ?>
                                </span>
                            </td>
                            <td>
                                <?php if($row['nama_file_bukti']): ?>
                                    <a href="uploads/bukti/<?php echo $row['nama_file_bukti']; ?>" target="_blank" class="btn-small">Lihat Bukti</a>
                                <?php else: ?>
                                    <span class="text-muted">Belum upload</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($row['status_pesanan'] == 'Menunggu Verifikasi' || $row['status_pesanan'] == 'Menunggu Pembayaran'): ?>
                                    <a href="admin_process.php?act=confirm_order&id=<?php echo $row['id_order']; ?>" class="btn-action confirm" onclick="return confirm('Konfirmasi pesanan ini?')">✔ Terima</a>
                                    <a href="admin_process.php?act=cancel_order&id=<?php echo $row['id_order']; ?>" class="btn-action cancel" onclick="return confirm('Batalkan pesanan ini?')">✖ Tolak</a>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <hr class="divider">

        <section id="section-products">
            <h2>Manajemen Produk</h2>
            <div class="grid-products">
                <?php while($prod = $res_produk->fetch_assoc()): ?>
                    <?php 
                        $imgs = explode(',', $prod['foto_p']);
                        $img_main = trim($imgs[0]);
                    ?>
                    <div class="admin-card">
                        <img src="<?php echo $img_main; ?>" alt="Produk">
                        <div class="info">
                            <h4><?php echo htmlspecialchars($prod['nama_p']); ?></h4>
                            <p>Stok: <strong><?php echo $prod['stok_p']; ?></strong> | Rp <?php echo number_format($prod['harga_p']); ?></p>
                            <a href="admin_edit_produk.php?id=<?php echo $prod['id_p']; ?>" class="btn-edit">Edit Produk</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </section>

        <hr class="divider">

        <section id="section-reviews">
            <h2>Ulasan Pelanggan</h2>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>User</th>
                            <th>Rating</th>
                            <th>Komentar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($rev = $res_reviews->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($rev['nama_p']); ?></td>
                            <td><?php echo htmlspecialchars($rev['username']); ?></td>
                            <td><?php echo str_repeat('⭐', $rev['rating']); ?></td>
                            <td><?php echo htmlspecialchars($rev['komentar']); ?></td>
                            <td>
                                <a href="admin_process.php?act=delete_review&id=<?php echo $rev['id_review']; ?>" class="btn-action cancel" onclick="return confirm('Hapus ulasan ini?')">Hapus</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </section>

    </main>

    <script>
        // Logika Dark Mode Admin
        const toggle = document.getElementById('admin-theme-toggle');
        const body = document.body;
        
        // Cek LocalStorage saat load
        const savedTheme = localStorage.getItem('admin-theme');
        if (savedTheme === 'dark') {
            body.classList.add('dark-mode');
            toggle.checked = true;
        }

        toggle.addEventListener('change', () => {
            if (toggle.checked) {
                body.classList.add('dark-mode');
                localStorage.setItem('admin-theme', 'dark');
            } else {
                body.classList.remove('dark-mode');
                localStorage.setItem('admin-theme', 'light');
            }
        });
    </script>
</body>
</html>