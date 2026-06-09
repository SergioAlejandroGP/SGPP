<?php
require_once __DIR__ . '/../bootstrap.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $codigo_ingresado = trim($_POST['codigo'] ?? '');
    $nueva_pass       = $_POST['nueva_pass'] ?? '';
    $correo           = $_SESSION['correo_recuperacion'] ?? '';
    $tabla            = $_SESSION['tabla_recuperacion'] ?? '';

    if (empty($correo) || empty($tabla) || !in_array($tabla, ['alumnos', 'empresa'])) {
        $_SESSION['mensaje'] = "Sesión inválida.";
        header("Location: ../index.php");
        exit();
    }

    if (strlen($nueva_pass) < 8) {
        $_SESSION['mensaje'] = "Error: La contraseña debe tener al menos 8 caracteres.";
        header("Location: ...");
        exit();
    }

    $usuario = DB::fetchOne(
        "SELECT id FROM $tabla WHERE correo = ? AND codigo_recuperacion = ?",
        "ss", $correo, $codigo_ingresado
    );

    if ($usuario) {
        $hash = password_hash($nueva_pass, PASSWORD_DEFAULT);

        DB::query(
            "UPDATE $tabla SET password = ?, codigo_recuperacion = NULL WHERE correo = ?",
            "ss", $hash, $correo
        );

        session_destroy();
        $_SESSION['mensaje'] = "¡Contraseña actualizada con éxito!";
        header("Location: ../index.php");
        exit();
    } else {
        $_SESSION['mensaje'] = "El código es incorrecto.";
        header("Location: ...");
        exit();
    }
}
?>
