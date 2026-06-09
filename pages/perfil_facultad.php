<?php
require_once '../bootstrap.php';

// Solo las empresas pueden ver la reputación de las facultades
if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] !== 'empresa') {
    header("Location: ../index.php");
    exit();
}

// Recibimos el nombre exacto de la facultad por la URL
$nombre_facultad = trim($_GET['nombre'] ?? '');

if ($nombre_facultad === '') {
    $_SESSION['mensaje'] = "Facultad no especificada.";
    header("Location: inicioEmpresa.php");
    exit();
}

// 1. Obtener el promedio general de esta facultad
$reputacion = DB::fetchOne(
    "SELECT COUNT(id_evaluacion) AS total_resenas,
            IFNULL(ROUND(AVG(calificacion), 1), 0) AS promedio
     FROM evaluaciones_facultad
     WHERE facultad = ?",
    "s", $nombre_facultad
);

// 2. Obtener la lista de comentarios de las empresas
$comentarios = DB::fetchAll(
    "SELECT ev.calificacion, ev.comentario, ev.fecha_evaluacion, e.nombre AS nombre_empresa
     FROM evaluaciones_facultad ev
     INNER JOIN empresa e ON ev.id_empresa = e.id
     WHERE ev.facultad = ?
     ORDER BY ev.fecha_evaluacion DESC",
    "s", $nombre_facultad
);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reputación de Facultad - SGPP</title>
    <link rel="stylesheet" href="../css/detalle_oferta.css">
    <style>
        .perfil-header { text-align: center; margin-bottom: 30px; }
        .icono-facultad { font-size: 5rem; color: #c89b42; margin-bottom: 10px; }
        .estrellas-promedio { color: #ffc107; font-size: 1.5rem; display: flex; justify-content: center; align-items: center; gap: 5px; margin-top: 10px; }
        .numero-promedio { font-size: 2.5rem; font-weight: bold; color: #fff; }
        
        .card-comentario { background: rgba(0, 0, 0, 0.4); border-left: 4px solid #c89b42; padding: 15px; border-radius: 10px; margin-bottom: 15px; text-align: left;}
        .card-comentario .estrellas { color: #ffc107; font-size: 1.2rem; }
        .card-comentario .empresa-nombre { font-weight: bold; color: #c89b42; font-size: 1rem; margin-bottom: 5px; display: block;}
        .card-comentario .fecha { font-size: 0.8rem; color: #888; float: right; }
        .card-comentario p { margin-top: 5px; color: #e0e0e0; font-size: 0.95rem; line-height: 1.5; }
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
                <ion-icon name="library-outline" class="icono-facultad"></ion-icon>
                <h1 style="color: #fff; margin: 0; font-size: 2rem;"><?php echo htmlspecialchars($nombre_facultad); ?></h1>
                
                <div class="estrellas-promedio">
                    <span class="numero-promedio"><?php echo $reputacion['promedio']; ?></span>
                    <ion-icon name="star"></ion-icon>
                </div>
                <p style="font-size: 1rem; color: #aaa; margin-top: 5px;">(Basado en <?php echo $reputacion['total_resenas']; ?> evaluaciones de empresas)</p>
            </div>

            <hr style="border: 1px solid rgba(200, 155, 66, 0.3); margin-bottom: 20px;">

            <h2 style="color: #c89b42; margin-bottom: 20px; text-align: left;">Comentarios del Sector Empresarial</h2>

            <?php if (empty($comentarios)): ?>
                <div style="text-align: center; padding: 30px; background: rgba(0,0,0,0.2); border-radius: 10px;">
                    <ion-icon name="document-text-outline" style="font-size: 3rem; color: #888;"></ion-icon>
                    <p style="color: #ccc; margin-top: 10px;">Aún no hay evaluaciones para esta facultad. ¡Evalúa a sus alumnos al finalizar las prácticas!</p>
                </div>
            <?php else: ?>
                <?php foreach ($comentarios as $comentario): ?>
                    <div class="card-comentario">
                        <span class="fecha"><?php echo date("d/m/Y", strtotime($comentario['fecha_evaluacion'])); ?></span>
                        <span class="empresa-nombre"><ion-icon name="business-outline"></ion-icon> <?php echo htmlspecialchars($comentario['nombre_empresa']); ?></span>
                        <div class="estrellas">
                            <?php 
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