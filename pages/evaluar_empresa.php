<?php
require_once '../bootstrap.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] !== 'alumno') {
    header("Location: ../index.php");
    exit();
}

$id_solicitud = (int) ($_GET['id'] ?? 0);
$id_alumno    = (int) $_SESSION['usuario_id'];

// Verificamos que la solicitud sea del alumno, esté finalizada (estatus 3) 
// y hacemos un LEFT JOIN para asegurar que no exista ya una evaluación.
$datos = DB::fetchOne(
    "SELECT s.id_solicitud, e.id AS id_empresa, e.nombre AS nombre_empresa, o.titulo_vacante
     FROM solicitudes s
     INNER JOIN ofertas_practicas o ON s.id_oferta = o.id_oferta
     INNER JOIN empresa e ON o.id_empresa = e.id
     LEFT JOIN evaluaciones_empresa ev ON s.id_solicitud = ev.id_solicitud
     WHERE s.id_solicitud = ? AND s.id_alumno = ? AND s.estatus = 3 AND ev.id_evaluacion IS NULL",
    "ii", $id_solicitud, $id_alumno
);

if (!$datos) {
    $_SESSION['mensaje'] = "No puedes evaluar esta solicitud. Es posible que ya la hayas evaluado o aún no esté finalizada.";
    header("Location: mis_postulaciones.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Evaluar Empresa - SGPP</title>
    <link rel="stylesheet" href="../css/publicar_oferta.css"> 
</head>
<body>
    <nav class="navbar">
        <div class="nav-izquierda">
            <a href="mis_postulaciones.php" class="btn-volver">
                <ion-icon name="arrow-back-outline"></ion-icon> Cancelar
            </a>
        </div>
        <div class="nav-derecha"><h2>SGPP</h2></div>
    </nav>

    <main>
        <section class="panel-publicacion" style="max-width: 600px; margin: 0 auto; text-align: center;">
            <ion-icon name="star-half-outline" style="font-size: 4rem; color: #c89b42;"></ion-icon>
            <h1 style="margin-top: 10px;">Califica tu Experiencia</h1>
            <p class="subtitulo">Ayuda a otros alumnos compartiendo cómo fue realizar tus prácticas de <b><?php echo htmlspecialchars($datos['titulo_vacante']); ?></b> en <b><?php echo htmlspecialchars($datos['nombre_empresa']); ?></b>.</p>

            <form action="../backend/procesar_evaluacion_empresa.php" method="POST" class="grid-form" style="display: block; text-align: left; margin-top: 30px;">
                <input type="hidden" name="id_solicitud" value="<?php echo $datos['id_solicitud']; ?>">
                <input type="hidden" name="id_empresa" value="<?php echo $datos['id_empresa']; ?>">

                <div class="caja-select textarea-box" style="margin-bottom: 20px;">
                    <label>Calificación General:</label>
                    <select name="calificacion" required style="font-size: 1.1rem; padding: 12px;">
                        <option value="5">⭐⭐⭐⭐⭐ Excelente lugar para aprender</option>
                        <option value="4">⭐⭐⭐⭐ Muy buena experiencia</option>
                        <option value="3">⭐⭐⭐ Regular / Promedio</option>
                        <option value="2">⭐⭐ Mala experiencia</option>
                        <option value="1">⭐ Pésimo ambiente o nulo aprendizaje</option>
                    </select>
                </div>

                <div class="inputbox textarea-box">
                    <textarea name="comentario" rows="4" placeholder=" " required></textarea>
                    <label>Cuéntanos tu experiencia (¿Te apoyaron? ¿Aprendiste?)</label>
                </div>

                <button type="submit" class="btn-publicar textarea-box" style="margin-top: 30px; font-size: 1.1rem;">
                    <ion-icon name="send-outline"></ion-icon> Enviar Evaluación
                </button>
            </form>
        </section>
    </main>

    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>
</html>