<?php
require_once '../bootstrap.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] !== 'empresa') {
    header("Location: ../index.php");
    exit();
}

$id_empresa = (int) $_SESSION['usuario_id'];

$ofertas = DB::fetchAll(
    "SELECT o.*, e.nombre AS nombre_empresa, e.logo_empresa
     FROM ofertas_practicas o
     INNER JOIN empresa e ON o.id_empresa = e.id
     WHERE o.id_empresa = ? AND o.estatus_oferta = 1
     ORDER BY o.id_oferta DESC",
    "i", $id_empresa
);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Vacantes - SGPP</title>
    <link rel="stylesheet" href="../css/inicioAlumno.css">
</head>
<body>

    <nav class="navbar-alumno">
        <div class="nav-izq">
            <a href="inicioEmpresa.php" style="color: #c89b42; text-decoration: none; display: flex; align-items: center; gap: 8px; font-weight: bold; font-size: 1.1rem;">
                <ion-icon name="arrow-back-outline" style="font-size: 1.5rem;"></ion-icon> Volver al Panel
            </a>
        </div>
        <div class="nav-derecha">
            <h2 style="font-family: 'Cabin Sketch'; color: #c89b42; font-size: 2rem; margin-right: 5%;">SGPP</h2>
        </div>
    </nav>

    <main>
        <div class="encabezado-feed">
            <h1>Mis Ofertas Activas</h1>
            <p>Aquí puedes administrar las vacantes que los alumnos están viendo actualmente.</p>
        </div>

        <section class="grid-ofertas">
            <?php if (!empty($ofertas)): ?>
                <?php foreach ($ofertas as $oferta): ?>
                    <div class="tarjeta-oferta">
                        <div class="oferta-header" style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px;">
                            <?php if (!empty($oferta['logo_empresa'])): ?>
                                <img src="../<?php echo htmlspecialchars($oferta['logo_empresa']); ?>" style="width: 50px; height: 50px; object-fit: contain; background: white; border-radius: 5px; border: 1px solid #c89b42;">
                            <?php endif; ?>
                            <div>
                                <h3 style="margin: 0; color: #fff; font-size: 1.2rem;"><?php echo htmlspecialchars($oferta['titulo_vacante']); ?></h3>
                                <p style="margin: 0; color: #c89b42; font-weight: bold;"><?php echo htmlspecialchars($oferta['nombre_empresa']); ?></p>
                            </div>
                        </div>
                        <div class="oferta-body">
                            <p class="etiqueta"><ion-icon name="people-outline"></ion-icon> Vacantes: <?php echo (int) $oferta['vacantes_disponibles']; ?></p>
                            <p class="etiqueta"><ion-icon name="calendar-outline"></ion-icon> Publicada el: <?php echo date("d/m/Y", strtotime($oferta['fecha_publicacion'])); ?></p>
                        </div>
                        <div class="oferta-footer" style="display: flex; gap: 10px;">
                            <a href="editar_oferta.php?id=<?php echo $oferta['id_oferta']; ?>"
                               class="btn-postular"
                               style="background-color: #c89b42; color: #3b0d18; flex: 1;">
                                <ion-icon name="create-outline"></ion-icon> Editar
                            </a>
                            <a href="../backend/baja_oferta.php?id=<?php echo $oferta['id_oferta']; ?>"
                               class="btn-postular"
                               style="background-color: #ff4d4d; color: white; flex: 1;"
                               onclick="return confirm('¿Estás seguro de que quieres dar de baja esta oferta?');">
                                <ion-icon name="trash-outline"></ion-icon> Baja
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="mensaje-vacio">
                    <ion-icon name="folder-open-outline"></ion-icon>
                    <h3>No tienes ofertas activas</h3>
                    <p>Ve al panel principal para publicar una nueva vacante.</p>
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
