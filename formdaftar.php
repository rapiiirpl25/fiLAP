<?php
session_start();
// Cek jika sudah login, langsung ke beranda
if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
    header("Location: beranda.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <link rel="stylesheet" href="formdaftar.css">
</head>

<body>
    <?php include 'header.php'; ?>

    <main class="form-container">
        <div class="form-box">
            <div class="form-header">
                <div class="brand-logo">fiLAP</div>
                <h2>Sign Up</h2>
            </div>
            <form action="prosesdaftar.php" method="POST">
                <div class="input-group">
                    <label for="signup-username">Username</label>
                    <input type="text" id="signup-username" name="username" required>
                </div>
                <div class="input-group">
                    <label for="signup-name">Name</label>
                    <input type="text" id="signup-name" name="name" required>
                </div>
                <div class="input-group">
                    <label for="signup-email">Email</label>
                    <input type="email" id="signup-email" name="email" required>
                </div>
                <div class="input-group">
                    <label for="signup-password">Password</label>
                    <input type="password" id="signup-password" name="password" required>
                </div>
                <button type="submit" class="btn">Sign Up</button>
                <p class="switch-form">Sudah punya akun? <a href="formlogin.php">Sign In</a></p>
            </form>
        </div>
    </main>

    <?php include 'footer.php'; ?>
    <script>
        // Cek apakah ada parameter 'error' di URL
        const urlParams = new URLSearchParams(window.location.search);
        const error = urlParams.get('error');

        if (error === 'exists') {
            alert("Username atau Email sudah dipakai! Silakan gunakan yang lain.");
            // Bersihkan URL agar alert tidak muncul terus saat di-refresh
            window.history.replaceState(null, null, window.location.pathname);
        }
    </script>
</body>

</html>