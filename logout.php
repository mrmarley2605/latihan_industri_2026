<?php
session_start();

/* KOSONGKAN SESSION */
$_SESSION = [];

/* BUANG COOKIE SESSION */
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

/* DESTROY */
session_destroy();

/* REDIRECT */
header("Location: login.php");
exit();
?>