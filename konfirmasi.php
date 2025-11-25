<?php
session_start();
// Cek login
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: account.php");
    exit();
}
$username = $_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Pembayaran - fiLAP</title>
    <link rel="stylesheet" href="konfirmasi.css">
    
    <script>
        (function() {
            const savedTheme = localStorage.getItem('filap-theme') || 'light';
            document.documentElement.setAttribute('data-theme', savedTheme);
        })();
    </script>
</head>
<body>

    <?php include 'header.php'; ?>

    <main class="form-container">
        <div class="form-box">
            <h2>Konfirmasi Pembayaran</h2>
            <p style="font-size: 0.9rem; color: #666; margin-bottom: 20px;">
                Silakan masukkan nomor order Anda (contoh: 1, 2, 3) dan upload bukti transfer.
            </p>
            
            <form id="konfirmasiForm" action="proses_konfirmasi.php" method="POST" enctype="multipart/form-data">
                
                <div class="input-group">
                    <label for="id_order">Nomor Order</label>
                    <input type="number" id="id_order" name="id_order" placeholder="Contoh: 123" class="track-change" required>
                </div>
                
                <div class="input-group">
                    <label for="bukti_transfer">Upload Bukti Transfer</label>
                    <input type="file" id="bukti_transfer" name="bukti_transfer" accept="image/png, image/jpeg, image/jpg" class="track-change" required>
                </div>

                <button type="submit" class="btn-kirim">Kirim Konfirmasi</button>
            </form>
        </div>
    </main>

    <?php include 'footer.php'; ?>

    <script>
        // --- LOGIKA ALERT ERROR ---
        // Cek apakah ada parameter 'status' di URL
        const urlParams = new URLSearchParams(window.location.search);
        const status = urlParams.get('status');

        if (status === 'invalid_order') {
            alert("ID Order SALAH atau tidak ditemukan!\nSilakan cek kembali Nomor Order Anda di menu Pesanan.");
            // Bersihkan URL agar alert tidak muncul lagi saat refresh
            window.history.replaceState(null, null, window.location.pathname);
        } else if (status === 'invalid_type') {
            alert("Format file tidak didukung! Harap upload gambar JPG atau PNG.");
            window.history.replaceState(null, null, window.location.pathname);
        }

        // --- LOGIKA UNSAVED CHANGES ---
        let isDirty = false;

        // Pantau perubahan pada input
        const inputs = document.querySelectorAll('.track-change');
        inputs.forEach(input => {
            input.addEventListener('input', () => isDirty = true);
            input.addEventListener('change', () => isDirty = true);
        });

        // Jika formulir disubmit, matikan status dirty
        document.getElementById('konfirmasiForm').addEventListener('submit', () => {
            isDirty = false;
        });

        // Event listener saat user ingin meninggalkan halaman
        window.addEventListener('beforeunload', (e) => {
            if (isDirty) {
                e.preventDefault();
                e.returnValue = ''; 
            }
        });
    </script>

</body>
</html>