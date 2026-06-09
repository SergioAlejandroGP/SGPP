<?php
require_once __DIR__ . '/../bootstrap.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../index.php");
    exit();
}

$correo = trim($_POST['usuario'] ?? '');
$pass   = trim($_POST['pass']   ?? '');

if (empty($correo) || empty($pass)) {
    header("Location: ../index.php?error=incorrecto");
    exit();
}

$usuario = DB::fetchOne(
    "SELECT id_admin AS id, password, NULL AS estatus, NULL AS aprobado_admin, 'admin' AS rol
       FROM administradores WHERE correo = ?
     UNION
     SELECT id, password, estatus, aprobado_admin, 'empresa' AS rol
       FROM empresa WHERE correo = ?
     UNION
     SELECT id, password, estatus, 1 AS aprobado_admin, 'alumno' AS rol
       FROM alumnos WHERE correo = ?
     LIMIT 1",
    "sss", $correo, $correo, $correo
);

if (!$usuario || !password_verify($pass, $usuario['password'])) {
    header("Location: ../index.php?error=incorrecto");
    exit();
}

session_regenerate_id(true);

$rol = $usuario['rol'];

if ($rol === 'admin') {
    $_SESSION['usuario_id'] = $usuario['id'];
    $_SESSION['rol']        = $rol;
    header("Location: ../pages/inicioAdmin.php");
    exit();
}


if ($usuario['estatus'] != 1) {
    header("Location: ../index.php?error=inactivo");
    exit();
}

if ($rol === 'empresa' && $usuario['aprobado_admin'] == 0) {
    $_SESSION['mensaje'] = "Tu correo ha sido verificado, pero tu cuenta está en revisión por un administrador.";
    header("Location: ../index.php");
    exit();
}


$_SESSION['usuario_id'] = $usuario['id'];
$_SESSION['rol']        = $rol;

$destinos = [
    'admin'   => '../pages/inicioAdmin.php',
    'alumno'  => '../pages/inicioAlumno.php',
    'empresa' => '../pages/inicioEmpresa.php',
];

header("Location: " . $destinos[$rol]);
exit();
?>
