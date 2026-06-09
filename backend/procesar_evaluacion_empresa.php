<?php
// backend/procesar_evaluacion_empresa.php

require_once __DIR__ . '/../bootstrap.php';

// Validar que solo un alumno pueda ejecutar esto
if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] !== 'alumno') {
    exit("Acceso denegado.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id_solicitud = (int)$_POST['id_solicitud'];
    $id_empresa   = (int)$_POST['id_empresa'];
    $id_alumno    = (int)$_SESSION['usuario_id'];
    $calificacion = (int)$_POST['calificacion'];
    $comentario   = trim($_POST['comentario']);

    // Verificación extra de seguridad (evitar inyección directa por Postman)
    if ($calificacion < 1 || $calificacion > 5) {
        $_SESSION['mensaje'] = "Error: La calificación no es válida.";
        header("Location: ../pages/mis_postulaciones.php");
        exit();
    }

    // Insertar en la base de datos
    try {
        DB::insert(
            "INSERT INTO evaluaciones_empresa (id_solicitud, id_alumno, id_empresa, calificacion, comentario)
             VALUES (?, ?, ?, ?, ?)",
            "iiiis", $id_solicitud, $id_alumno, $id_empresa, $calificacion, $comentario
        );

        $_SESSION['mensaje'] = "¡Gracias por tu evaluación! Has ayudado a enriquecer la comunidad del SGPP.";
        header("Location: ../pages/mis_postulaciones.php");
        exit();

    } catch (Exception $e) {
        $_SESSION['mensaje'] = "Hubo un error al guardar tu evaluación. Intenta nuevamente.";
        header("Location: ../pages/mis_postulaciones.php");
        exit();
    }
} else {
    header("Location: ../pages/mis_postulaciones.php");
    exit();
}
?>