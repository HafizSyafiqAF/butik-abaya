<?php
session_start();
include "../includes/db.php";

// cek admin
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header("Location: ../login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim($_POST['name']);
    $price       = (int) $_POST['price'];
    $description = trim($_POST['description']);
    $size_option = trim($_POST['size_option']);

    // handle upload gambar
    $imgName = null;
    if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $imgName = time() . '_' . preg_replace('/\s+/', '-', strtolower($name)) . '.' . $ext;

        // SIMPAN ke ../uploads/ (BUKAN admin/uploads)
        move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/" . $imgName);
    }

    $stmt = $conn->prepare("
        INSERT INTO products (name, description, price, size_option, image)
        VALUES (?, ?, ?, ?, ?)
    ");
    $stmt->bind_param("ssiss", $name, $description, $price, $size_option, $imgName);
    $stmt->execute();

    header("Location: manage_products.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Produk - Admin Butik Abaya</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

<div class="admin-wrapper">
    <div class="admin-container">
        <h2>Tambah Produk</h2>

        <form method="post" enctype="multipart/form-data" class="admin-form">
            <label>Nama Produk</label>
            <input type="text" name="name" class="form-control" required>

            <label>Harga Produk</label>
            <input type="number" name="price" class="form-control" required>

            <label>Deskripsi</label>
            <textarea name="description" class="form-control" rows="4"></textarea>

            <label>Opsi Ukuran (pisahkan dengan koma)</label>
            <input type="text" name="size_option" class="form-control"
                   placeholder="S, M, L, XL">

            <label>Upload Gambar</label>
            <input type="file" name="image" class="form-control" required>

            <button class="btn-primary" style="margin-top:15px;">
                Simpan
            </button>
        </form>
    </div>
</div>