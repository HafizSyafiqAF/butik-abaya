<?php
session_start();
include "includes/db.php";

// Belum login
if (!isset($_SESSION['user_id'])) {

    if (isset($_POST['redirect_from'])) {
        $_SESSION['redirect_after_login'] = $_POST['redirect_from'];
    }

    header("Location: login.php");
    exit;
}

// Hanya boleh POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$userId      = $_SESSION['user_id'];
$buyer_name  = trim($_POST['buyer_name']  ?? ($_SESSION['full_name'] ?? ''));
$buyer_phone = trim($_POST['buyer_phone'] ?? ($_SESSION['phone'] ?? ''));

if ($buyer_name === '' || $buyer_phone === '') {
    die("Nama dan nomor WhatsApp wajib diisi.");
}

// GANTI dengan nomor WA tokomu (format 628xxxx)
$storePhone = "62XXXXXXXXXXX";

$mode = $_POST['mode'] ?? 'single';

if ($mode === 'cart') {
    // ======================
    // CHECKOUT DARI KERANJANG
    // ======================
    if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
        die("Keranjang kosong.");
    }

    $cart  = $_SESSION['cart'];
    $total = 0;
    foreach ($cart as $item) {
        $total += $item['price'] * $item['qty'];
    }

    // SIMPAN ORDER
    $orderCode = "ORD-" . date('YmdHis') . '-' . rand(100, 999);

    $stmt = $conn->prepare("
        INSERT INTO orders (user_id, order_code, status, total)
        VALUES (?, ?, 'pending', ?)
    ");
    $stmt->bind_param("isi", $userId, $orderCode, $total);
    $stmt->execute();
    $orderId = $stmt->insert_id;

    // SIMPAN ITEM
    $stmtItem = $conn->prepare("
        INSERT INTO order_items (order_id, product_id, size, custom_size, qty, price)
        VALUES (?, ?, ?, ?, ?, ?)
    ");

    foreach ($cart as $item) {
        $pid   = (int)$item['product_id'];
        $size  = $item['size'];
        $csize = $item['custom_size'];
        $qty   = (int)$item['qty'];
        $price = (int)$item['price'];

        $stmtItem->bind_param("iissii", $orderId, $pid, $size, $csize, $qty, $price);
        $stmtItem->execute();
    }

    // SUSUN PESAN WHATSAPP
    $lines   = [];
    $lines[] = "Pembelian Abaya";
    $lines[] = "";
    $lines[] = "Kode Pesanan: $orderCode";
    $lines[] = "";

    foreach ($cart as $item) {
        $subTotal = $item['price'] * $item['qty'];
        $lines[] = "- {$item['name']} (Ukuran: {$item['custom_size']}) x {$item['qty']} = Rp " .
                   number_format($subTotal, 0, ",", ".");
    }

    $lines[] = "";
    $lines[] = "Total: Rp " . number_format($total, 0, ",", ".");
    $lines[] = "";
    $lines[] = "Nama: $buyer_name";
    $lines[] = "WA: $buyer_phone";

    $message = implode("\n", $lines);

    // Hapus keranjang setelah berhasil
    unset($_SESSION['cart']);

} else {
    // ======================
    // MODE LAMA: SATU PRODUK LANGSUNG CHECKOUT
    // (kalau masih mau dipakai dari tempat lain)
    // ======================
    $productId = (int)($_POST['product_id'] ?? 0);
    $size      = $_POST['size'] ?? '';
    $custom    = $_POST['custom_size'] ?? '';
    $final_size = ($size === "Custom" ? $custom : $size);

    $stmtP = $conn->prepare("SELECT id, name, price FROM products WHERE id = ?");
    $stmtP->bind_param("i", $productId);
    $stmtP->execute();
    $resP = $stmtP->get_result();
    $product = $resP->fetch_assoc();

    if (!$product) {
        die("Produk tidak ditemukan.");
    }

    $name  = $product['name'];
    $price = (int)$product['price'];
    $qty   = 1;
    $total = $price * $qty;

    $orderCode = "ORD-" . date('YmdHis') . '-' . rand(100, 999);

    $stmt = $conn->prepare("
        INSERT INTO orders (user_id, order_code, status, total)
        VALUES (?, ?, 'pending', ?)
    ");
    $stmt->bind_param("isi", $userId, $orderCode, $total);
    $stmt->execute();
    $orderId = $stmt->insert_id;

    $stmt2 = $conn->prepare("
        INSERT INTO order_items (order_id, product_id, size, custom_size, qty, price)
        VALUES (?, ?, ?, ?, 1, ?)
    ");
    $stmt2->bind_param("iissi", $productId, $size, $final_size, $price);
    $stmt2->execute();

    $message = "
Pembelian Abaya

Produk : $name
Harga : Rp " . number_format($price,0,",",".") . "
Ukuran : $final_size

Nama : $buyer_name
WA : $buyer_phone
";
}

// Redirect ke WA
$wa = "https://wa.me/6281214453083?text=" . rawurlencode($message);
header("Location: $wa");
exit;
