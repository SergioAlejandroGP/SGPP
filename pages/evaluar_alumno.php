<?php
require_once '../bootstrap.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] !== 'empresa') {
    header("Location: ../index.php");
    exit();
}

$id_solicitud = (int) ($_GET['id'] ?? 0);
$id_empresa   = (int) $_SESSION['usuario_id'];

// Añadimos a.facultad para saber a qué facultad pertenece el alumno
$datos = DB::fetchOne(
    "SELECT s.id_solicitud, a.nombre, a.ape_pat, a.ape_mat, a.facultad, o.titulo_vacante
     FROM solicitudes s
     INNER JOIN alumnos a ON s.id_alumno = a.id
     INNER JOIN ofertas_practicas o ON s.id_oferta = o.id_oferta
     WHERE s.id_solicitud = ? AND o.id_empresa = ?",
    "ii", $id_solicitud, $id_empresa
);

if (!$datos) {
    die("Solicitud no válida o no tienes permisos.");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Evaluar Alumno - SGPP</title>
    <link rel="stylesheet" href="../css/publicar_oferta.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-izquierda">
            <a href="alumnos_confirmados.php" class="btn-volver">
                <ion-icon name="arrow-back-outline"></ion-icon> Cancelar
            </a>
        </div>
        <div class="nav-derecha"><h2>SGPP</h2></div>
    </nav>

    <main>
        <section class="panel-publicacion" style="max-width: 700px;">
            <h1>Finalización de Prácticas</h1>
            <p class="subtitulo">Evalúa el desempeño de <b><?php echo htmlspecialchars($datos['nombre'] . ' ' . $datos['ape_pat']); ?></b> en la vacante de <i><?php echo htmlspecialchars($datos['titulo_vacante']); ?></i>.</p>

            <form action="../backend/procesar_finalizacion.php" method="POST" enctype="multipart/form-data" class="grid-form">
                <input type="hidden" name="id_solicitud" value="<?php echo $id_solicitud; ?>">

                <div class="caja-select">
                    <label>Desempeño General:</label>
                    <select name="desempeno" required>
                        <option value="5">Excelente (Sobresaliente)</option>
                        <option value="4">Muy Bueno</option>
                        <option value="3">Bueno (Satisfactorio)</option>
                        <option value="2">Regular</option>
                    </select>
                </div>

                <div class="caja-select">
                    <label>Habilidad que más destacó:</label>
                    <select name="habilidad" required>
                        <option value="Trabajo en equipo">Trabajo en equipo</option>
                        <option value="Liderazgo">Liderazgo</option>
                        <option value="Resolución de problemas">Resolución de problemas</option>
                        <option value="Puntualidad y Responsabilidad">Puntualidad y Responsabilidad</option>
                    </select>
                </div>

                <div class="inputbox textarea-box">
                    <textarea name="comentarios" rows="3" placeholder=" " required></textarea>
                    <label>Comentarios finales para el Alumno</label>
                </div>

                <hr style="grid-column: 1 / -1; border: 1px solid rgba(200, 155, 66, 0.3); margin: 20px 0;">
                <h3 style="grid-column: 1 / -1; color: #c89b42; margin-bottom: 5px;"><ion-icon name="school-outline"></ion-icon> Desempeño Académico</h3>
                <p style="grid-column: 1 / -1; font-size: 0.85rem; color: #ccc; margin-bottom: 10px;">Ayuda a los futuros practicantes calificando el nivel de preparación que demostró tener el alumno de la <b><?php echo htmlspecialchars($datos['facultad']); ?></b>.</p>

                <div class="caja-select textarea-box" style="margin-top: 0;">
                    <label>Calificación de la Facultad:</label>
                    <select name="calificacion_facultad" required>
                        <option value="5">⭐⭐⭐⭐⭐ Excelente</option>
                        <option value="4">⭐⭐⭐⭐ Muy Bueno</option>
                        <option value="3">⭐⭐⭐ Bueno</option>
                        <option value="2">⭐⭐ Regular</option>
                        <option value="1">⭐ Deficiente</option>
                    </select>
                </div>

                <div class="inputbox textarea-box">
                    <textarea name="comentario_facultad" rows="2" placeholder=" " required></textarea>
                    <label>Recomendaciones para el plan de estudios o facultad</label>
                </div>
                <hr style="grid-column: 1 / -1; border: 1px solid rgba(200, 155, 66, 0.3); margin: 10px 0;">

                <div class="caja-select textarea-box">
                    <label><ion-icon name="document-text-outline"></ion-icon> ¿Cómo deseas generar la Carta de Terminación?</label>
                    <select name="opcion_carta" id="opcion_carta" onchange="toggleCarta()" style="border: 2px solid #c89b42;">
                        <option value="automatica">Generar carta estándar automáticamente (Sistema)</option>
                        <option value="manual">Subir mi propio formato de carta firmado (PDF)</option>
                    </select>
                </div>

                <div class="caja-archivo textarea-box" id="divArchivo" style="display: none; background: rgba(0,0,0,0.3); padding: 15px; border-radius: 10px; border: 1px dashed #c89b42;">
                    <label style="color: #fff;">Sube tu carta en formato PDF (Máx 4MB):</label>
                    <input type="file" name="carta_manual" id="carta_manual" accept="application/pdf">
                </div>

                <button type="submit" class="btn-publicar textarea-box" style="margin-top: 20px;">
                    <ion-icon name="checkmark-done-circle-outline"></ion-icon> Finalizar Prácticas y Enviar Carta
                </button>
            </form>
        </section>
    </main>

    <script>
        function toggleCarta() {
            var opcion = document.getElementById('opcion_carta').value;
            var divArchivo = document.getElementById('divArchivo');
            var inputArchivo = document.getElementById('carta_manual');
            
            if (opcion === 'manual') {
                divArchivo.style.display = 'block';
                inputArchivo.setAttribute('required', 'required'); 
            } else {
                divArchivo.style.display = 'none';
                inputArchivo.removeAttribute('required'); 
                inputArchivo.value = ''; 
            }
        }
    </script>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>
</html>