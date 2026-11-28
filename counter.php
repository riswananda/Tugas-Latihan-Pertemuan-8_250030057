<?php
require_once __DIR__ . '/session.php';

if (!isset($_SESSION['is_login'])) {
    header("Location: login.php");
    exit;
}

$n = isset($_COOKIE['login_count'])
    ? (int)$_COOKIE['login_count']
    : 0;

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Counter</title>
</head>
<body>

    <h2>Penghitung Jumlah Login</h2>

    Anda sudah login sebanyak <?php echo $n; ?> kali.

    <br><br>

    <a href="dashboard.php">Kembali ke Dashboard</a>

    <br><br>

    <a href="dashboard.php?logout=true">Logout</a>

</body>
</html>