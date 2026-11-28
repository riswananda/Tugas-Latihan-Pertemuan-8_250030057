<?php
require_once __DIR__ . '/session.php';

if (!isset($_SESSION['is_login'])) {
    header("Location: login.php");
    exit;
}

$nama = htmlspecialchars(
    $_SESSION['user_nama'],
    ENT_QUOTES,
    'UTF-8'
);

$role = htmlspecialchars(
    $_SESSION['role'],
    ENT_QUOTES,
    'UTF-8'
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Beranda</title>
</head>
<body>

    <h2>Halaman Beranda</h2>

    Selamat datang, <?php echo $nama; ?>.

    <br>

    Role: <?php echo $role; ?>

    <br><br>

    <a href="dashboard.php">Kembali ke Dashboard</a>

    <br><br>

    <a href="counter.php">Lihat Jumlah Login</a>

    <br><br>

    <a href="dashboard.php?logout=true">Logout</a>

</body>
</html>