<?php
// --- Header Anti-Cache ---
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

session_start();

// Cek 'loggedin' dan 'user_id' agar konsisten
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: account.php");
    exit();
}

require_once 'db_config.php';

$username = $_SESSION['username'];
$user_id = $_SESSION['user_id'];

$sql_user = "SELECT nama_lengkap, email, alamat, no_telpon 
             FROM users 
             WHERE user_id = ?";

$stmt_user = $conn->prepare($sql_user);
$stmt_user->bind_param("i", $user_id);
$stmt_user->execute();
$result_user = $stmt_user->get_result();

if ($result_user->num_rows == 1) {
    $user = $result_user->fetch_assoc();
} else {
    echo "Error: Data user tidak ditemukan.";
    exit();
}
$stmt_user->close();

// JANGAN tutup koneksi di sini! Biarkan terbuka untuk header.php
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil - fiLAP</title>
    <link rel="stylesheet" href="edit_profile.css">

    <script>
        (function () {
            const savedTheme = localStorage.getItem('filap-theme') || 'light';
            document.documentElement.setAttribute('data-theme', savedTheme);
        })();
    </script>
</head>

<body>

    <?php include 'header.php'; ?>

    <main class="form-container">

        <div class="edit-wrapper">
            <div class="page-header">
                <a href="beranda.php" class="btn-back" aria-label="Kembali">
                    &#8592;
                </a>
                <h1 data-lang-key="profileTitle">Profil Pengguna</h1>
            </div>

            <div class="form-box">
                <h2 data-lang-key="btnEditProfile">Edit Profil</h2>

                <form id="editProfileForm" action="proses_edit_profile.php" method="POST">

                    <div class="input-group">
                        <label data-lang-key="labelUsername">Username</label>
                        <input type="text" value="<?php echo htmlspecialchars($username); ?>" disabled>
                        <input type="hidden" name="username" value="<?php echo htmlspecialchars($username); ?>">
                    </div>

                    <div class="input-group">
                        <label data-lang-key="labelEmail">Email</label>
                        <input type="email" value="<?php echo htmlspecialchars($user['email']); ?>" disabled>
                    </div>

                    <div class="input-group">
                        <label for="name" data-lang-key="labelName">Nama</label>
                        <input type="text" id="name" name="nama_lengkap" class="track-change"
                            value="<?php echo htmlspecialchars($user['nama_lengkap']); ?>" required>
                    </div>

                    <hr class="divider">

                    <div class="input-group">
                        <label for="no_telepon" data-lang-key="labelPhone">No. Telepon</label>
                        <input type="text" id="no_telepon" name="no_telepon" class="track-change"
                            value="<?php echo htmlspecialchars($user['no_telpon'] ?? ''); ?>">
                    </div>

                    <div class="input-group">
                        <label for="alamat" data-lang-key="labelAddress">Alamat Lengkap</label>
                        <textarea id="alamat" name="alamat"
                            class="track-change"><?php echo htmlspecialchars($user['alamat'] ?? ''); ?></textarea>
                    </div>

                    <hr class="divider">

                    <div class="input-group">
                        <label for="password" data-lang-key="labelNewPassword">Password Baru</label>
                        <input type="password" id="password" name="password" class="track-change"
                            placeholder="Isi hanya jika ingin ganti password" data-lang-key="placeholderNewPassword">
                    </div>

                    <button type="submit" class="btn-simpan" data-lang-key="btnSaveChanges">Simpan Perubahan</button>
                </form>
            </div>
        </div>
    </main>

    <?php include 'footer.php'; ?>

    <?php
    // Tutup koneksi di paling akhir
    if (isset($conn)) {
        $conn->close();
    }
    ?>

    <script>
        let isDirty = false;

        // Pantau perubahan pada semua input dengan class 'track-change'
        const inputs = document.querySelectorAll('.track-change');
        inputs.forEach(input => {
            input.addEventListener('input', () => {
                isDirty = true;
            });
        });

        // Jika formulir disubmit, matikan status dirty agar tidak muncul alert
        document.getElementById('editProfileForm').addEventListener('submit', () => {
            isDirty = false;
        });

        // Event listener saat user ingin meninggalkan halaman
        window.addEventListener('beforeunload', (e) => {
            if (isDirty) {
                // Pesan standar browser akan muncul
                e.preventDefault();
                e.returnValue = '';
            }
        });
    </script>

</body>

</html>