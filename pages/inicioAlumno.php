<?php
require_once '../bootstrap.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] !== 'alumno') {
    header("Location: ../index.php");
    exit();
}

$id_alumno     = (int) $_SESSION['usuario_id'];
$alumno        = DB::fetchOne("SELECT * FROM alumnos WHERE id = ?", "i", $id_alumno);
$primer_nombre = explode(" ", $alumno['nombre'])[0];
$ruta_foto     = !empty($alumno['foto_alumno']) ? "../" . $alumno['foto_alumno'] : "";

$busqueda = trim($_GET['buscar'] ?? '');

if ($busqueda !== '') {
    $like    = "%" . $busqueda . "%";
    $ofertas = DB::fetchAll(
        "SELECT o.*, e.nombre AS nombre_empresa, e.logo_empresa
         FROM ofertas_practicas o
         INNER JOIN empresa e ON o.id_empresa = e.id
         WHERE o.estatus_oferta = 1 AND o.vacantes_disponibles > 0
           AND (o.titulo_vacante LIKE ? OR e.nombre LIKE ?)
         ORDER BY o.id_oferta DESC",
        "ss", $like, $like
    );
} else {
    $ofertas = DB::fetchAll(
        "SELECT o.*, e.nombre AS nombre_empresa, e.logo_empresa
         FROM ofertas_practicas o
         INNER JOIN empresa e ON o.id_empresa = e.id
         WHERE o.estatus_oferta = 1 AND o.vacantes_disponibles > 0
         ORDER BY o.id_oferta DESC"
    );
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio - Alumno SGPP</title>
    <link rel="stylesheet" href="../css/inicioAlumno.css">
</head>
<body>
    

    <nav class="navbar-alumno">
        <div class="nav-izq">
            <a href="perfilAlumno.php" class="perfil-link">
                <?php if ($ruta_foto): ?>
                    <img src="<?php echo htmlspecialchars($ruta_foto); ?>" alt="Foto Perfil" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover; border: 2px solid #c89b42;">
                <?php else: ?>
                    <ion-icon name="person-circle-outline"></ion-icon>
                <?php endif; ?>
                <span class="nombre-alumno">Hola, <?php echo htmlspecialchars($primer_nombre); ?></span>
            </a>
        </div>

        <div class="nav-centro">
            <form action="inicioAlumno.php" method="GET" class="caja-busqueda">
                <input type="text" name="buscar" placeholder="Buscar empresa o vacante..." value="<?php echo htmlspecialchars($busqueda); ?>">
                <button type="submit"><ion-icon name="search-outline"></ion-icon></button>
            </form>
        </div>

        <div class="nav-der">
            <div class="dropdown">
                <button class="btn-menu"><ion-icon name="grid-outline"></ion-icon></button>
                <div class="dropdown-content">
                    <a href="mis_postulaciones.php"><ion-icon name="bookmark-outline"></ion-icon> Mis Postulaciones</a>
                    <a href="perfilAlumno.php"><ion-icon name="settings-outline"></ion-icon> Configuración</a>
                    <hr>
                    <a href="../backend/logout.php" class="salir"><ion-icon name="log-out-outline"></ion-icon> Cerrar Sesión</a>
                </div>
            </div>
        </div>
    </nav>

    <main>
        <div class="encabezado-feed">
            <?php if (!empty($busqueda)): ?>
                <h1>Resultados para: "<?php echo htmlspecialchars($busqueda); ?>"</h1>
                <a href="inicioAlumno.php" class="btn-limpiar">Limpiar búsqueda</a>
            <?php else: ?>
                <h1>Vacantes Recientes</h1>
                <p>Encuentra el lugar ideal para realizar tus Prácticas Profesionales.</p>
            <?php endif; ?>
        </div>

        <section class="grid-ofertas">
            <?php if (!empty($ofertas)): ?>
                <?php foreach ($ofertas as $fila): ?>
                    <div class="tarjeta-oferta">
                        <div class="oferta-header" style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px;">
                            <?php if (!empty($fila['logo_empresa'])): ?>
                                <img src="../<?php echo htmlspecialchars($fila['logo_empresa']); ?>" style="width: 50px; height: 50px; object-fit: contain; background: white; border-radius: 5px; border: 1px solid #c89b42;">
                            <?php endif; ?>
                            <div>
                                <h3 style="margin: 0; color: #fff; font-size: 1.2rem;"><?php echo htmlspecialchars($fila['titulo_vacante']); ?></h3>
                                <p style="margin: 0; color: #c89b42; font-weight: bold;"><?php echo htmlspecialchars($fila['nombre_empresa']); ?></p>
                            </div>
                        </div>
                        <div class="oferta-body">
                            <p class="etiqueta"><ion-icon name="time-outline"></ion-icon> <?php echo htmlspecialchars($fila['horario']); ?></p>
                            <p class="etiqueta"><ion-icon name="laptop-outline"></ion-icon> Modalidad: <?php echo htmlspecialchars($fila['modalidad']); ?></p>
                            <?php if (!empty($fila['apoyo_economico'])): ?>
                                <p class="etiqueta apoyo"><ion-icon name="cash-outline"></ion-icon> <?php echo htmlspecialchars($fila['apoyo_economico']); ?></p>
                            <?php endif; ?>
                        </div>
                        <div class="oferta-footer">
                            <a href="detalle_oferta.php?id=<?php echo $fila['id_oferta']; ?>" class="btn-postular">Ver Detalles</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="mensaje-vacio">
                    <ion-icon name="search-outline"></ion-icon>
                    <h3>No encontramos vacantes</h3>
                    <p>Intenta buscar con otras palabras o vuelve más tarde.</p>
                </div>
            <?php endif; ?>
        </section>
    </main>

    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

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
