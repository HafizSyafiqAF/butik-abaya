<?php
session_start();
include "../includes/db.php";

// cek admin
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// ambil id produk
if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    die("ID produk tidak valid.");
}

$id = (int) $_GET['id'];

// ambil data produk lama
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ? LIMIT 1");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
    die("Produk tidak ditemukan!");
}

$p = $res->fetch_assoc();

// jika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim($_POST['name']);
    $price       = (int) $_POST['price'];
    $description = trim($_POST['description']);
    $size_option = trim($_POST['size_option']);

    $imageName = $p['image']; // default: pakai gambar lama

    // kalau ada upload gambar baru
    if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $newName = time() . '_' . preg_replace('/\s+/', '-', strtolower($name)) . '.' . $ext;

        // pindahkan file ke ../uploads/
        if (move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/" . $newName)) {
            $imageName = $newName;
            // opsional: hapus gambar lama di folder uploads kalau mau
            // if (!empty($p['image']) && file_exists("../uploads/" . $p['image'])) {
            //     unlink("../uploads/" . $p['image']);
            // }
        }
    }

    $upd = $conn->prepare("
        UPDATE products 
        SET name = ?, description = ?, price = ?, size_option = ?, image = ?
        WHERE id = ?
        LIMIT 1
    ");
    $upd->bind_param("ssissi", $name, $description, $price, $size_option, $imageName, $id);

    if ($upd->execute()) {
        header("Location: manage_products.php");
        exit;
    } else {
        echo "Gagal update produk.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Produk - Admin Butik Abaya</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

<div class="admin-wrapper">
    <div class="admin-container">
        <h2>Edit Produk</h2>

        <form method="post" enctype="multipart/form-data" class="admin-form">
            <label>Nama Produk</label>
            <input type="text" name="name" class="form-control"
                   value="<?= htmlspecialchars($p['name']); ?>" required>

            <label>Harga Produk</label>
            <input type="number" name="price" class="form-control"
                   value="<?= (int)$p['price']; ?>" required>

            <label>Deskripsi</label>
            <textarea name="description" class="form-control" rows="4"><?= htmlspecialchars($p['description']); ?></textarea>

            <label>Opsi Ukuran (pisahkan dengan koma)</label>
            <input type="text" name="size_option" class="form-control"
                   placeholder="S, M, L, XL"
                   value="<?= htmlspecialchars($p['size_option']); ?>">

            <label>Gambar Saat Ini</label><br>
            <?php if (!empty($p['image'])): ?>
                <img src="../uploads/<?= htmlspecialchars($p['image']); ?>" width="140" style="border-radius:6px; margin-bottom:10px;">
            <?php else: ?>
                <p><i>Belum ada gambar.</i></p>
            <?php endif; ?>
            <br>

            <label>Upload Gambar Baru (opsional)</label>
            <input type="file" name="image" class="form-control">

            <button type="submit" class="btn-primary" style="margin-top:15px;">
                Update Produk
            </button>
        </form>
    </div>
</div>

</body>
</html>
