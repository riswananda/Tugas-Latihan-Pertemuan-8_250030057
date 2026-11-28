<?php

ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');
ini_set('session.cookie_httponly', '1');
ini_set('session.cookie_samesite', 'Lax');

ini_set(
    'session.cookie_secure',
    isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? '1' : '0'
);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$idleTimeout = 60;
$absoluteTimeout = 120;

$now = time();

if (isset($_SESSION['is_login'])) {

    if (
        !isset($_SESSION['login_time']) ||
        !isset($_SESSION['last_activity']) ||
        ($now - $_SESSION['last_activity'] > $idleTimeout) ||
        ($now - $_SESSION['login_time'] > $absoluteTimeout)
    ) {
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

        header("Location: login.php?timeout=1");
        exit;
    }

    $_SESSION['last_activity'] = $now;
}

?>