<?php
require_once __DIR__ . '/../bootstrap.php';

$token = trim($_GET['token'] ?? '');

if (empty($token)) {
    header('Location: ../index.php');
    exit();
}

// Buscar alumno con ese token usando prepared statement
$alumno = DB::fetchOne(
    "SELECT id, nombre FROM alumnos WHERE token_acceso = ?",
    "s", $token
);

if ($alumno) {
    // Regenerar ID de sesión antes de escribir datos sensibles
    // para evitar Session Fixation
    session_regenerate_id(true);

    // Iniciar sesión automáticamente
    $_SESSION['usuario_id'] = $alumno['id'];
    $_SESSION['nombre']     = $alumno['nombre'];
    $_SESSION['rol']        = 'alumno';

    // Invalidar el token para que no se pueda reusar
    DB::query("UPDATE alumnos SET token_acceso = NULL WHERE id = ?", "i", $alumno['id']);

    header('Location: ../pages/mis_postulaciones.php');
    exit();
} else {
    $_SESSION['mensaje'] = "El enlace ha expirado o no es válido.";
    header("Location: ../index.php");
    exit();
}
?>
