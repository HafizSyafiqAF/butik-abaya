<?php
session_start();
include "includes/db.php";

$error = "";

/* ===============================
   SIMPAN REDIRECT DARI GET
================================ */
if (isset($_GET['redirect'])) {
    $_SESSION['redirect_after_login'] = $_GET['redirect'];
}

/* ===============================
   JIKA SUDAH LOGIN
================================ */
if (isset($_SESSION['user_id'])) {

    // Jika user sudah login + ada redirect sebelumnya
    if (isset($_SESSION['redirect_after_login'])) {
        $goto = $_SESSION['redirect_after_login'];
        unset($_SESSION['redirect_after_login']);
        header("Location: $goto");
        exit;
    }

    // Jika role admin → dashboard admin
    if ($_SESSION['role'] === 'admin') {
        header("Location: admin/dashboard.php");
        exit;
    }

    // Default user → index
    header("Location: index.php");
    exit;
}

/* ===============================
   PROSES LOGIN
================================ */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $login = trim($_POST['login_id']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("
        SELECT id, full_name, username, email, password, phone, role
        FROM users
        WHERE username=? OR email=?
        LIMIT 1
    ");
    $stmt->bind_param("ss", $login, $login);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();

    if ($row && password_verify($password, $row['password'])) {

        // Simpan session user
        $_SESSION['user_id']   = $row['id'];
        $_SESSION['full_name'] = $row['full_name'];
        $_SESSION['username']  = $row['username'];
        $_SESSION['email']     = $row['email'];
        $_SESSION['phone']     = $row['phone'];
        $_SESSION['role']      = $row['role']; // <-- DITAMBAHKAN

        /* ===============================
           REDIRECT SETELAH LOGIN
        ================================= */
        if (isset($_SESSION['redirect_after_login'])) {
            $goto = $_SESSION['redirect_after_login'];
            unset($_SESSION['redirect_after_login']);
            header("Location: $goto");
            exit;
        }

        // Jika admin → dashboard admin
        if ($row['role'] === 'admin') {
            header("Location: admin/dashboard.php");
            exit;
        }

        // Normal user → index
        header("Location: index.php");
        exit;

    } else {
        $error = "Email/username atau password salah.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Butik Abaya</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include "includes/header.php"; ?>

<div class="auth-page">
    <div class="auth-card">
        <h1 class="auth-title">Login</h1>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="auth-form">

            <div class="detail-form-row">
                <label>Email atau Username</label>
                <input type="text" name="login_id" class="input-field" required>
            </div>

            <div class="detail-form-row">
                <label>Password</label>
                <input type="password" name="password" class="input-field" required>
            </div>

            <button type="submit" class="btn btn-primary btn-block">
                Login
            </button>
        </form>

        <p class="auth-footer-text">
            Belum punya akun? <a href="register.php">Daftar</a>
        </p>
    </div>
</div>

<?php include "includes/footer.php"; ?>
</body>
</html>