<?php
require_once __DIR__ . '/session.php';
require_once __DIR__ . '/users.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.php");
    exit;
}

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($email === '' || $password === '') {
    exit("Email dan password wajib diisi. <a href='login.php'>Kembali</a>");
}

$userObj = new user();
$loggedInUser = $userObj->login($email, $password);

if ($loggedInUser) {

    session_regenerate_id(true);

    $_SESSION['user_id'] = $loggedInUser['id'];
    $_SESSION['user_nama'] = $loggedInUser['nama'];
    $_SESSION['user_email'] = $loggedInUser['email'];
    $_SESSION['role'] = $loggedInUser['role'];
    $_SESSION['is_login'] = true;
    $_SESSION['login_time'] = time();
    $_SESSION['last_activity'] = time();

    $n = isset($_COOKIE['login_count'])
        ? (int)$_COOKIE['login_count'] + 1
        : 1;

    setcookie('login_count', $n, time() + 30 * 24 * 3600, '/');

    $userObj->tambahLogin($loggedInUser['id']);

    $_SESSION['login_count'] =
        $userObj->getLoginCount($loggedInUser['id']);

    header("Location: dashboard.php");
    exit;

} else {
    echo "Email atau password salah.";
    echo "<br><a href='login.php'>Kembali ke Login</a>";
}
?>