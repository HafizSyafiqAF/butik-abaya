<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "../includes/db.php";

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header("Location: ../login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin - Butik Abaya</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

<div class="admin-wrapper">
    <aside class="sidebar">
        <div class="sidebar-logo">
            <span>Butik Abaya</span>
            <small>Admin Panel</small>
        </div>

        <nav class="sidebar-nav">
            <a href="dashboard.php">Dashboard</a>
            <a href="manage_products.php">Produk</a>
            <a href="manage_orders.php">Order</a>
            <a href="manage_chat.php">Chat</a>
        </nav>

        <div class="sidebar-footer">
            <span><?= htmlspecialchars($_SESSION['username'] ?? 'Admin'); ?></span>
            <a href="../logout.php">Logout</a>
        </div>
    </aside>

    <div class="main-content">
        <header class="admin-topbar">
            <button type="button" class="sidebar-toggle" onclick="toggleSidebar()">
                ☰
            </button>
            <h1 class="admin-title">Panel Admin</h1>
        </header>

        <div class="page-content">
