//detalle_oferta
<?php
require_once '../bootstrap.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] !== 'alumno') {
    header("Location: ../index.php");
    exit();
}

if (empty($_GET['id'])) {
    header("Location: inicioAlumno.php");
    exit();
}

$id_oferta = (int) $_GET['id'];

$oferta = DB::fetchOne(
    "SELECT o.*, e.nombre AS nombre_empresa, e.ubicacion, e.correo, e.telefono, e.logo_empresa
     FROM ofertas_practicas o
     INNER JOIN empresa e ON o.id_empresa = e.id
     WHERE o.id_oferta = ? AND o.estatus_oferta = 1",
    "i", $id_oferta
);

if (!$oferta) {
    echo "<script>alert('Esta vacante ya no está disponible.'); window.location.href='inicioAlumno.php';</script>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalles de Vacante - SGPP</title>
    <link rel="stylesheet" href="../css/detalle_oferta.css">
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
        <header class="header-vacante">
            <div class="icono-empresa">
                <?php if (!empty($oferta['logo_empresa'])): ?>
                    <img src="../<?php echo htmlspecialchars($oferta['logo_empresa']); ?>" alt="Logo Empresa" style="width: 100%; height: 100%; object-fit: contain; padding: 5px;">
                <?php else: ?>
                    <ion-icon name="business"></ion-icon>
                <?php endif; ?>
            </div>
            <div class="titulos">
                <h1><?php echo htmlspecialchars($oferta['titulo_vacante']); ?></h1>
                <p class="empresa-nombre"> Ver Reputación de la Empresa:
                <!-- Enlace al nuevo perfil de la empresa -->
                <a href="perfil_empresa_publico.php?id=<?php echo $oferta['id_empresa']; ?>" style="color: #c89b42; text-decoration: underline; font-weight: bold;">
                    <?php echo htmlspecialchars($oferta['nombre_empresa']); ?>
                </a> 
    -               <span style="color: #ccc;"><ion-icon name="location-outline"></ion-icon> <?php echo htmlspecialchars($oferta['ubicacion']); ?></span>
                </p>            
            </div>
        </header>

        <section class="grid-detalle">
            <div class="columna-principal panel-cristal">

                <?php if (!empty($oferta['ruta_imagen_promocional'])): ?>
                    <img src="../<?php echo htmlspecialchars($oferta['ruta_imagen_promocional']); ?>" alt="Imagen de la vacante" class="img-promocional">
                <?php endif; ?>

                <h2>Acerca de esta vacante</h2>
                <p class="texto-largo"><?php echo nl2br(htmlspecialchars($oferta['descripcion_completa'])); ?></p>

                <hr>

                <h2>Requisitos Adicionales</h2>
                <?php if (!empty($oferta['requisitos_extra'])): ?>
                    <p class="texto-largo"><?php echo nl2br(htmlspecialchars($oferta['requisitos_extra'])); ?></p>
                <?php else: ?>
                    <p class="texto-largo">No se especificaron requisitos adicionales.</p>
                <?php endif; ?>
            </div>

            <div class="columna-lateral panel-cristal">
                <h3>Resumen</h3>
                <ul class="lista-resumen">
                    <li>
                        <ion-icon name="bookmark-outline"></ion-icon>
                        <div><strong>Área / Departamento:</strong><br><?php echo htmlspecialchars($oferta['area_asignada']); ?></div>
                    </li>
                    <li>
                        <ion-icon name="school-outline"></ion-icon>
                        <div><strong>Facultad Solicitada:</strong><br><?php echo htmlspecialchars($oferta['facultad_requerida']); ?></div>
                    </li>
                    <li>
                        <ion-icon name="time-outline"></ion-icon>
                        <div><strong>Horario:</strong><br><?php echo htmlspecialchars($oferta['horario']); ?></div>
                    </li>
                    <li>
                        <ion-icon name="laptop-outline"></ion-icon>
                        <div><strong>Modalidad:</strong><br><?php echo htmlspecialchars($oferta['modalidad']); ?></div>
                    </li>
                    <?php if (!empty($oferta['apoyo_economico'])): ?>
                    <li>
                        <ion-icon name="cash-outline" style="color:#51cf66;"></ion-icon>
                        <div><strong>Apoyo Económico:</strong><br><span style="color:#51cf66; font-weight:bold;"><?php echo htmlspecialchars($oferta['apoyo_economico']); ?></span></div>
                    </li>
                    <?php endif; ?>
                    <li>
                        <ion-icon name="people-outline"></ion-icon>
                        <div><strong>Lugares disponibles:</strong><br><?php echo htmlspecialchars($oferta['vacantes_disponibles']); ?></div>
                    </li>
                </ul>

                <form action="../backend/procesar_postulacion.php" method="POST">
                    <input type="hidden" name="id_oferta" value="<?php echo $oferta['id_oferta']; ?>">
                    <button type="submit" class="btn-accion-postular">
                        <ion-icon name="send"></ion-icon> Postularme Ahora
                    </button>
                </form>
            </div>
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
