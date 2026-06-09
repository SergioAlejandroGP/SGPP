<?php
// ✅ CORRECCIÓN: Se reemplazó session_start() directo por bootstrap.php.
// Antes, las cookies de sesión seguras (httponly, secure, samesite, lifetime)
// configuradas en bootstrap NO aplicaban en esta página —el punto de entrada
// principal del sistema— dejándola sin protección de sesión.
require_once './bootstrap.php';

// Si ya hay una sesión activa, lo mandamos a su panel correspondiente
if (isset($_SESSION['usuario_id']) && isset($_SESSION['rol'])) {
    if ($_SESSION['rol'] === 'alumno') {
        header("Location: pages/inicioAlumno.php");
        exit();
    } else if ($_SESSION['rol'] === 'empresa') {
        header("Location: pages/inicioEmpresa.php");
        exit();
    } else if ($_SESSION['rol'] === 'admin') {
        header("Location: pages/inicioAdmin.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SGPP</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fontdiner+Swanky&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="./css/index.css">
    <link rel="icon" href="assets/umich.jpg" type="image/png">
    <link href="https://fonts.googleapis.com/css2?family=Cabin+Sketch:wght@400;700&display=swap" rel="stylesheet">
</head>
<body>
    <section>
        <form id="formLogin" action="./backend/login.php" method="POST">
            <div id="imagen"></div>
    <!-- <h1 class="efecto-boceto">SGPP</h1> -->
    <h3>UMSNH</h3>
    <p id="mensajeError" class="mensaje-error" style="display: none;"></p>

    <div class="inputbox" id="cajaUsuario">
        <ion-icon name="mail-outline"></ion-icon>
        <input type="text" id="usuario" name="usuario" required>
        <label for="usuario">Usuario</label>
    </div>

    <div class="inputbox" id="cajaPass">
        <ion-icon name="lock-closed-outline"></ion-icon>
        <input type="password" id="pass" name="pass" required>
        <label for="pass">Contraseña</label>
    </div>

    <div class="forget">
        <label for="verPass"><input type="checkbox" id="verPass"> Mostrar</label>
    </div>

    <button type="submit">Iniciar Sesión</button>

    <div class="register" style="margin-top: 15px;">
        <p><a href="pages/olvide_password.php">¿Olvidaste tu contraseña?</a></p>
    </div>

    <div class="register">
        <p>¿No tienes una cuenta? <a href="registro.php">Crear</a></p>
    </div>

    <div class="register" style="margin-top: 15px;">
        <p><a href="pages/reenviar_activacion.php">¿No recibiste el correo de activación?</a></p>
    </div>

    <div class="register" style="margin-top: 15px;">
        <p><a href="inicio_publico.php">Iniciar Sesión Sin Cuenta</a></p>
    </div>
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
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <script src="./js/index.js"></script>
</body>
</html>
