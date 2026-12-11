<?php
include "../config/db.php";
$res = $conn->query("SELECT * FROM products ORDER BY id DESC");
include "../views/header.php";
?>
<h2>Katalog Abaya</h2>
<div style="display:flex;flex-wrap:wrap;">
<?php while($p = $res->fetch_assoc()): ?>
  <div style="border:1px solid #ddd;padding:10px;margin:8px;width:220px;">
    <img src="../storage/uploads/<?= $p['image'] ?>" style="width:200px;height:260px;object-fit:cover;"><br>
    <strong><?= htmlspecialchars($p['name']) ?></strong><br>
    Rp <?= number_format($p['price']) ?><br>
    <a href="product.php?id=<?= $p['id'] ?>">Lihat & Pesan</a>
  </div>
<?php endwhile; ?>
</div>
<?php include "../views/footer.php"; ?>
