<?php
require_once __DIR__ . '/session.php';

if (!isset($_SESSION['is_login'])) {
    header("Location: login.php");
    exit;
}

if (isset($_GET['logout'])) {

    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();

        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }

    session_destroy();

    header("Location: login.php");
    exit;
}

$nama = htmlspecialchars($_SESSION['user_nama'], ENT_QUOTES, 'UTF-8');
$role = $_SESSION['role'];

$cookieCount = isset($_COOKIE['login_count'])
    ? (int)$_COOKIE['login_count']
    : 0;

$databaseCount = (int)($_SESSION['login_count'] ?? 0);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
</head>
<body>

    <h2>Dashboard</h2>

    Halo, selamat datang <?php echo $nama; ?>
    <br>
    Role: <?php echo htmlspecialchars($role, ENT_QUOTES, 'UTF-8'); ?>

    <br><br>

    Jumlah Login (Cookie): <?php echo $cookieCount; ?> kali.
    <br>
    Jumlah Login (Database): <?php echo $databaseCount; ?> kali.

    <br><br>

    <?php if ($role === 'admin') { ?>

        <a href="admin.php">Halaman Admin</a>
        <br>
        <a href="editor.php">Halaman Editor</a>
        <br>
        <a href="beranda.php">Halaman Beranda</a>

    <?php } elseif ($role === 'editor') { ?>

        <a href="editor.php">Halaman Editor</a>
        <br>
        <a href="beranda.php">Halaman Beranda</a>

    <?php } elseif ($role === 'viewer') { ?>

        <a href="beranda.php">Halaman Beranda</a>

    <?php } ?>

    <br><br>

    <a href="counter.php">Lihat Jumlah Login</a>

    <br><br>

    <a href="dashboard.php?logout=true">Logout</a>

</body>
</html>