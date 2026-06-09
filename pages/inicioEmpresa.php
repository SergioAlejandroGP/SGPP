<?php
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

require_once '../bootstrap.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] !== 'empresa') {
    header("Location: ../index.php");
    exit();
}

$id_empresa = (int) $_SESSION['usuario_id'];

$datos_empresa  = DB::fetchOne("SELECT nombre, logo_empresa FROM empresa WHERE id = ?", "i", $id_empresa);
$nombre_empresa = $datos_empresa['nombre'];
$ruta_logo      = !empty($datos_empresa['logo_empresa']) ? "../" . $datos_empresa['logo_empresa'] : "";

$total_ofertas = DB::fetchOne(
    "SELECT COUNT(*) as total FROM ofertas_practicas WHERE id_empresa = ? AND estatus_oferta = 1",
    "i", $id_empresa
)['total'];

$total_solicitudes = DB::fetchOne(
    "SELECT COUNT(*) as total
     FROM solicitudes s
     INNER JOIN ofertas_practicas o ON s.id_oferta = o.id_oferta
     WHERE o.id_empresa = ? AND s.estatus = 0",
    "i", $id_empresa
)['total'];

$total_confirmados = DB::fetchOne(
    "SELECT COUNT(*) as total
     FROM solicitudes s
     INNER JOIN ofertas_practicas o ON s.id_oferta = o.id_oferta
     WHERE o.id_empresa = ? AND s.confirmacion_alumno = 1",
    "i", $id_empresa
)['total'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Empresa - SGPP</title>
    <link rel="stylesheet" href="../css/inicioEmpresa.css">
</head>
<body>

    <nav class="navbar">
        <div class="nav-izquierda" style="display: flex; align-items: center; gap: 15px;">
            <?php if ($ruta_logo): ?>
                <img src="<?php echo htmlspecialchars($ruta_logo); ?>" style="width: 45px; height: 45px; border-radius: 8px; object-fit: contain; background: white; padding: 2px;">
            <?php endif; ?>
            <h2>SGPP</h2>
        </div>
        <div class="nav-derecha">
            <span class="saludo">Hola, <b><?php echo htmlspecialchars($nombre_empresa); ?></b></span>
            <a href="../backend/logout.php" class="btn-salir">
                <ion-icon name="log-out-outline"></ion-icon> Cerrar Sesión
            </a>
        </div>
    </nav>

    <main>
        <div class="encabezado-dashboard">
            <h1>Panel de Control</h1>
            <p>Gestiona tus vacantes y revisa las postulaciones de los universitarios.</p>
        </div>

        <section class="grid-dashboard">
            <a href="./publicar_oferta.php" class="tarjeta-herramienta destacado">
                <div class="icono-caja"><ion-icon name="add-circle-outline"></ion-icon></div>
                <h3>Publicar Nueva Oferta</h3>
                <p>Crea una nueva vacante para atraer talento universitario.</p>
            </a>

            <a href="mis_ofertas.php" class="tarjeta-herramienta">
                <div class="indicador"><?php echo $total_ofertas; ?></div>
                <div class="icono-caja"><ion-icon name="briefcase-outline"></ion-icon></div>
                <h3>Mis Vacantes</h3>
                <p>Gestiona las ofertas que tienes activas actualmente.</p>
            </a>

            <a href="solicitudes_empresa.php" class="tarjeta-herramienta">
                <?php if ($total_solicitudes > 0): ?>
                    <div class="alerta-roja"></div>
                <?php endif; ?>
                <div class="indicador"><?php echo $total_solicitudes; ?></div>
                <div class="icono-caja"><ion-icon name="documents-outline"></ion-icon></div>
                <h3>Solicitudes de Alumnos</h3>
                <p>Revisa los perfiles de los estudiantes interesados en tu empresa.</p>
            </a>

            <a href="alumnos_confirmados.php" class="tarjeta-herramienta">
                <div class="indicador"><?php echo $total_confirmados; ?></div>
                <div class="icono-caja"><ion-icon name="people-circle-outline"></ion-icon></div>
                <h3>Alumnos Confirmados</h3>
                <p>Estudiantes que ya aceptaron formalmente su lugar en tu empresa.</p>
            </a>

            <a href="perfilEmpresa.php" class="tarjeta-herramienta">
                <div class="icono-caja"><ion-icon name="business-outline"></ion-icon></div>
                <h3>Perfil de Empresa</h3>
                <p>Actualiza tus datos de contacto y detalles fiscales.</p>
            </a>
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
