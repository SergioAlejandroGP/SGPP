<?php
require_once __DIR__ . '/../bootstrap.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/../PHPMailer/Exception.php';
require __DIR__ . '/../PHPMailer/PHPMailer.php';
require __DIR__ . '/../PHPMailer/SMTP.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $correo = trim($_POST['correo'] ?? '');
    $tabla  = "";
    $rol    = "";

    $usuario = DB::fetchOne("SELECT id, estatus, nombre FROM alumnos WHERE correo = ?", "s", $correo);
    if ($usuario) {
        $tabla = "alumnos";
        $rol   = "alumno";
    } else {
        $usuario = DB::fetchOne("SELECT id, estatus, nombre FROM empresa WHERE correo = ?", "s", $correo);
        if ($usuario) {
            $tabla = "empresa";
            $rol   = "empresa";
        }
    }

    if ($tabla !== "") {
        if ($usuario['estatus'] == 1) {
            $_SESSION['mensaje'] = "Tu cuenta ya se encuentra activada. Puedes iniciar sesión directamente.";
            header("Location: ../index.php");
            exit();
        }

        $id          = $usuario['id'];
        $nombre      = $usuario['nombre'];
        $nuevo_token = bin2hex(random_bytes(16));

        DB::query(
            "UPDATE $tabla SET codigo_verificacion = ? WHERE id = ?",
            "si", $nuevo_token, $id
        );

        $link = $_ENV['APP_URL'] . "/backend/verificar_cuenta.php?token=$nuevo_token&rol=$rol";

        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = $_ENV['SMTP_USER'];
            $mail->Password   = $_ENV['SMTP_PASS'];
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            $mail->Port       = 465;
            $mail->setFrom($_ENV['SMTP_USER'], 'SGPP UMICH');
            $mail->addAddress($correo);
            $mail->isHTML(true);
            $mail->Subject = 'Nuevo enlace de activacion - SGPP';
            $mail->Body    = "
                <div style='font-family: Arial, sans-serif; border: 1px solid #c89b42; padding: 20px; border-radius: 10px; max-width: 500px; margin: 0 auto;'>
                    <h2 style='color: #3b0d18; text-align: center;'>Activa tu cuenta</h2>
                    <p>Hola $nombre,</p>
                    <p>Has solicitado un nuevo enlace para verificar tu cuenta en el SGPP.</p>
                    <div style='text-align: center; margin: 30px 0;'>
                        <a href='$link' style='background-color: #c89b42; color: white; padding: 12px 25px; text-decoration: none; border-radius: 5px; font-weight: bold; font-size: 16px;'>Activar mi cuenta</a>
                    </div>
                    <p style='font-size: 0.8rem; color: #888; text-align: center;'>Si el botón no funciona, copia y pega este enlace:<br><br>$link</p>
                </div>";

            $mail->send();
            $_SESSION['mensaje'] = "Se ha enviado un nuevo enlace de activación a tu correo.";
            header("Location: ../index.php");
            exit();
        } catch (Exception $e) {
            $_SESSION['mensaje'] = "Hubo un error al enviar el correo. Por favor intenta más tarde.";
            header("Location: ...");
            exit();
        }
    } else {
        $_SESSION['mensaje'] = "No se encontró ninguna cuenta registrada con ese correo.";
        header("Location: ...");
        exit();
    }
}
?>
