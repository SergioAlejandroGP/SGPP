<?php
require_once '../bootstrap.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] !== 'empresa') {
    header("Location: ../index.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: mis_ofertas.php");
    exit();
}

$id_oferta  = (int) $_GET['id'];
$id_empresa = (int) $_SESSION['usuario_id'];

$oferta = DB::fetchOne(
    "SELECT * FROM ofertas_practicas WHERE id_oferta = ? AND id_empresa = ?",
    "ii", $id_oferta, $id_empresa
);

if (!$oferta) {
    echo "<script>alert('Oferta no encontrada.'); window.location.href='mis_ofertas.php';</script>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Editar Vacante - SGPP</title>
    <link rel="stylesheet" href="../css/publicar_oferta.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-izquierda"><a href="mis_ofertas.php" class="btn-volver"><ion-icon name="arrow-back-outline"></ion-icon> Cancelar</a></div>
        <div class="nav-derecha"><h2>SGPP</h2></div>
    </nav>

    <main>
        <section class="panel-publicacion">
            <h1>Editar Vacante</h1>
            <p class="subtitulo">Modifica los detalles de la oferta para corregir errores o añadir más lugares.</p>

            <form action="../backend/actualizar_oferta.php" method="POST" enctype="multipart/form-data" class="grid-form">
                <input type="hidden" name="id_oferta" value="<?php echo $oferta['id_oferta']; ?>">

                <div class="inputbox">
                    <input type="text" name="titulo_vacante" value="<?php echo htmlspecialchars($oferta['titulo_vacante']); ?>" required>
                    <label>Título de la Vacante</label>
                </div>

                <div class="inputbox">
                    <input type="number" name="vacantes_disponibles" value="<?php echo (int) $oferta['vacantes_disponibles']; ?>" required>
                    <label>Lugares Disponibles</label>
                </div>

                <div class="inputbox textarea-box">
                    <textarea name="descripcion_completa" rows="5" required><?php echo htmlspecialchars($oferta['descripcion_completa']); ?></textarea>
                    <label>Descripción de actividades</label>
                </div>

                <button type="submit" class="btn-publicar">
                    <ion-icon name="save-outline"></ion-icon> Actualizar Oferta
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
</body>
</html>
