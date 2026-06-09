<?php
require_once __DIR__ . '/../bootstrap.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $token      = trim($_POST['token'] ?? '');
    $rol        = trim($_POST['rol']   ?? '');
    $nueva_pass = $_POST['nueva_pass'] ?? '';

    if (!in_array($rol, ['alumno', 'empresa'])) {
        $_SESSION['mensaje'] = "Solicitud inválida.";
        header("Location: ../index.php");
        exit();
    }

    if (strlen($nueva_pass) < 8) {
        $_SESSION['mensaje'] = "Error: La contraseña debe tener al menos 8 caracteres.";
        header("Location: ...");
        exit();
    }

    $tabla   = ($rol === 'alumno') ? 'alumnos' : 'empresa';
    $usuario = DB::fetchOne(
        "SELECT id FROM $tabla WHERE token_password = ? AND token_expira > NOW()",
        "s", $token
    );

    if ($usuario) {
        $id   = $usuario['id'];
        $hash = password_hash($nueva_pass, PASSWORD_DEFAULT);

        DB::query(
            "UPDATE $tabla SET password = ?, token_password = NULL, token_expira = NULL WHERE id = ?",
            "si", $hash, $id
        );
        
        $_SESSION['mensaje'] = "¡Tu contraseña ha sido restablecida exitosamente! Ya puedes iniciar sesión.";
        header("Location: ../index.php");
        exit();
    } else {
        $_SESSION['mensaje'] = "Sesión expirada. Por favor solicita un nuevo enlace de recuperación.";
        header("Location: ../index.php");
        exit();
    }
}
?>
