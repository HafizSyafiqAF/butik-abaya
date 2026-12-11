<?php
session_start();
include "../includes/db.php";

// cek admin
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// HANDLE UPDATE STATUS
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'], $_POST['status'])) {
    $orderId = (int) $_POST['order_id'];
    $status  = $_POST['status'];

    $allowed = ['pending', 'paid', 'processing', 'finished', 'shipped', 'cancelled'];

    if (in_array($status, $allowed, true)) {
        $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
        if ($stmt) {
            $stmt->bind_param("si", $status, $orderId);
            $stmt->execute();
            $stmt->close();
        }
    }

    header("Location: manage_orders.php");
    exit;
}

// FILTER (opsional): by status
$filterStatus = $_GET['status'] ?? '';
$where = "";
$params = [];
$types  = "";

if ($filterStatus !== "" && $filterStatus !== "all") {
    $where = "WHERE o.status = ?";
    $params[] = $filterStatus;
    $types   .= "s";
}

// QUERY DATA ORDER
$sql = "
    SELECT 
        o.id,
        o.order_code,
        o.status,
        o.total,
        o.created_at,
        u.full_name,
        u.email,
        GROUP_CONCAT(
            CONCAT(
                p.name,
                ' (', COALESCE(oi.size, '-'),
                IF(oi.custom_size IS NOT NULL AND oi.custom_size <> '', CONCAT(' - ', oi.custom_size), ''),
                ') x', COALESCE(oi.qty, 0)
            ) SEPARATOR '<br>'
        ) AS items
    FROM orders o
    LEFT JOIN users u ON o.user_id = u.id
    LEFT JOIN order_items oi ON oi.order_id = o.id
    LEFT JOIN products p ON p.id = oi.product_id
    $where
    GROUP BY o.id
    ORDER BY o.created_at DESC
";

$stmt = $conn->prepare($sql);
if (!empty($where) && $stmt) {
    $stmt->bind_param($types, ...$params);
}
if ($stmt) {
    $stmt->execute();
    $orders = $stmt->get_result();
} else {
    $orders = false;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kelola Pesanan - Admin Butik Abaya</title>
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
        <a href="manage_products.php"><i class="fa fa-shirt"></i> Produk</a>
        <a href="manage_orders.php" class="active"><i class="fa fa-box"></i> Pesanan</a>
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
            <div class="topbar-title">Kelola Pesanan</div>
            <div class="user-info">
                <span><?= htmlspecialchars($_SESSION['full_name'] ?? $_SESSION['username'] ?? 'Admin'); ?></span>
                <!-- <img src="../assets/images/avatar.png" class="avatar" onerror="this.style.display='none';"> -->
            </div>
        </div>

        <!-- PAGE CONTENT -->
        <div class="page-content">

            <div class="page-header">
                <h2>Daftar Pesanan</h2>

                <form class="filter-box" method="get">
                    <label for="status">Filter status:</label>
                    <select name="status" id="status" onchange="this.form.submit()">
                        <option value="all" <?= ($filterStatus === '' || $filterStatus === 'all') ? 'selected' : '' ?>>Semua</option>
                        <option value="pending"   <?= $filterStatus === 'pending'   ? 'selected' : '' ?>>Pending</option>
                        <option value="paid"      <?= $filterStatus === 'paid'      ? 'selected' : '' ?>>Paid</option>
                        <option value="processing"<?= $filterStatus === 'processing'? 'selected' : '' ?>>Processing</option>
                        <option value="shipped"   <?= $filterStatus === 'shipped'   ? 'selected' : '' ?>>Shipped</option>
                        <option value="finished"  <?= $filterStatus === 'finished'  ? 'selected' : '' ?>>Finished</option>
                        <option value="cancelled" <?= $filterStatus === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                    </select>
                </form>
            </div>

            <div class="table-wrapper">
                <table class="orders-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Kode Order</th>
                            <th>Customer</th>
                            <th>Item</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if ($orders && $orders->num_rows > 0): ?>
                        <?php while ($row = $orders->fetch_assoc()): ?>
                            <tr>
                                <td>#<?= $row['id']; ?></td>
                                <td><?= htmlspecialchars($row['order_code'] ?? '-'); ?></td>
                                <td>
                                    <?php if (!empty($row['full_name'])): ?>
                                        <?= htmlspecialchars($row['full_name']); ?><br>
                                        <small><?= htmlspecialchars($row['email'] ?? ''); ?></small>
                                    <?php else: ?>
                                        <?= htmlspecialchars($buyer_name ?? 'Guest'); ?>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php
                                    if (!empty($row['items'])) {
                                        echo $row['items'];
                                    } else {
                                        echo '<i>Tidak ada detail item.</i>';
                                    }
                                    ?>
                                </td>
                                <td>
                                    Rp <?= number_format((int)$row['total'], 0, ',', '.'); ?>
                                </td>
                                <td>
                                    <?php
                                    $status = $row['status'] ?? 'pending';
                                    $badgeClass = 'status-' . $status;
                                    ?>
                                    <span class="status-badge <?= $badgeClass; ?>">
                                        <?= htmlspecialchars($status); ?>
                                    </span>

                                    <form method="post" class="status-form">
                                        <input type="hidden" name="order_id" value="<?= $row['id']; ?>">
                                        <select name="status">
                                            <?php
                                            $statuses = ['pending','paid','processing','shipped','finished','cancelled'];
                                            foreach ($statuses as $st):
                                            ?>
                                                <option value="<?= $st; ?>" <?= $status === $st ? 'selected' : ''; ?>>
                                                    <?= ucfirst($st); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <button type="submit">Update</button>
                                    </form>
                                </td>
                                <td>
                                    <?= date('d M Y H:i', strtotime($row['created_at'])); ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" style="text-align:center; padding:14px;">
                                Belum ada pesanan.
                            </td>
                        </tr>
                    <?php endif; ?>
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