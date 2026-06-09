<?php
require_once __DIR__ . '/../bootstrap.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;


if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../index.php");
    exit();
}

$id    = (int)$_SESSION['usuario_id'];
$rol   = $_SESSION['rol'];
$tabla = ($rol === 'alumno') ? 'alumnos' : 'empresa';

$token  = bin2hex(random_bytes(32));
$expira = date("Y-m-d H:i:s", strtotime('+30 minutes'));

DB::query(
    "UPDATE $tabla SET token_password = ?, token_expira = ? WHERE id = ?",
    "ssi", $token, $expira, $id
);

$user = DB::fetchOne("SELECT correo FROM $tabla WHERE id = ?", "i", $id);

$link = $_ENV['APP_URL'] . "/pages/restablecer_password.php?token=$token&rol=$rol";

$mail = new PHPMailer(true);
try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = $_ENV['SMTP_USER'];
    $mail->Password   = $_ENV['SMTP_PASS'];
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    $mail->Port       = 465;
    $mail->setFrom($_ENV['SMTP_USER'], 'Seguridad SGPP');
    $mail->addAddress($user['correo']);
    $mail->isHTML(true);
    $mail->Subject = 'Enlace para cambiar tu contrasena';
    $mail->Body    = "
        <h2>Solicitud de cambio de contraseña</h2>
        <p>Has solicitado cambiar tu contraseña. Haz clic en el botón (expira en 30 minutos).</p>
        <a href='$link' style='background:#c89b42; color:#fff; padding:10px; text-decoration:none; border-radius:5px;'>Cambiar Contraseña</a>";

    $mail->send();
    $_SESSION['mensaje'] = "Se ha enviado un enlace seguro a tu correo.";
    header("Location: ...");
    exit();
} catch (Exception $e) {
    $_SESSION['mensaje'] = "Error al enviar el correo. Intenta más tarde.";
    header("Location: ...");
    exit();
}
?>
