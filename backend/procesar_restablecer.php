<?php
require_once __DIR__ . '/../bootstrap.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $token           = trim($_POST['token'] ?? '');
    $rol             = trim($_POST['rol']   ?? '');
    $pass_actual     = $_POST['pass_actual']  ?? '';
    $nueva_pass_plana = $_POST['nueva_pass'] ?? '';

    if (!in_array($rol, ['alumno', 'empresa'])) {
        echo "<script>alert('Solicitud inválida.'); window.location.href = '../index.php';</script>";
        exit();
    }

    $tabla   = ($rol === 'alumno') ? 'alumnos' : 'empresa';
    $usuario = DB::fetchOne(
        "SELECT id, password FROM $tabla WHERE token_password = ? AND token_expira > NOW()",
        "s", $token
    );

    if ($usuario) {
        if (!password_verify($pass_actual, $usuario['password'])) {
            $_SESSION['mensaje'] = "La contraseña actual es incorrecta.";
            header("Location: ...");
            exit();
        }

        $hash = password_hash($nueva_pass_plana, PASSWORD_DEFAULT);
        DB::query(
            "UPDATE $tabla SET password = ?, token_password = NULL, token_expira = NULL WHERE id = ?",
            "si", $hash, $usuario['id']
        );

        $_SESSION['mensaje'] = "Contraseña actualizada con éxito.";
        header("Location: ../index.php");
        exit();
    } else {
        $_SESSION['mensaje'] = "El enlace ha expirado o es inválido. Solicita uno nuevo.";
        header("Location: ../index.php");
        exit();
    }
}
?>
