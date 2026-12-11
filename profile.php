<?php
session_start();
include "includes/db.php";

// Kalau belum login, lempar ke login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = (int) $_SESSION['user_id'];

// Ambil data user dari database
$stmt = $conn->prepare("
    SELECT full_name, username, email, phone, address, postal_code, created_at
    FROM users
    WHERE id = ?
    LIMIT 1
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    // Kalau entah kenapa user hilang di DB
    session_destroy();
    header("Location: login.php");
    exit;
}

$user = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Saya - Butik Abaya</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include "includes/header.php"; ?>

<div class="profile-page">
    <div class="profile-card">
        <h1 class="profile-title">Profil Saya</h1>
        <p class="profile-subtitle">
            Detail akun yang kamu gunakan untuk berbelanja di Butik Abaya.
        </p>

        <div class="profile-grid">
            <div class="profile-field">
                <span class="label">Nama Lengkap</span>
                <span class="value"><?php echo htmlspecialchars($user['full_name']); ?></span>
            </div>

            <div class="profile-field">
                <span class="label">Username</span>
                <span class="value"><?php echo htmlspecialchars($user['username']); ?></span>
            </div>

            <div class="profile-field">
                <span class="label">Email</span>
                <span class="value"><?php echo htmlspecialchars($user['email']); ?></span>
            </div>

            <div class="profile-field">
                <span class="label">No. HP</span>
                <span class="value">
                    <?php echo $user['phone'] ? htmlspecialchars($user['phone']) : '-'; ?>
                </span>
            </div>

            <div class="profile-field">
                <span class="label">Alamat</span>
                <span class="value">
                    <?php echo $user['address'] ? nl2br(htmlspecialchars($user['address'])) : '-'; ?>
                </span>
            </div>

            <div class="profile-field">
                <span class="label">Kode Pos</span>
                <span class="value">
                    <?php echo $user['postal_code'] ? htmlspecialchars($user['postal_code']) : '-'; ?>
                </span>
            </div>

            <div class="profile-field">
                <span class="label">Bergabung Sejak</span>
                <span class="value">
                    <?php
                    if (!empty($user['created_at'])) {
                        echo date('d M Y', strtotime($user['created_at']));
                    } else {
                        echo '-';
                    }
                    ?>
                </span>
            </div>
        </div>

        <div class="profile-actions">
            <a href="profile_edit.php" class="btn btn-primary">Edit Profil</a>
            <a href="logout.php" class="btn btn-outline">Logout</a>
        </div>
    </div>
</div>

<?php include "includes/footer.php"; ?>

</body>
</html>
