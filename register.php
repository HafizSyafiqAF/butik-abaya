<?php
session_start();
include "includes/db.php";

$error = "";
$success = "";

// Kalau sudah login, gak perlu daftar lagi
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name']);
    $username  = trim($_POST['username']);
    $email     = trim($_POST['email']);
    $password  = $_POST['password'];

    if ($full_name === "" || $username === "" || $email === "" || $password === "") {
        $error = "Semua field wajib diisi.";
    } else {
        // Cek email / username sudah dipakai
        $check = $conn->prepare("
            SELECT id FROM users 
            WHERE email = ? OR username = ?
            LIMIT 1
        ");
        $check->bind_param("ss", $email, $username);
        $check->execute();
        $res = $check->get_result();

        if ($res->num_rows > 0) {
            $error = "Email atau username sudah digunakan.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $insert = $conn->prepare("
                INSERT INTO users (full_name, username, email, password, role)
                VALUES (?, ?, ?, ?, 'customer')
            ");
            $insert->bind_param("ssss", $full_name, $username, $email, $hash);

            if ($insert->execute()) {
                $success = "Registrasi berhasil! Silakan login.";
            } else {
                $error = "Terjadi kesalahan saat menyimpan data.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register - Butik Abaya</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include "includes/header.php"; ?>

<div class="auth-page">
    <div class="auth-card">
        <h1 class="auth-title">Daftar</h1>
        <p class="auth-subtitle">
            Buat akun baru untuk mulai berbelanja di Butik Abaya.
        </p>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="alert alert-success">
                <?php echo htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="auth-form">
    <div class="detail-form-row">
        <label for="full_name">Nama Lengkap</label>
        <input type="text" id="full_name" name="full_name"
               class="input-field" required>
    </div>

    <div class="detail-form-row">
        <label for="username">Username</label>
        <input type="text" id="username" name="username"
               class="input-field" required>
    </div>

    <div class="detail-form-row">
        <label for="email">Email</label>
        <input type="email" id="email" name="email"
               class="input-field" required>
    </div>

    <div class="detail-form-row">
        <label for="password">Password</label>
        <input type="password" id="password" name="password"
               class="input-field" required>
    </div>

    <button type="submit" class="btn btn-primary btn-block">
        Daftar
    </button>
</form>

