<?php
session_start();
include "includes/db.php";

// Cek login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = (int) $_SESSION['user_id'];

// Ambil data user dari database
$stmt = $conn->prepare("
    SELECT full_name, username, email, phone, address, postal_code
    FROM users 
    WHERE id = ? 
    LIMIT 1
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user   = $result->fetch_assoc();

$success = "";
$error   = "";

// ============================
// PROSES UPDATE PROFILE
// ============================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name   = trim($_POST['full_name'] ?? '');
    $username    = trim($_POST['username'] ?? '');
    $email       = trim($_POST['email'] ?? '');
    $phone       = trim($_POST['phone'] ?? '');
    $address     = trim($_POST['address'] ?? '');
    $postal_code = trim($_POST['postal_code'] ?? '');

    // Cek email/username tidak bentrok dengan user lain
    $check = $conn->prepare("
        SELECT id FROM users
        WHERE (email = ? OR username = ?) AND id != ?
    ");
    $check->bind_param("ssi", $email, $username, $user_id);
    $check->execute();
    $exists = $check->get_result();

    if ($exists->num_rows > 0) {
        $error = "Email atau Username sudah digunakan oleh pengguna lain.";
    } else {
        // Update data
        $update = $conn->prepare("
            UPDATE users 
            SET full_name = ?, username = ?, email = ?, phone = ?, address = ?, postal_code = ?
            WHERE id = ?
        ");
        $update->bind_param(
            "ssssssi",
            $full_name, $username, $email, $phone, $address, $postal_code, $user_id
        );

        if ($update->execute()) {
            $success = "Profil berhasil diperbarui!";

            // Update session
            $_SESSION['full_name'] = $full_name;
            $_SESSION['username']  = $username;
            $_SESSION['email']     = $email;
            $_SESSION['phone']     = $phone;

            // Update juga variabel $user supaya form langsung menampilkan data baru
            $user['full_name']   = $full_name;
            $user['username']    = $username;
            $user['email']       = $email;
            $user['phone']       = $phone;
            $user['address']     = $address;
            $user['postal_code'] = $postal_code;
        } else {
            $error = "Terjadi kesalahan saat menyimpan data.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Profil - Butik Abaya</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include "includes/header.php"; ?>

<div class="profile-page">
    <div class="profile-card">

        <h1 class="profile-title">Edit Profil</h1>

        <?php if (!empty($success)): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST" class="profile-form">

            <div class="profile-field">
                <label>Nama Lengkap</label>
                <input 
                    type="text" 
                    name="full_name" 
                    value="<?php echo htmlspecialchars($user['full_name'] ?? ''); ?>" 
                    required>
            </div>

            <div class="profile-field">
                <label>Username</label>
                <input 
                    type="text" 
                    name="username" 
                    value="<?php echo htmlspecialchars($user['username'] ?? ''); ?>" 
                    required>
            </div>

            <div class="profile-field">
                <label>Email</label>
                <input 
                    type="email" 
                    name="email" 
                    value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" 
                    required>
            </div>

            <div class="profile-field">
                <label>No. HP</label>
                <input 
                    type="text" 
                    name="phone" 
                    value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
            </div>

            <div class="profile-field">
                <label>Alamat</label>
                <textarea name="address" rows="3"><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
            </div>

            <div class="profile-field">
                <label>Kode Pos</label>
                <input 
                    type="text" 
                    name="postal_code" 
                    value="<?php echo htmlspecialchars($user['postal_code'] ?? ''); ?>">
            </div>

            <button type="submit" class="btn btn-primary btn-block">
                Simpan Perubahan
            </button>

            <a href="profile.php" class="btn btn-outline" style="margin-top:10px;">Kembali</a>

        </form>
    </div>
</div>

<?php include "includes/footer.php"; ?>

</body>
</html>
