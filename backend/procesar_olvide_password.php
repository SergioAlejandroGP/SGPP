<?php
require_once __DIR__ . '/../bootstrap.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $correo = trim($_POST['correo'] ?? '');
    $tabla  = "";
    $rol    = "";

    $usuario = DB::fetchOne("SELECT id, nombre FROM alumnos WHERE correo = ?", "s", $correo);
    if ($usuario) {
        $tabla = "alumnos";
        $rol   = "alumno";
    } else {
        $usuario = DB::fetchOne("SELECT id, nombre FROM empresa WHERE correo = ?", "s", $correo);
        if ($usuario) {
            $tabla = "empresa";
            $rol   = "empresa";
        }
    }

    if ($tabla !== "") {
        $id     = $usuario['id'];
        $nombre = $usuario['nombre'];

        $token  = bin2hex(random_bytes(32));
        $expira = date("Y-m-d H:i:s", strtotime('+30 minutes'));

        DB::query(
            "UPDATE $tabla SET token_password = ?, token_expira = ? WHERE id = ?",
            "ssi", $token, $expira, $id
        );

        $link = $_ENV['APP_URL'] . "/pages/recuperar_password.php?token=$token&rol=$rol";

        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = $_ENV['SMTP_USER'];
            $mail->Password   = $_ENV['SMTP_PASS'];
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            $mail->Port       = 465;
            $mail->setFrom($_ENV['SMTP_USER'], 'Soporte SGPP');
            $mail->addAddress($correo);
            $mail->isHTML(true);
            $mail->Subject = 'Recuperacion de Contrasena - SGPP';
            $mail->Body    = "
                <div style='font-family: Arial, sans-serif; border: 1px solid #c89b42; padding: 20px; border-radius: 10px; max-width: 500px; margin: 0 auto;'>
                    <h2 style='color: #3b0d18; text-align: center;'>Recuperar Contraseña</h2>
                    <p>Hola $nombre,</p>
                    <p>Haz clic en el botón para crear una nueva contraseña (expira en 30 minutos).</p>
                    <div style='text-align: center; margin: 30px 0;'>
                        <a href='$link' style='background-color: #c89b42; color: white; padding: 12px 25px; text-decoration: none; border-radius: 5px; font-weight: bold;'>Crear Nueva Contraseña</a>
                    </div>
                    <p style='font-size: 0.8rem; color: #888;'>Si no fuiste tú, ignora este correo.</p>
                </div>";

            $mail->send();
        } catch (Exception $e) {
            // El mensaje es igual en ambos casos por seguridad
        }
    }

    // Mismo mensaje siempre (no revelar si el correo está registrado)
    $_SESSION['mensaje'] = "Si el correo está registrado, recibirás un enlace de recuperación en los próximos minutos";
    header("Location: ../index.php");
    exit();
}
?>
