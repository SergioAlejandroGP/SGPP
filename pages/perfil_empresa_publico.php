<?php
require_once '../bootstrap.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] !== 'alumno') {
    header("Location: ../index.php");
    exit();
}

$id_empresa = (int) ($_GET['id'] ?? 0);

if ($id_empresa === 0) {
    header("Location: inicioAlumno.php");
    exit();
}

// 1. Obtener la información de la empresa y su promedio de estrellas
$empresa = DB::fetchOne(
    "SELECT e.nombre, e.sector, e.ubicacion, e.logo_empresa,
            COUNT(ev.id_evaluacion) AS total_resenas,
            IFNULL(ROUND(AVG(ev.calificacion), 1), 0) AS promedio
     FROM empresa e
     LEFT JOIN evaluaciones_empresa ev ON e.id = ev.id_empresa
     WHERE e.id = ?",
    "i", $id_empresa
);

if (!$empresa || empty($empresa['nombre'])) {
    $_SESSION['mensaje'] = "La empresa no existe o no está disponible.";
    header("Location: inicioAlumno.php");
    exit();
}

// 2. Obtener la lista de comentarios
$comentarios = DB::fetchAll(
    "SELECT calificacion, comentario, fecha_evaluacion
     FROM evaluaciones_empresa
     WHERE id_empresa = ?
     ORDER BY fecha_evaluacion DESC",
    "i", $id_empresa
);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil de Empresa - SGPP</title>
    <link rel="stylesheet" href="../css/detalle_oferta.css">
    <style>
        .perfil-header { display: flex; align-items: center; gap: 20px; margin-bottom: 30px; }
        .logo-grande { width: 100px; height: 100px; object-fit: contain; background: white; border-radius: 15px; padding: 10px; border: 2px solid #c89b42; }
        .estrellas-promedio { color: #ffc107; font-size: 1.5rem; display: flex; align-items: center; gap: 5px; }
        .numero-promedio { font-size: 2rem; font-weight: bold; color: #fff; }
        
        .card-comentario { background: rgba(0, 0, 0, 0.4); border-left: 4px solid #c89b42; padding: 15px; border-radius: 10px; margin-bottom: 15px; }
        .card-comentario .estrellas { color: #ffc107; font-size: 1.2rem; }
        .card-comentario .fecha { font-size: 0.8rem; color: #888; float: right; }
        .card-comentario p { margin-top: 10px; color: #e0e0e0; font-size: 0.95rem; line-height: 1.5; }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="nav-izquierda">
            <a href="javascript:window.history.back();" class="btn-volver">
                <ion-icon name="arrow-back-outline"></ion-icon> Volver
            </a>
        </div>
        <div class="nav-derecha"><h2>SGPP</h2></div>
    </nav>

    <main>
        <section class="columna-principal panel-cristal" style="max-width: 800px; margin: 0 auto; width: 100%;">
            
            <div class="perfil-header">
                <?php if (!empty($empresa['logo_empresa'])): ?>
                    <img src="../<?php echo htmlspecialchars($empresa['logo_empresa']); ?>" alt="Logo" class="logo-grande">
                <?php else: ?>
                    <div class="logo-grande" style="display:flex; justify-content:center; align-items:center;">
                        <ion-icon name="business" style="font-size: 3rem; color: #c89b42;"></ion-icon>
                    </div>
                <?php endif; ?>
                
                <div>
                    <h1 style="color: #fff; margin: 0; font-size: 2rem;"><?php echo htmlspecialchars($empresa['nombre']); ?></h1>
                    <p style="color: #ccc; margin: 5px 0;"><ion-icon name="briefcase-outline"></ion-icon> <?php echo htmlspecialchars($empresa['sector']); ?> | <ion-icon name="location-outline"></ion-icon> <?php echo htmlspecialchars($empresa['ubicacion']); ?></p>
                    
                    <div class="estrellas-promedio">
                        <span class="numero-promedio"><?php echo $empresa['promedio']; ?></span>
                        <ion-icon name="star"></ion-icon>
                        <span style="font-size: 1rem; color: #aaa; margin-left: 10px;">(Basado en <?php echo $empresa['total_resenas']; ?> reseñas)</span>
                    </div>
                </div>
            </div>

            <hr style="border: 1px solid rgba(200, 155, 66, 0.3); margin-bottom: 20px;">

            <h2 style="color: #c89b42; margin-bottom: 20px;">Experiencia de los estudiantes</h2>

            <?php if (empty($comentarios)): ?>
                <div style="text-align: center; padding: 30px; background: rgba(0,0,0,0.2); border-radius: 10px;">
                    <ion-icon name="chatbubbles-outline" style="font-size: 3rem; color: #888;"></ion-icon>
                    <p style="color: #ccc; margin-top: 10px;">Aún no hay reseñas para esta empresa. ¡Sé el primero en calificarla cuando termines tus prácticas!</p>
                </div>
            <?php else: ?>
                <?php foreach ($comentarios as $comentario): ?>
                    <div class="card-comentario">
                        <span class="fecha"><?php echo date("d/m/Y", strtotime($comentario['fecha_evaluacion'])); ?></span>
                        <div class="estrellas">
                            <?php 
                            // Imprimir estrellas amarillas
                            for ($i = 1; $i <= 5; $i++) {
                                echo $i <= $comentario['calificacion'] ? '<ion-icon name="star"></ion-icon>' : '<ion-icon name="star-outline"></ion-icon>';
                            }
                            ?>
                        </div>
                        <p><?php echo nl2br(htmlspecialchars($comentario['comentario'])); ?></p>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>

        </section>
    </main>

    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>
</html>