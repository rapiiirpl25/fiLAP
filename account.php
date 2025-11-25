<?php
// account.php
session_start();
include 'header.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang!</title>
    <link rel="stylesheet" href="account.css">
</head>
<body>
    
    <main class="auth-wrapper">
        <div class="auth-card">
            <div class="brand-logo">fiLAP</div>
            <div class="auth-header">
                <h1 data-lang-key="welcomeTitle">Selamat Datang!</h1>
                <p data-lang-key="welcomeDesc">Masuk untuk melanjutkan atau daftar jika Anda pengguna baru.</p>
            </div>
            <div class="auth-actions">
                <a href="formlogin.php" class="btn btn-primary" data-lang-key="btnLogin">Masuk</a>
                <a href="formdaftar.php" class="btn btn-secondary" data-lang-key="btnRegister">Daftar Akun Baru</a>
            </div>
        </div>
    </main>
    

</body>
</html>
<?php include 'footer.php'; ?>