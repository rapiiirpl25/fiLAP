<?php
// --- Header Anti-Cache ---
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

session_start();

// Cek 'loggedin' agar konsisten dengan header
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: account.php");
    exit();
}

require_once 'db_config.php';

$username = $_SESSION['username'];
$user_id = $_SESSION['user_id'];

// Query data user
$sql_user = "SELECT nama_lengkap, email, alamat, no_telpon 
             FROM users 
             WHERE user_id = ?";

$stmt_user = $conn->prepare($sql_user);
$stmt_user->bind_param("i", $user_id);
$stmt_user->execute();
$result_user = $stmt_user->get_result();

if ($result_user->num_rows == 1) {
    $user = $result_user->fetch_assoc();
    $name = $user['nama_lengkap'];
    $email = $user['email'];
    $no_telepon_display = !empty($user['no_telpon']) ? htmlspecialchars($user['no_telpon']) : "Belum diatur";
    $alamat_display = !empty($user['alamat']) ? htmlspecialchars($user['alamat']) : "Belum diatur";

} else {
    echo "Error: Data user tidak ditemukan.";
    exit();
}
$stmt_user->close();
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil - fiLAP</title>
    <link rel="stylesheet" href="profile.css">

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
        <div class="settings-wrapper">
            <div class="page-header">
                <a href="beranda.php" class="btn-back" aria-label="Kembali">
                    &#8592;
                </a>
                <h1 data-lang-key="profileTitle">Profil Pengguna</h1>
            </div>

            <div class="settings-container">

                <div class="setting-item">
                    <div class="setting-label"><strong data-lang-key="labelUsername">Username</strong></div>
                    <div class="setting-control-static"><?php echo htmlspecialchars($username); ?></div>
                </div>

                <div class="setting-item">
                    <div class="setting-label"><strong data-lang-key="labelName">Nama</strong></div>
                    <div class="setting-control-static"><?php echo htmlspecialchars($name); ?></div>
                </div>

                <div class="setting-item">
                    <div class="setting-label"><strong data-lang-key="labelEmail">Email</strong></div>
                    <div class="setting-control-static"><?php echo htmlspecialchars($email); ?></div>
                </div>

                <div class="setting-item">
                    <div class="setting-label"><strong data-lang-key="labelPassword">Password</strong></div>
                    <div class="setting-control-static">********</div>
                </div>

                <div class="setting-item">
                    <div class="setting-label"><strong data-lang-key="labelPhone">No. Telepon</strong></div>
                    <div class="setting-control-static"><?php echo $no_telepon_display; ?></div>
                </div>

                <div class="setting-item">
                    <div class="setting-label"><strong data-lang-key="labelAddress">Alamat Utama</strong></div>
                    <div class="setting-control-static profile-address"><?php echo $alamat_display; ?></div>
                </div>

                <div class="profile-actions-wrapper">
                    <a href="edit_profile.php" class="btn-profile" data-lang-key="btnEditProfile">Edit Profil</a>
                    <a href="logout.php" class="btn-profile btn-logout" data-lang-key="btnLogout">Keluar Profil</a>
                </div>

            </div>
        </div>
    </main>

    <?php include 'footer.php'; ?>

</body>
</html>