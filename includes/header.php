<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$cart_count = 0;
if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cart_count += (int)$item['qty'];
    }
}
?>

<?php if (!empty($_SESSION['toast'])): ?>
<div class="toast-msg" id="toastMsg">
    <?= $_SESSION['toast']; ?>
</div>
<?php unset($_SESSION['toast']); endif; ?>


<header class="topbar">
    <div class="container nav-container">

        <div class="logo">
            <a href="index.php"><img src="uploads/logo.png" alt="logo"></a>
        </div>

        <nav class="nav-links">
            <a href="index.php">Beranda</a>
            <a href="product.php">Katalog</a>
            <a href="cart.php">Keranjang<?php if ($cart_count > 0): ?> (<?= $cart_count; ?>)<?php endif; ?></a>
            <a href="index.php#about">Tentang</a>
            <a href="index.php#contact">Kontak</a>

            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="profile.php">Profil</a>
                <a href="orders.php">Pesanan</a>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
            <?php endif; ?>
        </nav>

    </div>
</header>

<style>
/* ====== CONTAINER FIX BIAR TIDAK TERLALU KE TENGAH ====== */
.container {
    width: 92%;
    max-width: 1250px;   /* BATAS LEBAR */
    margin: 0 auto;      /* Biar tetap di tengah tapi tidak mepet */
}

/* ====== NAVBAR ====== */
.topbar {
    width: 100%;
    background: #57371E;
    padding: 12px 0;
    position: sticky;
    top: 0;
    z-index: 1000;
    box-shadow: 0 2px 6px rgba(0,0,0,0.25);
}

.nav-container {
    display: flex;
    justify-content: space-between; /* LOGO KIRI — MENU KANAN */
    align-items: center;
}

/* ====== LOGO ====== */
.logo img {
    height: 26px;       /* LOGO DIKECILKAN */
    width: auto;
    object-fit: contain;
    transition: transform .2s ease;
}

.logo img:hover {
    transform: scale(1.06);
}

/* ====== NAV LINKS ====== */
.nav-links {
    display: flex;
    gap: 22px; /* DIKECILKAN SUPAYA LEBIH RAPI */
    align-items: center;
}

.nav-links a {
    color: #f1f1f1;
    text-decoration: none;
    font-size: 15px;
    padding: 6px 10px;
    border-radius: 6px;
    transition: 0.25s;
}

.nav-links a:hover {
    background: rgba(255,255,255,0.12);
}

/* ====== RESPONSIVE ====== */
@media (max-width: 768px) {
    .nav-container {
        flex-direction: column;
        gap: 10px;
    }

    .nav-links {
        flex-wrap: wrap;
        justify-content: center;
        gap: 14px;
    }

    .logo img {
        height: 34px;
    }
}
</style>