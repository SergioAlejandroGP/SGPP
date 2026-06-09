<?php
require_once __DIR__ . '/../bootstrap.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] !== 'alumno') {
    exit("Acceso denegado");
}

if (isset($_GET['id']) && isset($_GET['accion'])) {
    $id_solicitud = (int)$_GET['id'];
    $accion       = $_GET['accion'];
    $id_alumno    = (int)$_SESSION['usuario_id'];

    if ($accion === 'confirmar') {
        DB::query(
            "UPDATE solicitudes SET confirmacion_alumno = 1
             WHERE id_solicitud = ? AND id_alumno = ? AND estatus = 1",
            "ii", $id_solicitud, $id_alumno
        );
        $_SESSION['mensaje'] = "¡Felicidades! Has confirmado tu participación.";
        header("Location: ../pages/mis_postulaciones.php");
        exit();

    } elseif ($accion === 'declinar') {
        DB::iniciarTransaccion();
        try {
            DB::query(
                "UPDATE solicitudes SET confirmacion_alumno = 2
                 WHERE id_solicitud = ? AND id_alumno = ?",
                "ii", $id_solicitud, $id_alumno
            );

            $sol = DB::fetchOne(
                "SELECT id_oferta FROM solicitudes WHERE id_solicitud = ?",
                "i", $id_solicitud
            );

            if ($sol) {
                DB::query(
                    "UPDATE ofertas_practicas SET vacantes_disponibles = vacantes_disponibles + 1
                     WHERE id_oferta = ?",
                    "i", $sol['id_oferta']
                );
            }

            DB::confirmar();
            $_SESSION['mensaje'] = "Has declinado la oferta. El lugar ha sido liberado.";
            header("Location: ../pages/mis_postulaciones.php");
            exit();
            } catch (Exception $e) {
            DB::revertir();
            $_SESSION['mensaje'] = "Error al procesar tu solicitud.";
            header("Location: ...");
            exit();
        }

    } elseif ($accion === 'ocultar') {
        DB::query(
            "UPDATE solicitudes SET oculto_alumno = 1
             WHERE id_solicitud = ? AND id_alumno = ?",
            "ii", $id_solicitud, $id_alumno
        );
        header("Location: ../pages/mis_postulaciones.php");
    }
}
?>
