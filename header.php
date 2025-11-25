<?php
// header.php

// Pastikan session aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// --- LOGIKA HITUNG WISHLIST OTOMATIS ---
$wishlist_count_badge = 0;

if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true && isset($_SESSION['user_id'])) {
    require_once 'db_config.php';
    $uid_header = (int) $_SESSION['user_id'];
    $sql_count = "SELECT COUNT(*) as total FROM wishlist WHERE user_id = ?";

    if ($stmt_h = $conn->prepare($sql_count)) {
        $stmt_h->bind_param("i", $uid_header);
        $stmt_h->execute();
        $res_h = $stmt_h->get_result();
        if ($row_h = $res_h->fetch_assoc()) {
            $wishlist_count_badge = $row_h['total'];
        }
        $stmt_h->close();
    }
}
?>

<style>
    /* --- ANIMASI GLOBAL (FADE IN) --- */
    @keyframes globalFadeIn {
        from {
            opacity: 0;
            transform: translateY(20px);
            /* Muncul sedikit dari bawah */
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Terapkan animasi ke konten utama di semua halaman */
    /* Kita targetkan 'main' dan div 'container' (kecuali yang ada di navbar) */
    main,
    .container:not(.nav-inner) {
        animation: globalFadeIn 0.6s ease-out forwards;
    }

    /* -------------------------------- */

    .navbar {
        background-color: #0d6efd;
        padding: 12px 0;
        position: sticky;
        top: 0;
        z-index: 10;
    }

    .nav-inner {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .brand {
        font-weight: 800;
        font-size: 24px;
        color: #ffffff;
        margin-left: 30px;
    }

    .menu ul {
        margin: 0;
        padding: 0;
        list-style: none;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .menu-item {
        display: flex;
        align-items: center;
        gap: 6px;
        padding: 8px 12px;
        border-radius: 8px;
        text-decoration: none;
        color: #ffffff;
        background: transparent;
        border: 0;
        cursor: pointer;
        font-size: 0.95rem;
        transition: background-color .15s ease;
    }

    .menu-item:hover {
        background-color: rgba(255, 255, 255, 0.15);
    }

    [data-theme="dark"] .navbar {
        background-color: #00245e;
    }
</style>
<script src="lang.js"></script>
<header class="navbar">
    <div class="container nav-inner">
        <a href="beranda.php" class="brand" style="text-decoration: none;">fiLAP</a>

        <nav class="menu">
            <ul>
                <?php if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true): ?>
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                        <li>
                            <a href="dashboard.php" class="menu-item" aria-label="Dashboard" style="background-color: #ffc107; color: #000;">
                                <span data-lang-key="menuDashboard">Dashboard Admin</span>
                            </a>
                        </li>
                    <?php endif; ?>
                    <li>
                        <a href="notification.php" id="notifBtn" class="menu-item" aria-label="Notification">
                            <span data-lang-key="menuNotification" >Notifikasi</span>
                            <span id="notifBadge" class="badge" aria-live="polite">!</span>
                        </a>
                    </li>

                    <li>
                        <a href="pesanan.php" class="menu-item" aria-label="Pesanan">
                            <span data-lang-key="menuPesanan">Pesanan</span>
                        </a>
                    </li>

                    <li>
                        <a href="wishlist.php" id="wishlistBtn" class="menu-item" aria-label="Wishlist">
                            <span data-lang-key="menuWishlist">Wishlist</span>
                            <span id="wishBadge" class="badge" aria-live="polite">
                                <?php echo $wishlist_count_badge; ?>
                            </span>
                        </a>
                    </li>

                    <li>
                        <a href="profile.php" class="menu-item" aria-label="Profile">
                            <span data-lang-key="menuProfile">Profil: <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                        </a>
                    </li>

                    <li>
                        <a href="setting.php" class="menu-item" aria-label="Setting">
                            <span data-lang-key="menuSetting">Pengaturan</span>
                        </a>
                    </li>

                <?php else: ?>
                    <li>
                        <a href="notification.php" id="notifBtn" class="menu-item" aria-label="Notification">
                            <span data-lang-key="menuNotification">Notifikasi</span>
                            <span id="notifBadge" class="badge" aria-live="polite">!</span>
                        </a>
                    </li>

                    <li>
                        <a href="wishlist.php" id="wishlistBtn" class="menu-item" aria-label="Wishlist">
                            <span data-lang-key="menuWishlist">Wishlist</span>
                        </a>
                    </li>

                    <li>
                        <a href="account.php" id="accountBtn" class="menu-item" aria-label="Account">
                            <span data-lang-key="menuAccount">Akun</span>
                        </a>
                    </li>

                <?php endif; ?>
            </ul>
        </nav>
    </div>
</header>