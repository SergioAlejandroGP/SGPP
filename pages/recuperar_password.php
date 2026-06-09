<?php
require_once '../bootstrap.php';

if (!isset($_GET['token']) || !isset($_GET['rol'])) {
    die("Acceso denegado.");
}

$token = trim($_GET['token']);
$rol   = trim($_GET['rol']);

if (!in_array($rol, ['alumno', 'empresa'])) {
    die("Acceso denegado.");
}

$tabla   = ($rol === 'alumno') ? 'alumnos' : 'empresa';
$usuario = DB::fetchOne(
    "SELECT id FROM $tabla WHERE token_password = ? AND token_expira > NOW()",
    "s", $token
);

if (!$usuario) {
    die("<h2 style='text-align:center; margin-top:50px; font-family:sans-serif;'>El enlace es inválido o ha expirado. Por favor solicita uno nuevo desde la página principal.</h2>");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nueva Contraseña - SGPP</title>
    <link rel="stylesheet" href="../css/registro.css">
</head>
<body>
    <section>
        <div class="form-box" style="max-width: 400px; margin: 50px auto; background: rgba(18, 36, 51, 0.9); padding: 40px; border-radius: 15px; border: 1px solid #c89b42;">
            <h2 style="color: #c89b42; text-align: center; margin-bottom: 20px;">Crea tu Nueva Contraseña</h2>

            <form action="../backend/procesar_recuperacion.php" method="POST">
                <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
                <input type="hidden" name="rol"   value="<?php echo htmlspecialchars($rol); ?>">

                <div class="inputbox" style="margin-bottom: 25px;">
                    <input type="password" name="nueva_pass" required style="width: 100%; padding: 10px; background: transparent; border: none; border-bottom: 2px solid #c89b42; color: #fff; outline: none;">
                    <label style="position: absolute; top: -15px; left: 0; color: #c89b42; font-size: 0.85rem;">Nueva Contraseña</label>
                </div>

                <button type="submit" style="width: 100%; background: #c89b42; color: #3b0d18; border: none; padding: 12px; border-radius: 5px; font-weight: bold; cursor: pointer;">
                    Guardar Contraseña y Entrar
                </button>
            </form>
        </div>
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
