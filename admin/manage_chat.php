<?php
session_start();
include "../includes/db.php";

// cek admin
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header("Location: ../login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Informasi Chat - Admin Butik Abaya</title>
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
        <a href="manage_orders.php"><i class="fa fa-box"></i> Pesanan</a>
        <a href="manage_chat.php" class="active"><i class="fa fa-comments"></i> Chat</a>
        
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
            <div class="topbar-title">Informasi Chat</div>
            <div class="user-info">
                <span><?= htmlspecialchars($_SESSION['full_name'] ?? $_SESSION['username'] ?? 'Admin'); ?></span>
                <!-- <img src="../assets/images/avatar.png" class="avatar" onerror="this.style.display='none';"> -->
            </div>
        </div>

        <!-- PAGE CONTENT -->
        <div class="page-content" id="chat-page-wrapper">
            <div class="info-card" id="chat-info">
                <h2>Sistem Chat di Butik Abaya</h2>
                <p>
                    Website ini menggunakan <strong>chatbot otomatis (Gemini)</strong> untuk menjawab
                    pertanyaan dasar seputar produk dan cara pemesanan.
                </p>
                <p>
                    Untuk <strong>percakapan langsung dengan admin</strong> dan proses transaksi,
                    pelanggan diarahkan untuk chat melalui <strong>WhatsApp</strong>.
                </p>

                <ul class="info-list">
                    <li>Chatbot menjawab pertanyaan umum secara otomatis di website.</li>
                    <li>Jika pelanggan ingin order atau konsultasi lebih detail, mereka menekan tombol WhatsApp.</li>
                    <li>Percakapan lanjutan dan konfirmasi pesanan dilakukan langsung di WhatsApp admin.</li>
                </ul>

                <div class="highlight">
                    Panel ini menjelaskan bahwa <strong>manajemen chat pelanggan sepenuhnya dilakukan melalui WhatsApp</strong>, 
                    sehingga sistem tidak menyimpan riwayat percakapan chatbot di database.
                </div>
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