<?php
session_start();
include "../includes/db.php";

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// DELETE PRODUCT
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];

    // Hapus dulu semua order_items yang pakai produk ini
    $stmt1 = $conn->prepare("DELETE FROM order_items WHERE product_id = ?");
    if ($stmt1) {
        $stmt1->bind_param("i", $id);
        $stmt1->execute();
        $stmt1->close();
    }

    // Baru hapus produknya
    $stmt2 = $conn->prepare("DELETE FROM products WHERE id = ?");
    if ($stmt2) {
        $stmt2->bind_param("i", $id);
        $stmt2->execute();
        $stmt2->close();
    }

    header("Location: manage_products.php");
    exit;
}

// ADD OR UPDATE PRODUCT
if (isset($_POST['save_product'])) {
    $id          = $_POST['id'] ?? '';
    $name        = mysqli_real_escape_string($conn, $_POST['name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $price       = mysqli_real_escape_string($conn, $_POST['price']);
    $size_option = mysqli_real_escape_string($conn, $_POST['size_option']);

    // IMAGE UPLOAD
    $image_name = "";
    if (!empty($_FILES['image']['name'])) {
        $image_name = time() . "_" . basename($_FILES["image"]["name"]);
        move_uploaded_file($_FILES["image"]["tmp_name"], "../uploads/" . $image_name);
    } else {
        $image_name = $_POST['old_image'] ?? "";
    }

    if ($id == "") {
        mysqli_query($conn, "INSERT INTO products (name, description, price, size_option, image, created_at)
        VALUES('$name','$description','$price','$size_option','$image_name', NOW())");
    } else {
        mysqli_query($conn, "UPDATE products SET 
            name='$name',
            description='$description',
            price='$price',
            size_option='$size_option',
            image='$image_name'
        WHERE id=$id");
    }

    header("Location: manage_products.php");
    exit;
}

// EDIT MODE
$edit_data = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $edit_data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM products WHERE id=$id"));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kelola Produk - Admin Butik Abaya</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- EXTERNAL CSS -->
<link rel="stylesheet" href="../assets/css/admin.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
</head>
<body>

<div class="admin-wrapper">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <h2 class="logo">Butik Admin</h2>
        
        <a href="dashboard.php"><i class="fa fa-chart-line"></i> Dashboard</a>
        <a href="manage_products.php" class="active"><i class="fa fa-shirt"></i> Produk</a>
        <a href="manage_orders.php"><i class="fa fa-box"></i> Pesanan</a>
        <a href="manage_chat.php"><i class="fa fa-comments"></i> Chat</a>
        
        <a href="../logout.php" class="logout-btn">
            <i class="fa fa-sign-out-alt"></i> Logout
        </a>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main-content">
        
        <!-- TOPBAR -->
        <div class="topbar">
            <div class="menu-toggle" onclick="toggleSidebar()">
                <i class="fa fa-bars"></i>
            </div>
            <div class="topbar-title">Kelola Produk</div>
            <div class="user-info">
                <span><?= htmlspecialchars($_SESSION['full_name'] ?? $_SESSION['username'] ?? 'Admin'); ?></span>
                <!-- <img src="../assets/images/avatar.png" class="avatar" onerror="this.style.display='none';"> -->
            </div>
        </div>

        <!-- PAGE CONTENT -->
        <div class="page-content">

            <h2>Manage Products</h2>

            <!-- FORM INPUT -->
            <div class="form-section">
                <h3><?= isset($edit_data) ? 'Edit Produk' : 'Tambah Produk Baru'; ?></h3>
                
                <form action="" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?= $edit_data['id'] ?? ''; ?>">

                    <div class="form-group">
                        <label>Nama Produk</label>
                        <input type="text" name="name" class="form-control" required
                            value="<?= htmlspecialchars($edit_data['name'] ?? ''); ?>">
                    </div>

                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="description" class="form-control" rows="4" required><?= htmlspecialchars($edit_data['description'] ?? ''); ?></textarea>
                    </div>

                    <div class="form-group">
                        <label>Harga</label>
                        <input type="number" name="price" class="form-control" required
                            value="<?= $edit_data['price'] ?? ''; ?>">
                    </div>

                    <div class="form-group">
                        <label>Opsi Ukuran (ex: M, Oversize, Custom 42x30)</label>
                        <input type="text" name="size_option" class="form-control" required
                            placeholder="ex: M, Oversize, Custom 42x30"
                            value="<?= htmlspecialchars($edit_data['size_option'] ?? ''); ?>">
                    </div>

                    <div class="form-group">
                        <label>Gambar Produk</label>
                        <?php if (isset($edit_data) && !empty($edit_data['image'])): ?>
                            <div style="margin-bottom: 10px;">
                                <img src="../uploads/<?= htmlspecialchars($edit_data['image']); ?>" 
                                     width="120" style="border-radius:8px; border: 1px solid #ddd;">
                            </div>
                            <input type="hidden" name="old_image" value="<?= htmlspecialchars($edit_data['image']); ?>">
                        <?php endif; ?>
                        <input type="file" name="image" class="form-control">
                    </div>

                    <button type="submit" name="save_product" class="btn-primary">
                        <?= isset($edit_data) ? 'Update Produk' : 'Simpan Produk'; ?>
                    </button>
                </form>
            </div>

            <!-- LIST TABLE -->
            <div class="table-wrapper">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Gambar</th>
                            <th>Nama</th>
                            <th>Deskripsi</th>
                            <th>Harga</th>
                            <th>Ukuran</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $result = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
                        while ($row = mysqli_fetch_assoc($result)):
                        ?>
                        <tr>
                            <td style="text-align:center;">
                                <img src="../uploads/<?= htmlspecialchars($row['image']); ?>" 
                                     width="70" style="border-radius:5px;">
                            </td>
                            <td><?= htmlspecialchars($row['name']); ?></td>
                            <td><?= htmlspecialchars($row['description']); ?></td>
                            <td>Rp <?= number_format($row['price'], 0, ',', '.'); ?></td>
                            <td><?= htmlspecialchars($row['size_option']); ?></td>
                            <td>
                                <a href="manage_products.php?edit=<?= $row['id']; ?>" class="btn-action btn-edit">
                                    Edit
                                </a>
                                <a href="manage_products.php?delete=<?= $row['id']; ?>" 
                                   class="btn-action btn-delete"
                                   onclick="return confirm('Hapus produk ini?')">
                                    Hapus
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

<script>
function toggleSidebar() {
    document.querySelector(".sidebar").classList.toggle("active");
}
</script>

</body>
</html>