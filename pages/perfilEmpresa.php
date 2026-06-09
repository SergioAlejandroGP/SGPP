<?php
require_once '../bootstrap.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] !== 'empresa') {
    header("Location: ../index.php");
    exit();
}

$id_empresa = (int) $_SESSION['usuario_id'];
$empresa    = DB::fetchOne("SELECT * FROM empresa WHERE id = ?", "i", $id_empresa);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Perfil - Empresa SGPP</title>
    <link rel="stylesheet" href="../css/perfilEmpresa.css">
</head>
<body>

    <nav class="navbar">
        <div class="nav-izquierda">
            <a href="inicioEmpresa.php" class="btn-volver">
                <ion-icon name="arrow-back-outline"></ion-icon> Volver al Panel
            </a>
        </div>
        <div class="nav-derecha">
            <h2>SGPP</h2>
        </div>
    </nav>

    <main>
        <section class="panel-perfil">
            <div class="icono-perfil">
                <ion-icon name="business"></ion-icon>
            </div>
            <h1>Perfil Corporativo</h1>
            <p class="subtitulo">Visualiza y actualiza la información de tu empresa.</p>

            <form action="../backend/actualizar_perfil_empresa.php" method="POST" enctype="multipart/form-data" class="grid-form">

                <h3 class="separador">Datos de Registro (No editables)</h3>

                <div class="inputbox readonly">
                    <input type="text" value="<?php echo htmlspecialchars($empresa['nombre']); ?>" readonly>
                    <label class="fija">Nombre Comercial</label>
                </div>

                <div class="inputbox readonly">
                    <input type="text" value="<?php echo htmlspecialchars($empresa['razon_social']); ?>" readonly>
                    <label class="fija">Razón Social</label>
                </div>

                <div class="inputbox readonly">
                    <input type="text" value="<?php echo htmlspecialchars($empresa['rfc']); ?>" readonly>
                    <label class="fija">RFC</label>
                </div>

                <div class="inputbox readonly">
                    <input type="email" value="<?php echo htmlspecialchars($empresa['correo']); ?>" readonly>
                    <label class="fija">Correo Electrónico</label>
                </div>

                <h3 class="separador">Información de Contacto (Editable)</h3>

                <div class="inputbox textarea-box" style="border-bottom: none; text-align: center;">
                    <label style="position: static; color: #c89b42; display: block; margin-bottom: 10px;">Logo Actual</label>
                    <?php if (!empty($empresa['logo_empresa'])): ?>
                        <img src="../<?php echo htmlspecialchars($empresa['logo_empresa']); ?>" style="max-width: 150px; height: auto; border: 2px solid #c89b42; padding: 5px; background: white;">
                    <?php endif; ?>
                    <input type="file" name="nuevo_logo" accept="image/*" style="margin-top: 10px;">
                </div>

                <div class="inputbox">
                    <input type="text" name="telefono" value="<?php echo htmlspecialchars($empresa['telefono']); ?>" required>
                    <label class="fija">Teléfono de Contacto</label>
                </div>

                <div class="inputbox">
                    <input type="text" name="sector" value="<?php echo htmlspecialchars($empresa['sector']); ?>" required>
                    <label class="fija">Sector (Ej. Tecnología, Salud...)</label>
                </div>

                <div class="inputbox textarea-box">
                    <input type="text" name="ubicacion" value="<?php echo htmlspecialchars($empresa['ubicacion']); ?>" required>
                    <label class="fija">Ubicación / Dirección Física</label>
                </div>

                <h3 class="separador">Seguridad de la Cuenta</h3>

                <div class="inputbox textarea-box" style="border-bottom: none; text-align: center; background: rgba(0,0,0,0.2); padding: 20px; border-radius: 10px;">
                    <p style="margin-bottom: 15px; font-size: 0.9rem; color: #ccc;">
                        Por tu seguridad, para cambiar la contraseña te enviaremos un enlace de verificación a tu correo institucional.
                    </p>
                    <a href="../backend/solicitar_cambio_pass.php" class="btn-guardar" style="background: #5c1527; color: #fff; text-decoration: none; display: inline-flex; align-items: center; gap: 10px; padding: 10px 20px;">
                        <ion-icon name="mail-unread-outline"></ion-icon> Solicitar Cambio de Contraseña
                    </a>
                </div>

                <button type="submit" class="btn-guardar">
                    <ion-icon name="save-outline"></ion-icon> Guardar Cambios
                </button>
            </form>
        </section>
    </main>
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
</body>
</html>
