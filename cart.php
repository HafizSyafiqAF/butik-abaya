<?php
session_start();
include "includes/db.php";

// Wajib login untuk akses keranjang
if (!isset($_SESSION['user_id'])) {
    $_SESSION['redirect_after_login'] = 'cart.php';
    header("Location: login.php");
    exit;
}

// Pastikan struktur keranjang ada
if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$cart = $_SESSION['cart'];

// Ambil data user untuk prefilling form
$buyer_name  = $_SESSION['full_name'] ?? '';
$buyer_phone = $_SESSION['phone'] ?? '';

// =====================================
// HANDLE UPDATE / REMOVE ITEM
// =====================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'update' && isset($_POST['key'])) {
        $key = $_POST['key'];
        if (isset($_SESSION['cart'][$key])) {
            $qty = (int) ($_POST['qty'] ?? 1);
            if ($qty < 1) $qty = 1;
            $_SESSION['cart'][$key]['qty'] = $qty;
        }
        header("Location: cart.php");
        exit;
    }

    if ($action === 'remove' && isset($_POST['key'])) {
        $key = $_POST['key'];
        if (isset($_SESSION['cart'][$key])) {
            unset($_SESSION['cart'][$key]);
        }
        header("Location: cart.php");
        exit;
    }
}

// Hitung total
$total = 0;
foreach ($cart as $item) {
    $total += ((int)$item['price']) * ((int)$item['qty']);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Keranjang Belanja - Tiasafara</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include "includes/header.php"; ?>

<section class="section">
    <div class="container cart-page">

        <h1 class="section-title">Keranjang Belanja</h1>

        <?php if (empty($cart)): ?>

            <p>Keranjang kakak masih kosong.</p>
            <a href="product.php" class="btn btn-primary" style="margin-top:10px;">
                Lihat Katalog
            </a>

        <?php else: ?>

            <div class="cart-layout">

                <!-- TABEL ITEM KERANJANG -->
                <div class="cart-items">
                    <table class="cart-table">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Ukuran</th>
                                <th>Qty</th>
                                <th>Harga</th>
                                <th>Subtotal</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($cart as $key => $item): 
                            $price    = (int)$item['price'];
                            $qty      = (int)$item['qty'];
                            $subtotal = $price * $qty;
                        ?>
                            <tr>
                                <td class="cart-product-cell">
                                    <div class="cart-product-info">
                                        <?php if (!empty($item['image'])): ?>
                                            <img src="uploads/<?= htmlspecialchars($item['image']); ?>" 
                                                 alt="<?= htmlspecialchars($item['name']); ?>"
                                                 class="cart-thumb">
                                        <?php endif; ?>
                                        <div>
                                            <strong><?= htmlspecialchars($item['name']); ?></strong><br>
                                            <small>ID: <?= (int)$item['product_id']; ?></small><br>
                                            <?php if (!empty($item['custom_size'])): ?>
                                                <small>Custom: <?= htmlspecialchars($item['custom_size']); ?></small>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </td>
                                <td><?= htmlspecialchars($item['size']); ?></td>
                                <td>
                                    <form method="POST" class="cart-qty-form">
                                        <input type="hidden" name="action" value="update">
                                        <input type="hidden" name="key" value="<?= htmlspecialchars($key); ?>">
                                        <input type="number" name="qty" min="1" value="<?= $qty; ?>" class="cart-qty-input">
                                        <button type="submit" class="btn btn-ghost btn-sm">Update</button>
                                    </form>
                                </td>
                                <td>Rp <?= number_format($price, 0, ',', '.'); ?></td>
                                <td>Rp <?= number_format($subtotal, 0, ',', '.'); ?></td>
                                <td>
                                    <form method="POST">
                                        <input type="hidden" name="action" value="remove">
                                        <input type="hidden" name="key" value="<?= htmlspecialchars($key); ?>">
                                        <button type="submit" class="btn btn-outline btn-sm">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- RINGKASAN & CHECKOUT -->
                <div class="cart-summary">
                    <h2>Ringkasan Belanja</h2>
                    <p>
                        <strong>Total:</strong><br>
                        <span class="cart-total">Rp <?= number_format($total, 0, ',', '.'); ?></span>
                    </p>

                    <form action="checkout.php" method="POST" class="checkout-form">
                        <input type="hidden" name="mode" value="cart">

                        <div class="checkout-field">
                            <label>Nama Lengkap</label>
                            <input type="text" name="buyer_name"
                                   value="<?= htmlspecialchars($buyer_name); ?>" required>
                        </div>

                        <div class="checkout-field">
                            <label>No. WA</label>
                            <input type="text" name="buyer_phone"
                                   value="<?= htmlspecialchars($buyer_phone); ?>" required>
                        </div>

                        <!-- 
                        Kalau nanti mau tambahin alamat, tinggal buka comment ini dan
                        sambungin ke checkout.php:
                        <div class="checkout-field">
                            <label>Alamat Pengiriman</label>
                            <textarea name="buyer_address" rows="3"
                                      placeholder="Masukkan alamat lengkap kakak di sini"></textarea>
                        </div>
                        -->

                        <button type="submit" class="btn btn-primary btn-block">
                            Lanjut Checkout via WhatsApp
                        </button>

                        <a href="product.php" class="btn btn-ghost btn-block" style="margin-top:8px;">
                            Lanjut Belanja
                        </a>
                    </form>
                </div>

            </div>

        <?php endif; ?>

    </div>
</section>

<?php include "includes/footer.php"; ?>

</body>
</html>
