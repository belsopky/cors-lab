<?php
require_once 'config.php';

if (session_status() === PHP_SESSION_NONE)
    session_start();

foreach (['.markers', '.uploads'] as $sub) {
    $dir = __DIR__ . '/' . $sub;

    if (is_dir($dir)) {
        $files = glob($dir . '/*');

        foreach ($files as $f)
            @unlink($f);
    }
}

@unlink(__DIR__ . '/db.sqlite');

$_SESSION = [];


if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();

    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

session_destroy();

header('Location: index.php?reset=1');
exit;








