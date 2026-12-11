<?php
session_start();
require 'includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$userId = $_SESSION['user_id'];

// Ambil semua order + item untuk user ini
$sql = "
    SELECT 
        o.id            AS order_id,
        o.order_code    AS order_code,
        o.status        AS status,
        o.total         AS order_total,
        o.created_at    AS created_at,
        oi.size         AS size,
        oi.custom_size  AS custom_size,
        oi.qty          AS qty,
        oi.price        AS price,
        p.name          AS product_name,
        p.image         AS image
    FROM orders o
    JOIN order_items oi ON oi.order_id = o.id
    JOIN products p ON p.id = oi.product_id
    WHERE o.user_id = ?
    ORDER BY o.id DESC, oi.id ASC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();

// Kelompokkan per order_id
$orders = [];
while ($row = $result->fetch_assoc()) {
    $oid = $row['order_id'];
    if (!isset($orders[$oid])) {
        $orders[$oid] = [
            'order_code' => $row['order_code'],
            'status'     => $row['status'],
            'total'      => $row['order_total'],
            'created_at' => $row['created_at'],
            'items'      => [],
        ];
    }
    $orders[$oid]['items'][] = $row;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pesanan Saya - Butik Abaya</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include "includes/header.php"; ?>

<section class="section">
    <div class="container">
        <h1>Pesanan Saya</h1>

        <?php if (empty($orders)): ?>
            <p>Belum ada pesanan.</p>
            <a href="product.php" class="btn btn-primary">Belanja Sekarang</a>
        <?php else: ?>
            <?php foreach ($orders as $oid => $order): ?>
                <div class="card" style="margin-bottom:20px; padding:15px;">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
                        <div>
                            <strong>Kode Pesanan:</strong> <?= htmlspecialchars($order['order_code']); ?><br>
                            <small>Status: <?= htmlspecialchars(ucfirst($order['status'])); ?></small>
                        </div>
                        <div>
                            <strong>Total:</strong><br>
                            Rp <?= number_format($order['total'], 0, ',', '.'); ?>
                        </div>
                    </div>

                    <table class="table" style="margin-top:10px;">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Ukuran</th>
                                <th>Qty</th>
                                <th>Harga</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($order['items'] as $item): ?>
                                <tr>
                                    <td>
                                        <div style="display:flex; gap:8px; align-items:center;">
                                            <img src="uploads/<?= htmlspecialchars($item['image']); ?>" alt=""
                                                 style="width:50px; border-radius:6px;">
                                            <span><?= htmlspecialchars($item['product_name']); ?></span>
                                        </div>
                                    </td>
                                    <td><?= htmlspecialchars($item['custom_size']); ?></td>
                                    <td><?= (int)$item['qty']; ?></td>
                                    <td>Rp <?= number_format($item['price'], 0, ',', '.'); ?></td>
                                    <td>Rp <?= number_format($item['price'] * $item['qty'], 0, ',', '.'); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>

<?php include "includes/footer.php"; ?>

</body>
</html>
