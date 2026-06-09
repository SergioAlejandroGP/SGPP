<?php
require_once '../bootstrap.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] !== 'alumno') {
    header("Location: ../index.php");
    exit();
}

$id_alumno = (int) $_SESSION['usuario_id'];
$alumno    = DB::fetchOne("SELECT * FROM alumnos WHERE id = ?", "i", $id_alumno);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Perfil - Alumno SGPP</title>
    <link rel="stylesheet" href="../css/perfilAlumno.css">
</head>
<body>
    
    <nav class="navbar">
        <div class="nav-izquierda">
            <a href="inicioAlumno.php" class="btn-volver">
                <ion-icon name="arrow-back-outline"></ion-icon> Volver al Inicio
            </a>
        </div>
        <div class="nav-derecha">
            <h2>SGPP</h2>
        </div>
    </nav>

    <main>
        <section class="panel-perfil">
            <div class="icono-perfil">
                <ion-icon name="school"></ion-icon>
            </div>
            <h1>Mi Perfil Universitario</h1>
            <p class="subtitulo">Mantén tu información actualizada para tus postulaciones.</p>

            <form action="../backend/actualizar_perfil_alumno.php" method="POST" enctype="multipart/form-data" class="grid-form">

                <h3 class="separador">Identidad Universitaria (No editables)</h3>

                <div class="inputbox readonly">
                    <input type="text" value="<?php echo htmlspecialchars($alumno['nombre']); ?>" readonly>
                    <label class="fija">Nombre(s)</label>
                </div>

                <div class="inputbox readonly">
                    <input type="text" value="<?php echo htmlspecialchars($alumno['ape_pat'] . ' ' . $alumno['ape_mat']); ?>" readonly>
                    <label class="fija">Apellidos</label>
                </div>

                <div class="inputbox readonly">
                    <input type="text" value="<?php echo htmlspecialchars($alumno['matricula']); ?>" readonly>
                    <label class="fija">Matrícula</label>
                </div>

                <div class="inputbox readonly">
                    <input type="email" value="<?php echo htmlspecialchars($alumno['correo']); ?>" readonly>
                    <label class="fija">Correo Institucional</label>
                </div>

                <h3 class="separador">Datos de Contacto y Academia (Editable)</h3>

                <div class="inputbox textarea-box" style="border-bottom: none; text-align: center;">
                    <label style="position: static; color: #c89b42; display: block; margin-bottom: 10px;">Foto de Perfil Actual</label>
                    <?php if (!empty($alumno['foto_alumno'])): ?>
                        <img src="../<?php echo htmlspecialchars($alumno['foto_alumno']); ?>" style="width: 120px; height: 120px; border-radius: 50%; object-fit: cover; border: 3px solid #c89b42; margin-bottom: 10px;">
                    <?php else: ?>
                        <ion-icon name="person-circle-outline" style="font-size: 80px; color: #ccc;"></ion-icon>
                    <?php endif; ?>
                    <input type="file" name="nueva_foto" accept="image/*" style="background: rgba(255,255,255,0.1); padding: 10px; border-radius: 5px; width: 100%;">
                </div>

                <div class="inputbox">
                    <input type="text" name="telefono" value="<?php echo htmlspecialchars($alumno['telefono']); ?>" required>
                    <label class="fija">Teléfono Celular</label>
                </div>

                <div class="inputbox">
                    <input type="text" name="facultad" value="<?php echo htmlspecialchars($alumno['facultad']); ?>" required>
                    <label class="fija">Facultad (Ej. FIE, FCCA)</label>
                </div>

                <div class="inputbox textarea-box">
                    <input type="text" name="carrera" value="<?php echo htmlspecialchars($alumno['carrera']); ?>" required>
                    <label class="fija">Carrera o Licenciatura</label>
                </div>

                <h3 class="separador">Documentos Profesionales</h3>

                <div class="inputbox textarea-box" style="border-bottom: none; text-align: left; background: rgba(0,0,0,0.2); padding: 15px; border-radius: 8px;">
                    <label style="position: static; color: #c89b42; display: block; margin-bottom: 10px;">Currículum Actual (PDF)</label>
                    <?php if (!empty($alumno['cv_alumno'])): ?>
                        <p style="margin-bottom: 10px;">
                            <!-- ✅ CORRECCIÓN: Enrutado por descargar/archivo.php en vez de enlace directo -->
                            <a href="../descargar/archivo.php?archivo=<?php echo urlencode($alumno['cv_alumno']); ?>" target="_blank" style="color: #51cf66; text-decoration: none; font-weight: bold; display: flex; align-items: center; gap: 5px;">
                                <ion-icon name="document-text-outline"></ion-icon> Ver mi CV actual
                            </a>
                        </p>
                    <?php else: ?>
                        <p style="color: #ff4d4d; font-size: 0.9rem; margin-bottom: 10px;"><ion-icon name="warning-outline"></ion-icon> Aún no has subido tu currículum.</p>
                    <?php endif; ?>
                    <label style="position: static; color: #ccc; font-size: 0.85rem; display: block; margin-top: 15px;">Subir o actualizar CV (Solo PDF):</label>
                    <input type="file" name="nuevo_cv" accept=".pdf, application/pdf" style="margin-top: 5px; width: 100%;">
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
