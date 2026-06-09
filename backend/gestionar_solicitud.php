<?php
require_once __DIR__ . '/../bootstrap.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] !== 'empresa') {
    exit("Acceso denegado");
}

$id_solicitud = (int)($_GET['id'] ?? 0);
$accion       = $_GET['accion'] ?? '';
$id_empresa   = (int)$_SESSION['usuario_id'];

if ($accion === 'aceptar') {
    $datos = DB::fetchOne(
        "SELECT s.id_oferta, a.id AS id_alumno, a.correo, a.nombre AS nombre_alumno,
                e.nombre AS nombre_empresa, o.titulo_vacante
         FROM solicitudes s
         INNER JOIN alumnos a ON s.id_alumno = a.id
         INNER JOIN ofertas_practicas o ON s.id_oferta = o.id_oferta
         INNER JOIN empresa e ON o.id_empresa = e.id
         WHERE s.id_solicitud = ? AND o.id_empresa = ?",
        "ii", $id_solicitud, $id_empresa
    );

    if (!$datos) {
        die("No se encontró la solicitud.");
    }

    $id_oferta      = $datos['id_oferta'];
    $id_alumno      = $datos['id_alumno'];
    $correo_alumno  = $datos['correo'];
    $nombre_alumno  = $datos['nombre_alumno'];
    $nombre_empresa = $datos['nombre_empresa'];
    $vacante        = $datos['titulo_vacante'];

    DB::iniciarTransaccion();
    try {
        DB::query("UPDATE solicitudes SET estatus = 1 WHERE id_solicitud = ?", "i", $id_solicitud);
        DB::query(
            "UPDATE ofertas_practicas SET vacantes_disponibles = vacantes_disponibles - 1 WHERE id_oferta = ?",
            "i", $id_oferta
        );

        $token_acceso = bin2hex(random_bytes(32));
        DB::query("UPDATE alumnos SET token_acceso = ? WHERE id = ?", "si", $token_acceso, $id_alumno);

        DB::confirmar();
    } catch (Exception $e) {
        DB::revertir();
        die("Error al procesar la solicitud.");
    }

    $link = $_ENV['APP_URL'] . "/backend/acceso_rapido.php?token=$token_acceso";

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
        $mail->addAddress($correo_alumno, $nombre_alumno);
        $mail->isHTML(true);
        $mail->Subject = '¡Has sido aceptado para tus prácticas!';
        $mail->Body    = "
            <div style='font-family: Arial, sans-serif; border: 1px solid #c89b42; padding: 20px; border-radius: 10px; max-width: 500px; margin: 0 auto;'>
                <h2 style='color: #3b0d18; text-align: center;'>¡Buenas noticias, $nombre_alumno!</h2>
                <p>La empresa <b>$nombre_empresa</b> te ha aceptado para la vacante: <b>$vacante</b>.</p>
                <p>Confirma tu asistencia haciendo clic en el botón:</p>
                <div style='text-align: center; margin: 30px 0;'>
                    <a href='$link'
                       style='background-color: #c89b42; color: white; padding: 12px 25px; text-decoration: none; border-radius: 5px; font-weight: bold; font-size: 16px;'>
                       Ver mis postulaciones
                    </a>
                </div>
                <p style='font-size: 0.8rem; color: #888; text-align: center;'>Este enlace es de un solo uso y expirará una vez que lo abras.</p>
            </div>";

        $mail->send();
        $_SESSION['mensaje'] = "Alumno aceptado y notificado por correo.";
        header("Location: ../pages/solicitudes_empresa.php");
        exit();
    } catch (Exception $e) {
        $_SESSION['mensaje'] = "Alumno aceptado, pero no se pudo enviar el correo.";
        header("Location: ../pages/solicitudes_empresa.php");
        exit();
    }

} elseif ($accion === 'rechazar') {
    DB::query(
        "UPDATE solicitudes s
         INNER JOIN ofertas_practicas o ON s.id_oferta = o.id_oferta
         SET s.estatus = 2
         WHERE s.id_solicitud = ? AND o.id_empresa = ?",
        "ii", $id_solicitud, $id_empresa
    );
    $_SESSION['mensaje'] = "Solicitud rechazada.";
    header("Location: ../pages/solicitudes_empresa.php");
    exit();
}
?>
