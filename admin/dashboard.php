<?php
include "check_admin.php";
include "config/db.php";
?>

<h1>Dashboard Admin</h1>

<?php
$totalOrders = $conn->query("SELECT COUNT(*) AS jml FROM orders")->fetch_assoc()['jml'];
$totalProducts = $conn->query("SELECT COUNT(*) AS jml FROM products")->fetch_assoc()['jml'];
$totalUsers = $conn->query("SELECT COUNT(*) AS jml FROM users")->fetch_assoc()['jml'];
?>

<p>Total Pesanan: <?= $totalOrders ?></p>
<p>Total Produk: <?= $totalProducts ?></p>
<p>Total User: <?= $totalUsers ?></p>