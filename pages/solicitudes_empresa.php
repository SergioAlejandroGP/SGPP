<?php
require_once '../bootstrap.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] !== 'empresa') {
    header("Location: ../index.php");
    exit();
}

$id_empresa = (int) $_SESSION['usuario_id'];

$solicitudes = DB::fetchAll(
    "SELECT s.id_solicitud, s.fecha_solicitud,
            a.nombre, a.ape_pat, a.ape_mat, a.correo, a.telefono, a.facultad, a.carrera, a.foto_alumno, a.cv_alumno,
            o.titulo_vacante
     FROM solicitudes s
     INNER JOIN alumnos a ON s.id_alumno = a.id
     INNER JOIN ofertas_practicas o ON s.id_oferta = o.id_oferta
     WHERE o.id_empresa = ? AND s.estatus = 0
     ORDER BY s.fecha_solicitud ASC",
    "i", $id_empresa
);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solicitudes Recibidas - SGPP</title>
    <link rel="stylesheet" href="../css/solicitudes_empresa.css">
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
        <div class="encabezado">
            <h1>Candidatos Pendientes</h1>
            <p>Revisa los perfiles de los alumnos interesados en tus vacantes.</p>
        </div>

        <section class="grid-solicitudes">
            <?php if (!empty($solicitudes)): ?>
                <?php foreach ($solicitudes as $solicitud): ?>
                    <div class="tarjeta-candidato">
                        <div class="cabecera-candidato">
                            <?php if (!empty($solicitud['foto_alumno'])): ?>
                                <img src="../<?php echo htmlspecialchars($solicitud['foto_alumno']); ?>" alt="Foto Alumno" class="foto-perfil">
                            <?php else: ?>
                                <div class="foto-perfil-placeholder">
                                    <ion-icon name="person"></ion-icon>
                                </div>
                            <?php endif; ?>
                            <div class="info-principal">
                                <h3><?php echo htmlspecialchars($solicitud['nombre'] . ' ' . $solicitud['ape_pat']); ?></h3>
                                <p class="carrera"><?php echo htmlspecialchars($solicitud['carrera']); ?></p>
                            </div>
                        </div>

                        <div class="cuerpo-candidato">
                            <p><ion-icon name="briefcase-outline"></ion-icon> <strong>Vacante:</strong> <?php echo htmlspecialchars($solicitud['titulo_vacante']); ?></p>
                            <p><ion-icon name="mail-outline"></ion-icon> <strong>Correo:</strong> <?php echo htmlspecialchars($solicitud['correo']); ?></p>
                            <p><ion-icon name="call-outline"></ion-icon> <strong>Teléfono:</strong> <?php echo htmlspecialchars($solicitud['telefono']); ?></p>
                            <p><ion-icon name="calendar-outline"></ion-icon> <strong>Postulado el:</strong> <?php echo date("d/m/Y", strtotime($solicitud['fecha_solicitud'])); ?></p>
                            <p>
                                <strong>Facultad ver repuación:</strong> 
                                <a href="perfil_facultad.php?nombre=<?php echo urlencode($solicitud['facultad']); ?>" style="color: #c89b42; text-decoration: underline; font-weight: bold;" title="Ver reputación de esta facultad">
                                    <?php echo htmlspecialchars($solicitud['facultad']); ?> <ion-icon name="star-half-outline"></ion-icon>
                                </a>
                            </p>
                        </div>

                        <div class="acciones-candidato">
                            <?php if (!empty($solicitud['cv_alumno'])): ?>
                                <!-- Enrutado por descargar/archivo.php en vez de enlace directo -->
                                <a href="../descargar/archivo.php?archivo=<?php echo urlencode($solicitud['cv_alumno']); ?>" target="_blank" class="btn-cv">
                                    <ion-icon name="document-text"></ion-icon> Ver CV
                                </a>
                            <?php else: ?>
                                <span class="sin-cv">Sin CV adjunto</span>
                            <?php endif; ?>

                            <div class="botones-decision">
                                <a href="../backend/gestionar_solicitud.php?id=<?php echo $solicitud['id_solicitud']; ?>&accion=rechazar" class="btn-rechazar" onclick="return confirm('¿Seguro que deseas rechazar a este candidato?');">
                                    <ion-icon name="close"></ion-icon> Rechazar
                                </a>
                                <a href="../backend/gestionar_solicitud.php?id=<?php echo $solicitud['id_solicitud']; ?>&accion=aceptar" class="btn-aceptar" onclick="return confirm('¿Aceptar candidato? Se restará un lugar disponible en la vacante.');">
                                    <ion-icon name="checkmark"></ion-icon> Aceptar
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="mensaje-vacio">
                    <ion-icon name="checkmark-done-circle-outline"></ion-icon>
                    <h3>¡Estás al día!</h3>
                    <p>Por el momento no tienes solicitudes pendientes por revisar.</p>
                </div>
            <?php endif; ?>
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