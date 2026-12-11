<?php
include "includes/db.php";

// Produk terbaru (max 8)
$products = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC LIMIT 8");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Butik Abaya - Koleksi Abaya Elegan & Syar'i</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include "includes/header.php"; ?>

<!-- HERO SECTION -->
<section class="hero">
    <div class="container hero-grid">
        <div class="hero-text">
            <p class="hero-badge">Koleksi Terbaru • Limited Stock</p>
            <h1>Abaya Elegan & Syar'i<br>Untuk Setiap Momen Spesialmu</h1>
            <p class="hero-subtitle">
                Temukan abaya pilihan dengan bahan premium, potongan anggun, 
                dan desain yang membuatmu tampil percaya diri tanpa mengorbankan kenyamanan.
            </p>

            <div class="hero-actions">
                <a href="product.php" class="btn btn-primary">Lihat Katalog</a>
                <a href="#about" class="btn btn-ghost">Tentang Butik</a>
            </div>

            <div class="hero-info">
                <span>✓ Bahan Premium</span>
                <span>✓ Jahitan Rapi</span>
                <span>✓ Siap Kirim</span>
            </div>
        </div>

        <div class="hero-image-card">
            <img src="uploads/abaya biru.jpg" alt="Abaya Biru Premium" class="hero-image">
            <!-- <div class="hero-image"></div> -->
            <div class="hero-tag">
                Best Seller • Abaya Biru Premium
            </div>
        </div>
    </div>
</section>

<!-- KATEGORI SECTION -->
<section class="section" id="categories">
    <div class="container">
        <div class="section-header">
            <h2>Kategori Abaya</h2>
            <p>Pilih gaya yang paling cocok dengan aktivitas dan kepribadianmu.</p>
        </div>

        <div class="grid-3">
            <div class="card category-card">
                <h3>Abaya Daily</h3>
                <p>Nyaman dipakai sehari-hari dengan potongan simple dan tetap anggun.</p>
            </div>

            <div class="card category-card">
                <h3>Abaya Premium</h3>
                <p>Material mewah dengan detail eksklusif untuk acara spesial.</p>
            </div>

            <div class="card category-card">
                <h3>Abaya Syar'i</h3>
                <p>Potongan longgar dan hijab senada untuk tampilan syar'i yang elegan.</p>
            </div>
        </div>
    </div>
</section>

<!-- PRODUK TERBARU -->
<section class="section" id="new-arrivals">
    <div class="container">
        <div class="section-header">
            <h2>Produk Terbaru</h2>
            <p>Beberapa koleksi terbaru kami untuk kamu intip dulu 😉</p>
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

        <div class="section-cta-center">
            <a href="product.php" class="btn btn-primary">Lihat Semua Produk</a>
        </div>
    </div>
</section>

<!-- ABOUT -->
<section class="section section-muted" id="about">
    <div class="container about-grid">
        <div>
            <h2>Tentang Butik Tiasafara</h2>
            <p>
                Butik Tiasafara hadir untuk menemani setiap langkahmu dengan koleksi abaya 
                yang elegan, syar'i, dan nyaman. Kami memilih bahan yang lembut, 
                jatuh dengan cantik, dan tidak menerawang.
            </p>
            <p>
                Setiap potong abaya yang kami keluarkan melewati proses kurasi desain 
                dan kualitas, sehingga kamu bisa fokus pada aktivitasmu 
                tanpa khawatir dengan penampilan.
            </p>
        </div>

        <div class="about-highlight">
            <h3>Kenapa pilih kami?</h3>
            <ul>
                <li>Desain eksklusif, tidak pasaran</li>
                <li>Foto produk real & minim edit</li>
                <li>Respon admin cepat dan ramah</li>
                <li>Pengiriman ke seluruh Indonesia</li>
            </ul>
        </div>
    </div>
</section>

<?php include "includes/footer.php"; ?>

</body>
</html>
