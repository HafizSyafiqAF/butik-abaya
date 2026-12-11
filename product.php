<?php
include "includes/db.php";

$products = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Katalog Abaya - Butik Abaya</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include "includes/header.php"; ?>

<section class="section">
    <div class="container">
        <div class="section-header">
            <h2>Katalog Abaya</h2>
            <p>Semua koleksi abaya yang saat ini tersedia di Butik Abaya.</p>
        </div>

        <div class="grid-4">
            <?php while ($p = mysqli_fetch_assoc($products)) : ?>
                <div class="card product-card">
                    <div class="product-image-wrapper">
                        <img src="uploads/<?php echo $p['image']; ?>" 
                             alt="<?php echo htmlspecialchars($p['name']); ?>" 
                             class="product-image">
                    </div>

                    <div class="product-body">
                        <h3 class="product-title">
                            <?php echo htmlspecialchars($p['name']); ?>
                        </h3>

                        <p class="product-price">
                            Rp <?php echo number_format($p['price'], 0, ',', '.'); ?>
                        </p>

                        <a href="product_detail.php?id=<?php echo $p['id']; ?>" 
                           class="btn btn-outline">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<?php include "includes/footer.php"; ?>

</body>
</html>
