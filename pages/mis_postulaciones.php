<?php
require_once '../bootstrap.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] !== 'alumno') {
    header("Location: ../index.php");
    exit();
}

$id_alumno = (int) $_SESSION['usuario_id'];

$solicitudes = DB::fetchAll(
    "SELECT s.id_solicitud, s.estatus, s.confirmacion_alumno, s.fecha_solicitud, s.ruta_carta_final,
            o.titulo_vacante, e.nombre AS nombre_empresa, e.logo_empresa,
            ev.id_evaluacion
     FROM solicitudes s
     INNER JOIN ofertas_practicas o ON s.id_oferta = o.id_oferta
     INNER JOIN empresa e ON o.id_empresa = e.id
     LEFT JOIN evaluaciones_empresa ev ON s.id_solicitud = ev.id_solicitud
     WHERE s.id_alumno = ? AND s.oculto_alumno = 0
     ORDER BY s.fecha_solicitud DESC",
    "i", $id_alumno
);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Postulaciones - SGPP</title>
    <link rel="stylesheet" href="../css/inicioAlumno.css">
    <link rel="stylesheet" href="../css/mis_postulaciones.css">
</head>
<body>
    <nav class="navbar-alumno">
        <div class="nav-izq">
            <a href="inicioAlumno.php" style="color: #c89b42; text-decoration: none; display: flex; align-items: center; gap: 8px;">
                <ion-icon name="arrow-back-outline"></ion-icon> Volver al Inicio
            </a>
        </div>
        <div class="nav-der">
            <h2 style="font-family: 'Cabin Sketch'; color: #c89b42;">SGPP</h2>
        </div>
    </nav>

    <main style="padding-top: 100px; max-width: 1000px; margin: 0 auto; padding-inline: 5%;">
        <div style="text-align: center; margin-bottom: 40px; background-color: rgba(18, 36, 51, 0.85); display: inline-block; padding: 15px; border-radius: 15px; border: 1px solid rgba(200, 155, 66, 0.3); position: relative; left: 50%; transform: translateX(-50%);">
            <h1 style="color: #fff; font-size: 1.8rem;">Seguimiento de mis Postulaciones</h1>
        </div>

        <div class="contenedor-solicitudes">
            <?php if (!empty($solicitudes)): ?>
                <?php foreach ($solicitudes as $row): ?>
                    <div class="card-postulacion">
                        <div class="postulacion-info">
                            <?php if (!empty($row['logo_empresa'])): ?>
                                <img src="../<?php echo htmlspecialchars($row['logo_empresa']); ?>" class="mini-logo">
                            <?php endif; ?>
                            <div>
                                <h3><?php echo htmlspecialchars($row['titulo_vacante']); ?></h3>
                                <p><?php echo htmlspecialchars($row['nombre_empresa']); ?></p>
                                <span class="fecha">Enviada el: <?php echo date("d/m/Y", strtotime($row['fecha_solicitud'])); ?></span>
                            </div>
                        </div>

                        <div class="postulacion-estatus">
                            <?php if ($row['estatus'] == 0): ?>
                                <span class="badge pendiente">Pendiente de revisión</span>

                            <?php elseif ($row['estatus'] == 2): ?>
                                <span class="badge rechazado">No seleccionado</span>
                                <a href="../backend/accion_postulacion.php?id=<?php echo $row['id_solicitud']; ?>&accion=ocultar" class="btn-ocultar">
                                    <ion-icon name="trash-outline"></ion-icon> Limpiar historial
                                </a>

                            <?php elseif ($row['estatus'] == 1): ?>
                                <div class="zona-aceptado">
                                    <?php if ($row['confirmacion_alumno'] == 0): ?>
                                        <span class="badge aceptado">¡Has sido aceptado!</span>
                                        <p class="instruccion">¿Confirmas que realizarás tus prácticas aquí?</p>
                                        <div class="botones-decision">
                                            <a href="../backend/accion_postulacion.php?id=<?php echo $row['id_solicitud']; ?>&accion=declinar" class="btn-declinar" onclick="return confirm('¿Seguro que deseas rechazar esta oferta?');">Declinar</a>
                                            <a href="../backend/accion_postulacion.php?id=<?php echo $row['id_solicitud']; ?>&accion=confirmar" class="btn-confirmar">Confirmar</a>
                                        </div>
                                    <?php elseif ($row['confirmacion_alumno'] == 1): ?>
                                        <p class="confirmado-texto"><ion-icon name="checkmark-circle"></ion-icon> Asistencia Confirmada</p>
                                        <a href="../backend/accion_postulacion.php?id=<?php echo $row['id_solicitud']; ?>&accion=ocultar" class="btn-ocultar">
                                            <ion-icon name="eye-off-outline"></ion-icon> Ocultar tarjeta
                                        </a>
                                    <?php endif; ?>
                                </div>

                            <?php elseif ($row['estatus'] == 3): ?>
                                <div class="zona-finalizado" style="display: flex; flex-direction: column; gap: 10px; align-items: center;">
                                    <span class="badge finalizado" style="background-color: #51cf66; color: white; padding: 5px 15px; border-radius: 20px; font-weight: bold; display: flex; align-items: center; gap: 5px;">
                                        <ion-icon name="ribbon-outline"></ion-icon> Prácticas Concluidas
                                    </span>
                                    
                                    <?php if (!empty($row['ruta_carta_final'])): ?>
                                        <a href="../descargar/archivo.php?archivo=<?php echo urlencode($row['ruta_carta_final']); ?>" target="_blank" class="btn-descargar-pdf"
                                           style="background-color: #c89b42; color: white; padding: 10px 15px; border-radius: 8px; text-decoration: none; font-weight: bold; display: flex; align-items: center; gap: 8px;">
                                            <ion-icon name="document-text-outline" style="font-size: 1.2rem;"></ion-icon> Descargar Carta Término
                                        </a>
                                    <?php endif; ?>

                                    <!-- ✅ NUEVO: Lógica del botón de Calificar Empresa -->
                                    <?php if (empty($row['id_evaluacion'])): ?>
                                        <a href="evaluar_empresa.php?id=<?php echo $row['id_solicitud']; ?>" class="btn-evaluar" 
                                           style="background-color: transparent; color: #ffc107; border: 2px solid #ffc107; padding: 8px 15px; border-radius: 8px; text-decoration: none; font-weight: bold; display: flex; align-items: center; gap: 8px; transition: 0.3s;"
                                           onmouseover="this.style.backgroundColor='#ffc107'; this.style.color='#122433';"
                                           onmouseout="this.style.backgroundColor='transparent'; this.style.color='#ffc107';">
                                            <ion-icon name="star-outline" style="font-size: 1.2rem;"></ion-icon> Calificar Empresa
                                        </a>
                                    <?php else: ?>
                                        <span style="color: #ffc107; font-size: 0.9rem; display: flex; align-items: center; gap: 5px;">
                                            <ion-icon name="star"></ion-icon> Empresa calificada
                                        </span>
                                    <?php endif; ?>
                                    <!-- FIN NUEVO -->

                                    <a href="../backend/accion_postulacion.php?id=<?php echo $row['id_solicitud']; ?>&accion=ocultar" class="btn-ocultar" style="font-size: 0.85rem; color: #888; text-decoration: none;">
                                        Ocultar del historial
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="mensaje-vacio">
                    <p>Aún no has realizado ninguna postulación o tu historial está limpio.</p>
                </div>
            <?php endif; ?>
        </div>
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