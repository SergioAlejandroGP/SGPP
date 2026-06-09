<?php
require_once __DIR__ . '/../bootstrap.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] !== 'empresa') {
    exit("Acceso denegado");
}

if (isset($_GET['id'])) {
    $id_solicitud = (int)$_GET['id'];
    $id_empresa   = (int)$_SESSION['usuario_id'];

    DB::query(
        "UPDATE solicitudes s
         INNER JOIN ofertas_practicas o ON s.id_oferta = o.id_oferta
         SET s.oculto_empresa = 1
         WHERE s.id_solicitud = ? AND o.id_empresa = ?",
        "ii", $id_solicitud, $id_empresa
    );
}

header("Location: ../pages/alumnos_confirmados.php");
exit();
?>
