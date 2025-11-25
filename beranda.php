<?php
session_start(); 
require_once 'db_config.php'; 

// Ambil semua ID produk yang ada di wishlist user
$wishlist_items = [];
if (isset($_SESSION['user_id'])) {
    $user_id_cek = (int) $_SESSION['user_id'];
    $sql_wish_all = "SELECT product_id FROM wishlist WHERE user_id = ?";
    $stmt_wish_all = $conn->prepare($sql_wish_all);
    $stmt_wish_all->bind_param("i", $user_id_cek);
    $stmt_wish_all->execute();
    $result_wish_all = $stmt_wish_all->get_result();
    while ($row_wish = $result_wish_all->fetch_assoc()) {
        $wishlist_items[] = $row_wish['product_id'];
    }
    $stmt_wish_all->close();
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>fiLAP — Store</title>
    <link rel="stylesheet" href="beranda.css">
    <script>
        (function () {
            const savedTheme = localStorage.getItem('filap-theme') || 'light';
            document.documentElement.setAttribute('data-theme', savedTheme);
        })();
    </script>
</head>

<body>
    <?php include 'header.php'; ?>

    <div class="container">
        <div class="toolbar">
            <input id="searchInput" type="search" placeholder="Cari Laptop Disiniii..." data-lang-key="searchPlaceholder" />
        </div>

        <div id="products" class="products" aria-label="Daftar Produk">

            <?php
            $sql = "SELECT id_p, nama_p, harga_p, foto_p FROM " . TABLE_PRODUK;
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {

                    echo '<article class="card" data-id="' . $row["id_p"] . '" data-name="' . htmlspecialchars($row["nama_p"]) . '">';
                    echo '  <div class="thumb">';

                    $string_gambar = $row["foto_p"];
                    $array_gambar = explode(',', $string_gambar);
                    $gambar_pertama = trim($array_gambar[0]);

                    echo '    <img src="' . htmlspecialchars($gambar_pertama) . '" alt="' . htmlspecialchars($row["nama_p"]) . '" loading="lazy">';

                    // Logika Tombol Wishlist
                    $is_wished = in_array($row["id_p"], $wishlist_items);

                    if (isset($_SESSION['user_id'])) {
                        echo '  <form action="proses_wishlist.php" method="POST" class="wish-form">';
                        echo '      <input type="hidden" name="product_id" value="' . $row["id_p"] . '">';
                        echo '      <input type="hidden" name="redirect_url" value="beranda.php">';
            
                        if ($is_wished) {
                            echo '  <input type="hidden" name="action" value="remove">';
                            echo '  <button type="submit" class="wish-btn active" title="Hapus dari Wishlist" aria-pressed="true">';
                        } else {
                            echo '  <input type="hidden" name="action" value="add">';
                            echo '  <button type="submit" class="wish-btn" title="Tambah ke Wishlist" aria-pressed="false">';
                        }
                        echo '          <span class="heart" aria-hidden="true">❤</span>';
                        echo '      </button>';
                        echo '  </form>';
                    } else {
                        echo ' <a href="account.php" class="wish-btn" title="Login untuk Wishlist">';
                        echo '    <span class="heart" aria-hidden="true">❤</span>';
                        echo ' </a>';
                    }
            
                    echo '  </div>'; 
                    echo '  <div class="info">';
                    echo '      <h3 class="title">' . htmlspecialchars($row["nama_p"]) . '</h3>';
                    echo '      <p class="price">Rp ' . number_format($row["harga_p"], 0, ',', '.') . '</p>';
                    echo '  </div>';
                    echo '  <div class="actions">';
                    
                    // Tombol Beli Sekarang (Ditambahkan data-lang-key)
                    echo '      <a href="order.php?id_produk=' . $row["id_p"] . '" class="add-btn" style="text-decoration:none; display:block; text-align:center;"><span data-lang-key="buyNow">Beli Sekarang</span></a>';
                    
                    echo '  </div>';
                    echo '</article>';
                }
            } else {
                echo "<p style='text-align: center; grid-column: 1 / -1;'>Belum ada produk untuk ditampilkan.</p>";
            }
            $conn->close();
            ?>

        </div>
    </div>

    <?php include 'footer.php'; ?>

    <script>
        // State
        const state = {
            notifications: 0,
            theme: "light"
        };

        // Elemen
        const productsEl = document.getElementById("products");
        const notifBadge = document.getElementById("notifBadge");
        const searchInput = document.getElementById("searchInput");

        function loadThemeFromStorage() {
            state.theme = localStorage.getItem("filap-theme") || "light";
            if (state.theme === "dark") {
                document.documentElement.dataset.theme = "dark";
            }
        }

        function updateBadges() {
            state.notifications = parseInt(localStorage.getItem('filap-notifications') || '0');
            if(notifBadge) notifBadge.textContent = (state.notifications === 0) ? '!' : state.notifications;
        }

        function attachEvents() {
            productsEl.addEventListener("click", (e) => {
                const card = e.target.closest(".card");
                if (!card) return;
                const id = Number(card.getAttribute("data-id"));

                if (e.target.closest(".wish-form") || e.target.closest(".wish-btn")) {
                    return;
                }

                if (e.target.closest(".add-btn")) {
                    return;
                }

                window.location.href = `detail_produk.php?id=${id}`;
            });

            searchInput.addEventListener("input", () => {
                const q = searchInput.value.trim().toLowerCase();
                const allCards = productsEl.querySelectorAll(".card");

                allCards.forEach(card => {
                    const name = card.dataset.name.toLowerCase();
                    if (name.includes(q)) {
                        card.style.display = 'flex'; 
                    } else {
                        card.style.display = 'none'; 
                    }
                });
            });

            const btnNotif = document.getElementById("notifBtn");
            if(btnNotif){
                btnNotif.addEventListener("click", () => {
                });
            }
        }

        // Init
        (function init() {
            loadThemeFromStorage();
            attachEvents();
            updateBadges();
        })();
    </script>
</body>

</html>