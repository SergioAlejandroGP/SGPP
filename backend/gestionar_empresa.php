<?php
require_once __DIR__ . '/../bootstrap.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// 1. Validar sesión y rol de administrador
if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] !== 'admin') {
    exit("Acceso denegado");
}

// ✅ 2. VALIDACIÓN DE SEGURIDAD CSRF Y MÉTODO POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Acceso denegado. Método no permitido. Utiliza los botones del formulario.");
}

if (empty($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    die("Error: Validación de seguridad CSRF fallida. Intenta recargar la página.");
}

// 3. Recibir parámetros por POST (en lugar de GET)
if (isset($_POST['id']) && isset($_POST['accion'])) {
    $id_empresa = (int)$_POST['id'];
    $accion     = $_POST['accion'];

    // 4. Obtener datos de la empresa para correos y borrado de archivos
    $empresa = DB::fetchOne(
        "SELECT nombre, correo, acta_cons, logo_empresa FROM empresa WHERE id = ?",
        "i", $id_empresa
    );

    if (!$empresa) {
        die("La empresa no existe.");
    }

    $correo_destino = $empresa['correo'];
    $nombre_empresa = $empresa['nombre'];

    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = $_ENV['SMTP_USER'];
        $mail->Password   = $_ENV['SMTP_PASS'];
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port       = 465;
        $mail->setFrom($_ENV['SMTP_USER'], 'Coordinacion SGPP');
        $mail->addAddress($correo_destino);
        $mail->isHTML(true);

        if ($accion === 'aprobar') {
            // Aprobar empresa
            DB::query("UPDATE empresa SET aprobado_admin = 1 WHERE id = ?", "i", $id_empresa);

            $mail->Subject = 'Tu cuenta de empresa ha sido aprobada - SGPP';
            $mail->Body    = "
                <div style='font-family: Arial, sans-serif; border: 1px solid #c89b42; padding: 20px; border-radius: 10px;'>
                    <h2 style='color: #3b0d18;'>¡Felicidades $nombre_empresa!</h2>
                    <p>Hemos revisado tu documentación y tu cuenta ha sido <b>aprobada</b>.</p>
                    <p>Ya puedes iniciar sesión en el SGPP y comenzar a publicar ofertas de prácticas profesionales.</p>
                </div>";
            $mail->send();
            $_SESSION['mensaje'] = "La empresa ha sido aprobada.";
            header("Location: ../pages/inicioAdmin.php");
            exit();

        } elseif ($accion === 'rechazar') {
            // Eliminar archivos físicos (Acta y Logo) si existen
            if (!empty($empresa['acta_cons']) && file_exists(__DIR__ . '/../' . $empresa['acta_cons'])) {
                unlink(__DIR__ . '/../' . $empresa['acta_cons']);
            }
            if (!empty($empresa['logo_empresa']) && file_exists(__DIR__ . '/../' . $empresa['logo_empresa'])) {
                unlink(__DIR__ . '/../' . $empresa['logo_empresa']);
            }

            // Eliminar registro de la base de datos
            DB::query("DELETE FROM empresa WHERE id = ?", "i", $id_empresa);

            $mail->Subject = 'Aviso sobre tu registro en SGPP';
            $mail->Body    = "
                <div style='font-family: Arial, sans-serif; border: 1px solid #ff4d4d; padding: 20px; border-radius: 10px;'>
                    <h2 style='color: #c92a2a;'>Aviso importante para $nombre_empresa</h2>
                    <p>Hemos revisado la documentación que enviaste durante tu registro.</p>
                    <p>Lamentablemente, <b>no cumples con los criterios necesarios o la documentación es inválida</b>, por lo cual no pudimos concluir tu registro y tu cuenta ha sido eliminada por seguridad.</p>
                    <p>Si consideras que esto es un error, por favor comunícate directamente con la coordinación de la facultad o intenta registrarte nuevamente con la documentación correcta.</p>
                </div>";
            $mail->send();
            
            $_SESSION['mensaje'] = "La empresa ha sido eliminada y notificada.";
            header("Location: ../pages/inicioAdmin.php");
            exit();
        }

    } catch (Exception $e) {
        $_SESSION['mensaje'] = "Acción realizada, pero hubo un error al enviar el correo al destinatario.";
        header("Location: ../pages/inicioAdmin.php");
        exit();
    }
} else {
    // Si no vienen los parámetros necesarios, regresamos al panel
    header("Location: ../pages/inicioAdmin.php");
    exit();
}
?>