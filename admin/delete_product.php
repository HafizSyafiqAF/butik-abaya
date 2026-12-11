<?php
session_start();
include "../includes/db.php";

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header("Location: ../login.php");
    exit;
}



$id = $_GET['id'];

// Ambil gambar untuk dihapus dari folder
$p = $conn->query("SELECT image FROM products WHERE id=$id")->fetch_assoc();
if ($p) {
    $imgPath = "../storage/uploads/" . $p['image'];
    if (file_exists($imgPath)) unlink($imgPath);
}

// Hapus dari database
$conn->query("DELETE FROM products WHERE id=$id");

header("Location: manage_products.php");
exit;
?>
