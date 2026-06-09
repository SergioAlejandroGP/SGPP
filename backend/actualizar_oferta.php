<?php
require_once __DIR__ . '/../bootstrap.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] !== 'empresa') {
    exit("Acceso denegado");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id_empresa  = (int)$_SESSION['usuario_id'];
    $id_oferta   = (int)$_POST['id_oferta'];
    $titulo      = trim($_POST['titulo_vacante']);
    $vacantes    = (int)$_POST['vacantes_disponibles'];
    $descripcion = trim($_POST['descripcion_completa']);

    DB::query(
        "UPDATE ofertas_practicas
         SET titulo_vacante = ?, vacantes_disponibles = ?, descripcion_completa = ?
         WHERE id_oferta = ? AND id_empresa = ?",
        "sisii", $titulo, $vacantes, $descripcion, $id_oferta, $id_empresa
    );
    $_SESSION['mensaje'] = "La vacante ha sido actualizada.";
    header("Location: ../pages/mis_ofertas.php");
    exit();
}
?>
