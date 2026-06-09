<?php
require_once '../bootstrap.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] !== 'empresa') {
    header("Location: ../index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Publicar Oferta - SGPP UMICH</title>
    <link rel="stylesheet" href="../css/publicar_oferta.css">
</head>
<body>

    <?php $msg = obtenerMensajeFlash(); ?>

    <?php if ($msg): ?>
    <div class="mensaje-flash">
    <?= htmlspecialchars($msg) ?>
    </div>
    <?php endif; ?>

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
        <section class="panel-publicacion">
            <h1>Publicar Nueva Vacante</h1>
            <p class="subtitulo">Llena los datos para que los alumnos puedan postularse a tu empresa.</p>

            <form action="../backend/procesar_oferta.php" method="POST" enctype="multipart/form-data" class="grid-form">

                <div class="inputbox">
                    <input type="text" name="titulo_vacante" required>
                    <label>Título de la Vacante (Ej. Desarrollador Web Jr)</label>
                </div>

                <div class="inputbox">
                    <input type="text" name="area_asignada" required>
                    <label>Área o Departamento (Ej. Sistemas, Contabilidad)</label>
                </div>

                <div class="inputbox">
                    <input type="text" name="facultad_requerida" required>
                    <label>Facultad Requerida (Ej. FIE, FCCA)</label>
                </div>

                <div class="inputbox">
                    <input type="number" name="vacantes_disponibles" min="1" required>
                    <label>Número de Vacantes Disponibles</label>
                </div>

                <div class="inputbox">
                    <input type="text" name="horario" required>
                    <label>Horario (Ej. L-V 9:00 a 14:00)</label>
                </div>

                <div class="inputbox">
                    <input type="text" name="apoyo_economico">
                    <label>Apoyo Económico (Opcional - Ej. $3,000 al mes)</label>
                </div>

                <div class="caja-select">
                    <label>Modalidad:</label>
                    <select name="modalidad" required>
                        <option value="Presencial">Presencial</option>
                        <option value="Híbrido">Híbrido</option>
                        <option value="Remoto (Home Office)">Remoto (Home Office)</option>
                    </select>
                </div>

                <div class="caja-archivo">
                    <label>Imagen Promocional (Opcional - JPG o PNG):</label>
                    <input type="file" name="imagen_promocional" accept="image/png, image/jpeg">
                </div>

                <div class="inputbox textarea-box">
                    <textarea name="requisitos_extra" rows="3" placeholder=" "></textarea>
                    <label>Requisitos Extra (Opcional)</label>
                </div>

                <div class="inputbox textarea-box">
                    <textarea name="descripcion_completa" rows="5" required placeholder=" "></textarea>
                    <label>Descripción completa de actividades a realizar</label>
                </div>

                <button type="submit" class="btn-publicar">
                    <ion-icon name="send-outline"></ion-icon> Publicar Oferta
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
