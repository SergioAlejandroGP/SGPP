<?php
require_once __DIR__ . '/../bootstrap.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] !== 'empresa') {
    header("Location: ../index.php");
    exit();
}

if (isset($_GET['id'])) {
    $id_oferta  = (int)$_GET['id'];
    $id_empresa = (int)$_SESSION['usuario_id'];

    DB::query(
        "UPDATE ofertas_practicas SET estatus_oferta = 0
         WHERE id_oferta = ? AND id_empresa = ?",
        "ii", $id_oferta, $id_empresa
    );
    $_SESSION['mensaje'] = "La oferta ha sido dada de baja exitosamente.";
    header("Location: ../pages/mis_ofertas.php");
    exit();
} else {
    header("Location: ../pages/mis_ofertas.php");
}
?>
