<?php
require_once __DIR__ . '/../bootstrap.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] !== 'alumno') {
    exit("Acceso denegado");
}

if (isset($_GET['id'])) {
    $id_solicitud = (int)$_GET['id'];
    $id_alumno    = (int)$_SESSION['usuario_id'];

    DB::query(
        "UPDATE solicitudes SET confirmacion_alumno = 1
         WHERE id_solicitud = ? AND id_alumno = ? AND estatus = 1",
        "ii", $id_solicitud, $id_alumno
    );
    $_SESSION['mensaje'] = "¡Felicidades! Has confirmado tu participación. La empresa ha sido notificada.";
    header("Location: ../pages/mis_postulaciones.php");
    exit();
}
?>
