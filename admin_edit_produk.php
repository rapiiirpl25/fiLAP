<?php
session_start();
require_once 'db_config.php';

// Cek Admin
if (!isset($_SESSION['loggedin']) || $_SESSION['role'] !== 'admin') {
    die("Akses Ditolak.");
}

$id = (int) $_GET['id'];
$sql = "SELECT * FROM produk WHERE id_p = $id";
$prod = $conn->query($sql)->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <title>Edit Produk</title>
    <style>
        body {
            background: #0d6efd;
        }

        .form-container {
            flex: 1;
            /* Mengisi ruang kosong agar footer terdorong ke bawah */
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 2rem 1rem;
        }

        .form-box {
            background: #ffffff;
            /* Warna Putih */
            padding: 40px 30px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 350px;
            text-align: center;
        }

        h2 {
            margin: 0 0 20px 0;
            color: #000000;
            text-transform: uppercase;
            font-size: 24px;
        }

        .input-group {
            margin-bottom: 15px;
            text-align: left;
        }

        .input-group label {
            display: block;
            margin-bottom: 5px;
            font-size: 14px;
            font-weight: 600;
            color: #000000;
        }

        .input-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #0d6efd;
            border-radius: 6px;
            font-size: 14px;
            box-sizing: border-box;
        }

        .input-group input:focus {
            border-color: #0d6efd;
            outline: none;
        }

        .btn {
            width: 100%;
            background: #0d6efd;
            color: #fff;
            padding: 12px;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .btn:hover {
            background: #0b5ed7;
        }
    </style>
</head>

<body>
    <main class="form-container">
        <div class="form-box">
            <h2>Edit Produk</h2>
            <form action="admin_process.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="update_product">
                <input type="hidden" name="id_p" value="<?php echo $prod['id_p']; ?>">

                <div class="input-group">
                    <label>Nama Produk</label>
                    <input type="text" name="nama_p" value="<?php echo htmlspecialchars($prod['nama_p']); ?>" required>
                </div>

                <div class="input-group">
                    <label>Harga (Rp)</label>
                    <input type="number" name="harga_p" value="<?php echo $prod['harga_p']; ?>" required>
                </div>

                <div class="input-group">
                    <label>Stok</label>
                    <input type="number" name="stok_p" value="<?php echo $prod['stok_p']; ?>" required>
                </div>

                <div class="input-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi_p"
                        style="width:100%; height:100px;"><?php echo htmlspecialchars($prod['deskripsi_p']); ?></textarea>
                </div>

                <div class="input-group">
                    <label>Link Foto (Pisahkan dengan koma) / Upload Baru (Opsional)</label>
                    <input type="text" name="foto_text" value="<?php echo htmlspecialchars($prod['foto_p']); ?>">
                </div>

                <button type="submit" class="btn">Simpan Perubahan</button>
                <a href="dashboard.php"
                    style="display:block; margin-top:15px; text-decoration:none; color:#333;">Kembali</a>
            </form>
        </div>
    </main>
</body>

</html>