<?php
session_start();
include "../includes/db.php";

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$total_products = $conn->query("SELECT COUNT(*) AS t FROM products")->fetch_assoc()['t'];
$total_orders = $conn->query("SELECT COUNT(*) AS t FROM orders")->fetch_assoc()['t'];
$total_income = $conn->query("SELECT SUM(total) AS t FROM orders WHERE status='paid' OR status='finished'")->fetch_assoc()['t'] ?? 0;
$total_customers = $conn->query("SELECT COUNT(*) AS t FROM users WHERE role='customer'")->fetch_assoc()['t'];

$chartData = [];
$days = $conn->query("
    SELECT DATE(created_at) AS d, COUNT(*) AS c
    FROM orders
    WHERE created_at >= DATE(NOW() - INTERVAL 7 DAY)
    GROUP BY DATE(created_at)
");

while ($row = $days->fetch_assoc()) {
    $chartData[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dashboard Admin - Butik</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- External CSS -->
<link rel="stylesheet" href="../assets/css/admin.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

</head>
<body>

<div class="admin-wrapper">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <h2 class="logo">Butik Admin</h2>
        
        <a href="dashboard.php" class="active"><i class="fa fa-chart-line"></i> Dashboard</a>
        <a href="manage_products.php"><i class="fa fa-shirt"></i> Produk</a>
        <a href="manage_orders.php"><i class="fa fa-box"></i> Pesanan</a>
        <a href="manage_chat.php"><i class="fa fa-comments"></i> Chat</a>
        
        <a href="../logout.php" class="logout-btn">
            <i class="fa fa-sign-out-alt"></i> Logout
        </a>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main-content">
        
        <!-- NAVBAR -->
        <div class="topbar">
            <div class="menu-toggle" onclick="toggleSidebar()">
                <i class="fa fa-bars"></i>
            </div>
            <div class="topbar-title">Dashboard Admin</div>
            <div class="user-info">
            <span>
                <?= htmlspecialchars($_SESSION['full_name'] ?? $_SESSION['username'] ?? 'Admin'); ?>
            </span>
            <!-- <img src="../assets/images/avatar.png" class="avatar"> -->
        </div>

        </div>

        <!-- PAGE CONTENT -->
        <div class="page-content">

            <h2>Dashboard</h2>

            <div class="stats-grid">

                <div class="card">
                    <h3><?= $total_products ?></h3>
                    <p>Total Produk</p>
                </div>

                <div class="card">
                    <h3><?= $total_orders ?></h3>
                    <p>Total Pesanan</p>
                </div>

                <div class="card">
                    <h3>Rp <?= number_format($total_income) ?></h3>
                    <p>Total Pendapatan</p>
                </div>

                <div class="card">
                    <h3><?= $total_customers ?></h3>
                    <p>Total Customer</p>
                </div>

            </div>

            <div class="chart-card">
                <h3>Grafik Pesanan 7 Hari Terakhir</h3>
                <canvas id="ordersChart" height="100"></canvas>
            </div>

        </div>

    </div>
</div>

<!-- CHART JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
function toggleSidebar() {
    document.querySelector(".sidebar").classList.toggle("active");
}

let chartLabels = [
    <?php foreach($chartData as $d): ?>
        "<?= $d['d'] ?>",
    <?php endforeach; ?>
];

let chartValues = [
    <?php foreach($chartData as $d): ?>
        "<?= $d['c'] ?>",
    <?php endforeach; ?>
];

new Chart(document.getElementById('ordersChart'), {
    type: 'line',
    data: {
        labels: chartLabels,
        datasets: [{
            label: 'Jumlah Pesanan',
            data: chartValues,
            borderWidth: 3,
            borderColor: "blue",
            tension: 0.3
        }]
    },
    options: {
        responsive: true,
        scales: { y: { beginAtZero: true } }
    }
});
</script>

</body>
</html>