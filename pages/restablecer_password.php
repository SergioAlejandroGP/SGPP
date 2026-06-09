<?php
require_once '../bootstrap.php';

$token = trim($_GET['token'] ?? '');
$rol   = trim($_GET['rol']   ?? '');

if (!in_array($rol, ['alumno', 'empresa'])) {
    die("Acceso denegado.");
}

$tabla   = ($rol === 'alumno') ? 'alumnos' : 'empresa';
$usuario = DB::fetchOne(
    "SELECT id FROM $tabla WHERE token_password = ? AND token_expira > NOW()",
    "s", $token
);

if (!$usuario) {
    die("El enlace es inválido o ha expirado. Por favor solicita uno nuevo.");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Nueva Contraseña - SGPP</title>
    <link rel="stylesheet" href="../css/registro.css">
    <link rel="icon" href="../assets/umich.jpg" type="image/png">
</head>
<body>
    <section>
        <form action="../backend/procesar_restablecer.php" method="POST">
            <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
            <input type="hidden" name="rol"   value="<?php echo htmlspecialchars($rol); ?>">

            <h1>Cambiar Contraseña</h1>

            <div class="inputbox">
                <input type="password" name="pass_actual" required>
                <label>Contraseña Actual</label>
            </div>
            <div class="inputbox" style="border-bottom: 2px solid #c89b42;">
                <input type="password" name="nueva_pass" required>
                <label>Nueva Contraseña</label>
            </div>
            <button type="submit">Actualizar Contraseña</button>
        </form>
    </section>
    <?php $msg = obtenerMensajeFlash(); ?>
    <?php if ($msg): ?>
    <div class="toast" id="toast">
        <span class="toast-icono">✓</span>
        <?= htmlspecialchars($msg) ?>
        <button class="toast-cerrar" onclick="cerrarToast()">✕</button>
    </div>
    <script>
        // Cierra al hacer clic en el fondo oscuro
        document.addEventListener('click', function(e) {
            const toast = document.getElementById('toast');
            if (e.target === document.body || !toast.contains(e.target)) {
                cerrarToast();
            }
        });
        // Se cierra solo después de 4 segundos
        setTimeout(cerrarToast, 4000);

        function cerrarToast() {
            const toast = document.getElementById('toast');
            toast.classList.add('toast-salir');
            setTimeout(() => toast.remove(), 400);
        }
    </script>
    <?php endif; ?>
</body>
</html>
