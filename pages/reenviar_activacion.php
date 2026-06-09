<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reenviar Activación - SGPP</title>
    <link rel="stylesheet" href="../css/registro.css"> </head>
<body>
    <section>
        <div class="form-box" style="max-width: 400px; margin: 50px auto; background: rgba(18, 36, 51, 0.9); padding: 40px; border-radius: 15px; border: 1px solid rgba(200, 155, 66, 0.5);">
            <div style="text-align: center; margin-bottom: 20px;">
                <h2 style="color: #c89b42;">Reenviar Activación</h2>
                <p style="color: #ccc; font-size: 0.9rem; margin-top: 10px;">Ingresa el correo con el que te registraste y te enviaremos un nuevo enlace.</p>
            </div>

            <form action="../backend/procesar_reenvio_activacion.php" method="POST">
                <div class="inputbox" style="margin-bottom: 25px;">
                    <ion-icon name="mail-outline" style="color: #c89b42; position: absolute; right: 10px; top: 15px; font-size: 1.2rem;"></ion-icon>
                    <input type="email" name="correo" required style="width: 100%; padding: 10px; background: transparent; border: none; border-bottom: 2px solid #c89b42; color: #fff; outline: none;">
                    <label style="position: absolute; top: -15px; left: 0; color: #c89b42; font-size: 0.85rem;">Correo Electrónico</label>
                </div>

                <button type="submit" style="width: 100%; background: #c89b42; color: #3b0d18; border: none; padding: 12px; border-radius: 5px; font-weight: bold; cursor: pointer; transition: 0.3s;">
                    Enviar Enlace
                </button>
            </form>
            
            <div style="text-align: center; margin-top: 20px;">
                <a href="../index.php" style="color: #ccc; text-decoration: none; font-size: 0.9rem;"><ion-icon name="arrow-back-outline"></ion-icon> Volver al inicio</a>
            </div>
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
    
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>
</html>