<?php
session_start();
include "includes/db.php";

/* ==========================
   VALIDASI ID PRODUK
========================== */
if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    die("Invalid product ID.");
}

$id = (int)$_GET['id'];

/* ==========================
   AMBIL DATA PRODUK
========================== */
$stmt = $conn->prepare("
    SELECT id, name, description, price, size_option, image
    FROM products
    WHERE id = ?
    LIMIT 1
");
$stmt->bind_param("i", $id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if (!$product) {
    die("Product not found.");
}

/* ==========================
   PRODUK LAIN
========================== */
$others = $conn->prepare("
    SELECT id, name, price, image
    FROM products
    WHERE id <> ?
    ORDER BY created_at DESC
    LIMIT 4
");
$others->bind_param("i", $id);
$others->execute();
$list_others = $others->get_result();

/* ==========================
   SIZE OPTION
========================== */
$sizes = [];
if (!empty($product['size_option'])) {
    $sizes = array_filter(array_map("trim", explode(",", $product['size_option'])));
}

/* ==========================
   DATA USER (UNTUK AUTO-FORM)
========================== */
$user_name  = $_SESSION['full_name'] ?? "";
$user_phone = $_SESSION['phone'] ?? "";

/* ==========================
   RESTORE FORM SEBELUM LOGIN
========================== */
if (isset($_SESSION['checkout_form_temp'])) {
    $saved = $_SESSION['checkout_form_temp'];
    $user_name  = $saved['buyer_name'] ?? $user_name;
    $user_phone = $saved['buyer_phone'] ?? $user_phone;
}

/* ==========================
   HANDLE CHECKOUT TANPA LOGIN
========================== */
if (!isset($_SESSION['user_id']) && isset($_GET['action']) && $_GET['action'] === 'checkout') {

    // simpan form sementara
    $_SESSION['checkout_form_temp'] = [
        "buyer_name"  => $_POST['buyer_name']  ?? "",
        "buyer_phone" => $_POST['buyer_phone'] ?? "",
        "size"        => $_POST['size']        ?? "",
        "custom_size" => $_POST['custom_size'] ?? "",
    ];

    $_SESSION['redirect_after_login'] = "product_detail.php?id=" . $id;
    header("Location: login.php");
    exit;
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($product['name']); ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include "includes/header.php"; ?>

<section class="section">
    <div class="container">
        <div class="product-detail-grid">

            <!-- Gambar -->
            <div class="product-detail-media">
                <img src="uploads/<?= htmlspecialchars($product['image']); ?>" class="product-image">
            </div>

            <!-- Detail -->
            <div class="product-detail-content">
                <h1><?= htmlspecialchars($product['name']); ?></h1>
                <p class="detail-price">Rp <?= number_format($product['price'], 0, ',', '.'); ?></p>

                <p><?= nl2br(htmlspecialchars($product['description'])); ?></p>

                <!-- FORM -->
                <form action="cart_add.php" method="POST" class="detail-form">

                <input type="hidden" name="product_id" value="<?= $product['id']; ?>">
                <input type="hidden" name="redirect" value="product_detail.php?id=<?= $product['id']; ?>">


                    <div class="detail-form-row">
                        <label>Jumlah</label>
                        <input type="number" name="qty" class="input-field" value="1" min="1">
                    </div>

                    <div class="detail-form-row">
                        <label>Pilih ukuran</label>
                        <select name="size" class="input-field" id="sizeSelect" required>
                            <?php foreach ($sizes as $s): ?>
                                <option value="<?= htmlspecialchars($s); ?>"><?= htmlspecialchars($s); ?></option>
                            <?php endforeach; ?>
                            <option value="Custom">Custom</option>
                        </select>

                        <div id="customSizeBox" style="display:none;margin-top:8px;">
                            <input type="text" name="custom_size" class="input-field" placeholder="Tulis ukuran custom">
                        </div>
                    </div>

                    <?php if (!isset($_SESSION['user_id'])): ?>
                        <a href="login.php?redirect=product_detail.php?id=<?= $id ?>"
                        class="btn btn-primary btn-block">Login untuk menambah ke keranjang</a>
                    <?php else: ?>
                        <button type="submit" class="btn btn-primary btn-block">Tambah ke Keranjang</button>
                        <a href="cart.php" class="btn btn-outline btn-block" style="margin-top:8px;">
                            Lihat Keranjang
                        </a>
                    <?php endif; ?>

                </form>

            </div>
        </div>
    </div>
</section>

<!-- PRODUK LAIN -->
<?php if ($list_others->num_rows > 0): ?>
<section class="section section-muted" id="lihat-juga">
    <div class="container">
        <h2>Lihat Juga</h2>

        <div class="grid-4">
            <?php while ($p = $list_others->fetch_assoc()): ?>
                <div class="card product-card">
                    <img src="uploads/<?= htmlspecialchars($p['image']); ?>" class="product-image">
                    <div class="product-body">
                        <h3><?= htmlspecialchars($p['name']); ?></h3>
                        <p>Rp <?= number_format($p['price'], 0, ',', '.'); ?></p>
                        <a href="product_detail.php?id=<?= $p['id']; ?>" class="btn btn-outline">Lihat Detail</a>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>

    </div>
</section>
<?php endif; ?>

<?php include "includes/footer.php"; ?>

<script>
const sizeSelect = document.getElementById("sizeSelect");
const customBox = document.getElementById("customSizeBox");

sizeSelect.addEventListener("change", () => {
    customBox.style.display = sizeSelect.value === "Custom" ? "block" : "none";
});
</script>

</body>
</html>
