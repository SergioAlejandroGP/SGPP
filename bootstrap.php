<?php
require_once __DIR__ . '/vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

require_once __DIR__ . '/config/DB.php';

if (session_status() === PHP_SESSION_NONE) {
    $esHttps = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on';

    session_set_cookie_params([
        'lifetime' => 60 * 60 * 24 * 7,
        'path'     => '/',
        'secure'   => $esHttps,   
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function obtenerMensajeFlash() {
    if (isset($_SESSION['mensaje'])) {
        $msg = $_SESSION['mensaje'];
        unset($_SESSION['mensaje']);
        return $msg;
    }
    return null;
}
?>