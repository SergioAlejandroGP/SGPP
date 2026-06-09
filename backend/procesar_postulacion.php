//procesar_postulacion
<?php
require_once __DIR__ . '/../bootstrap.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] !== 'alumno') {
    header("Location: ../index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id_alumno = (int)$_SESSION['usuario_id'];
    $id_oferta = (int)$_POST['id_oferta'];
    DB::iniciarTransaccion();

    try {
        // Verificar si ya se postuló
        if (DB::existe(
            "SELECT id_solicitud FROM solicitudes WHERE id_alumno = ? AND id_oferta = ?",
            "ii", $id_alumno, $id_oferta
        )) {
            DB::revertir();
            $_SESSION['mensaje'] = "Ya te has postulado a esta vacante.";
            header("Location: ../pages/detalle_oferta.php");
            
            exit();
        }

        $oferta = DB::fetchOne(
            "SELECT vacantes_disponibles FROM ofertas_practicas WHERE id_oferta = ? FOR UPDATE",
            "i", $id_oferta
        );

        if (!$oferta || $oferta['vacantes_disponibles'] <= 0) {
            DB::revertir();
            $_SESSION['mensaje'] = "Lo sentimos, ya no hay lugares disponibles para esta vacante.";
            header("Location: ../pages/inicioAlumno.php");
            exit();
        }

        DB::insert(
            "INSERT INTO solicitudes (id_alumno, id_oferta, estatus) VALUES (?, ?, 0)",
            "ii", $id_alumno, $id_oferta
        );

        DB::confirmar();

            $_SESSION['mensaje'] = "¡Postulación enviada con éxito!";
            header("Location: ../pages/inicioAlumno.php");
            exit();
    } catch (Exception $e) {
        DB::revertir();
            $_SESSION['mensaje'] = "Error al procesar tu postulación. Intenta de nuevo.";
            header("Location: ../pages/inicioAlumno.php");
            exit();
        
    }
}
?>
