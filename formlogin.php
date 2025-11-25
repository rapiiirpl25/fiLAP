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
    <title>Sign In</title>
    <link rel="stylesheet" href="formlogin.css">
</head>

<body>
    <?php include 'header.php'; ?>

    <main class="form-container">
        <div class="form-box">
            <div class="form-header">
                <div class="brand-logo">fiLAP</div>
                <h2>Sign In</h2>
            </div>
            <form action="proseslogin.php" method="POST">
                <div class="input-group">
                    <label for="signin-username">Username</label>
                    <input type="text" id="signin-username" name="username" required>
                </div>
                <div class="input-group">
                    <label for="signin-password">Password</label>
                    <input type="password" id="signin-password" name="password" required>
                </div>
                <button type="submit" class="btn">Sign In</button>
                <p class="switch-form">Belum punya akun? <a href="formdaftar.php">Sign Up</a></p>
            </form>
        </div>
    </main>

    <?php include 'footer.php'; ?>
</body>

</html>