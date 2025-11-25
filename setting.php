<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan - fiLAP</title>
    <link rel="stylesheet" href="setting.css">
    
    <script>
        (function() {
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
                <a href="beranda.php" class="btn-back" aria-label="Kembali">&#8592;</a>
                <h1 data-lang-key="settingsTitle">Pengaturan</h1>
            </div>
            
            <div class="settings-container">
                <div class="setting-item">
                    <div class="setting-label">
                        <strong data-lang-key="appearanceTitle">Tampilan</strong>
                        <span data-lang-key="appearanceDesc">Ubah tema aplikasi ke mode terang atau gelap.</span>
                    </div>
                    <div class="setting-control">
                        <label class="theme-switch">
                            <input type="checkbox" id="theme-toggle">
                            <span class="slider round"></span>
                        </label>
                    </div>
                </div>

                <div class="setting-item">
                    <div class="setting-label">
                        <strong data-lang-key="languageTitle">Bahasa</strong>
                        <span data-lang-key="languageDesc">Pilih bahasa yang Anda inginkan.</span>
                    </div>
                    <div class="setting-control">
                        <select id="language-select">
                            <option value="id">Bahasa Indonesia</option>
                            <option value="en">English</option>
                            <option value="es">Español</option>
                            <option value="pt">Português</option>
                            <option value="de">Deutsch</option>
                        </select>
                    </div>
                </div>

                <a href="#" class="setting-item-link">
                    <div class="setting-label">
                        <strong data-lang-key="helpCenterTitle">Pusat Bantuan</strong>
                        <span data-lang-key="helpCenterDesc">Dapatkan bantuan dan lihat FAQ.</span>
                    </div>
                </a>
            </div>
        </div>
    </main>

    <?php include 'footer.php'; ?>

    <script>
        document.getElementById("year").textContent = new Date().getFullYear();
        
        // Logika Theme Toggle (Tetap Di Sini)
        const themeToggle = document.getElementById('theme-toggle');
        const htmlElement = document.documentElement;
        
        const savedTheme = localStorage.getItem('filap-theme') || 'light'; 
        if (savedTheme === 'dark') {
            htmlElement.setAttribute('data-theme', 'dark');
            themeToggle.checked = true;
        }
        
        themeToggle.addEventListener('change', function() {
            if (this.checked) {
                htmlElement.setAttribute('data-theme', 'dark');
                localStorage.setItem('filap-theme', 'dark');
            } else {
                htmlElement.setAttribute('data-theme', 'light');
                localStorage.setItem('filap-theme', 'light');
            }
        });

        // Logika Language Toggle (Sekarang memanggil fungsi global)
        const languageSelect = document.getElementById('language-select');
        
        languageSelect.addEventListener('change', function() {
            const selectedLang = this.value;
            localStorage.setItem('filap-language', selectedLang); 
            
            // Panggil fungsi global dari lang.js
            if (typeof applyGlobalLanguage === 'function') {
                applyGlobalLanguage();
            }
        });
    </script>
</body>
</html>