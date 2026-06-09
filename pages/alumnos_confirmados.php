<?php
require_once '../bootstrap.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] !== 'empresa') {
    header("Location: ../index.php");
    exit();
}

$id_empresa = (int) $_SESSION['usuario_id'];

$busqueda = trim($_GET['buscar'] ?? '');

if ($busqueda !== '') {
    $like    = "%" . $busqueda . "%";
    $alumnos = DB::fetchAll(
        "SELECT s.id_solicitud, s.estatus, a.nombre, a.ape_pat, a.ape_mat, a.correo, a.telefono, a.foto_alumno, a.carrera,
                o.titulo_vacante, s.fecha_solicitud
         FROM solicitudes s
         INNER JOIN alumnos a ON s.id_alumno = a.id
         INNER JOIN ofertas_practicas o ON s.id_oferta = o.id_oferta
         WHERE o.id_empresa = ? AND s.confirmacion_alumno = 1 AND s.oculto_empresa = 0
           AND (a.nombre LIKE ? OR a.ape_pat LIKE ? OR a.carrera LIKE ? OR o.titulo_vacante LIKE ?)
         ORDER BY s.fecha_solicitud DESC",
        "issss", $id_empresa, $like, $like, $like, $like
    );
} else {
    $alumnos = DB::fetchAll(
        "SELECT s.id_solicitud, s.estatus, a.nombre, a.ape_pat, a.ape_mat, a.correo, a.telefono, a.foto_alumno, a.carrera,
                o.titulo_vacante, s.fecha_solicitud
         FROM solicitudes s
         INNER JOIN alumnos a ON s.id_alumno = a.id
         INNER JOIN ofertas_practicas o ON s.id_oferta = o.id_oferta
         WHERE o.id_empresa = ? AND s.confirmacion_alumno = 1 AND s.oculto_empresa = 0
         ORDER BY s.fecha_solicitud DESC",
        "i", $id_empresa
    );
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alumnos Confirmados - SGPP</title>
    <link rel="stylesheet" href="../css/solicitudes_empresa.css">
    <link rel="stylesheet" href="../css/alumnos_confirmados.css">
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
            <h1>Mis Practicantes Confirmados</h1>
            <p>Gestiona la lista de alumnos que están realizando sus prácticas.</p>
        </div>

        <form action="" method="GET" class="barra-busqueda">
            <input type="text" name="buscar" placeholder="Buscar por nombre, carrera o vacante..." value="<?php echo htmlspecialchars($busqueda); ?>">
            <button type="submit" class="btn-buscar"><ion-icon name="search-outline"></ion-icon></button>
        </form>

        <section class="grid-solicitudes">
            <?php if (!empty($alumnos)): ?>
                <?php foreach ($alumnos as $row): ?>
                    <div class="tarjeta-candidato" style="border-color: #51cf66;">
                        <div class="cabecera-candidato">
                            <?php if (!empty($row['foto_alumno'])): ?>
                                <img src="../<?php echo htmlspecialchars($row['foto_alumno']); ?>" class="foto-perfil">
                            <?php else: ?>
                                <div class="foto-perfil-placeholder"><ion-icon name="person"></ion-icon></div>
                            <?php endif; ?>
                            <div class="info-principal">
                                <h3><?php echo htmlspecialchars($row['nombre'] . ' ' . $row['ape_pat']); ?></h3>
                                <p class="carrera" style="color: #51cf66;"><?php echo htmlspecialchars($row['carrera']); ?></p>
                            </div>
                        </div>
                        <div class="cuerpo-candidato">
                            <p><ion-icon name="briefcase-outline"></ion-icon> <strong>Vacante:</strong> <?php echo htmlspecialchars($row['titulo_vacante']); ?></p>
                            <p><ion-icon name="mail-outline"></ion-icon> <strong>Correo:</strong> <?php echo htmlspecialchars($row['correo']); ?></p>
                            <p><ion-icon name="call-outline"></ion-icon> <strong>Teléfono:</strong> <?php echo htmlspecialchars($row['telefono']); ?></p>
                        </div>

                        <div class="acciones-tarjeta" style="display: flex; flex-direction: column; gap: 10px; margin-top: 15px;">
                            <?php if ($row['estatus'] == 1): ?>
                                <a href="evaluar_alumno.php?id=<?php echo $row['id_solicitud']; ?>"
                                   class="btn-evaluar"
                                   style="background-color: #c89b42; color: white; padding: 10px; border-radius: 5px; text-decoration: none; text-align: center; font-weight: bold; display: flex; align-items: center; justify-content: center; gap: 8px;">
                                    <ion-icon name="ribbon-outline"></ion-icon> Evaluar y Finalizar
                                </a>
                            <?php else: ?>
                                <div style="background-color: #e9ecef; color: #495057; padding: 10px; border-radius: 5px; text-align: center; font-weight: bold; border: 1px dashed #adb5bd;">
                                    <ion-icon name="checkmark-circle-outline"></ion-icon> Prácticas Finalizadas
                                </div>
                            <?php endif; ?>
                            <a href="../backend/quitar_alumno_confirmado.php?id=<?php echo $row['id_solicitud']; ?>"
                               class="btn-quitar"
                               style="text-decoration: none; font-size: 0.9rem; color: #fa5252; text-align: center;"
                               onclick="return confirm('¿Deseas quitar a este alumno de la lista activa?');">
                                <ion-icon name="trash-outline"></ion-icon> Quitar de esta vista
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="mensaje-vacio">
                    <ion-icon name="people-outline"></ion-icon>
                    <h3>No se encontraron alumnos</h3>
                    <p>Prueba con otros términos o espera a que más alumnos confirmen.</p>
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
