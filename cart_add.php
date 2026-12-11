<?php
session_start();
include "includes/db.php";

// Wajib login (jaga-jaga, meskipun di product_detail sudah dicek)
if (!isset($_SESSION['user_id'])) {
    $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'] ?? 'product.php';
    header("Location: login.php");
    exit;
}

// Pastikan keranjang ada
if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Ambil data dari form
$product_id  = isset($_POST['product_id']) ? (int) $_POST['product_id'] : 0;
$qty         = isset($_POST['qty']) ? (int) $_POST['qty'] : 1;
$size        = trim($_POST['size'] ?? '');
$custom_size = trim($_POST['custom_size'] ?? '');

if ($qty < 1) $qty = 1;

if ($product_id <= 0) {
    // product tidak valid, balik ke katalog
    header("Location: product.php");
    exit;
}

// Ambil produk dari database
$stmt = $conn->prepare("SELECT id, name, price, image FROM products WHERE id = ? LIMIT 1");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$res = $stmt->get_result();
$product = $res->fetch_assoc();

if (!$product) {
    header("Location: product.php");
    exit;
}

// Tentukan ukuran final (kalau custom diisi, pakai itu)
$finalSize = $custom_size !== '' ? $custom_size : $size;

// Key unik per product + ukuran
$key = $product['id'] . '|' . $finalSize;

// Tambahkan / update item di keranjang
if (isset($_SESSION['cart'][$key])) {
    $_SESSION['cart'][$key]['qty'] += $qty;
} else {
    $_SESSION['cart'][$key] = [
        'product_id'  => (int)$product['id'],
        'name'        => $product['name'],
        'price'       => (int)$product['price'],
        'size'        => $size,
        'custom_size' => $finalSize,
        'qty'         => $qty,
        'image'       => $product['image'] ?? ''
    ];
}

$_SESSION['toast'] = "Produk berhasil ditambahkan ke keranjang! 🎉";

// Tentukan redirect tujuan
$redirect = 'product.php'; // default

if (!empty($_POST['redirect'])) {
    $redirect = $_POST['redirect'];
} elseif (!empty($_SERVER['HTTP_REFERER'])) {
    $redirect = $_SERVER['HTTP_REFERER'];
}

// Balik ke halaman sebelumnya (misalnya product_detail.php?id=xx)
header("Location: " . $redirect);
exit;
