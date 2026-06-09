<?php
// backend/procesar_finalizacion.php

require_once __DIR__ . '/../bootstrap.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] !== 'empresa') {
    exit("Acceso denegado.");
}

function subirCartaFinal(string $campo, string $prefijo): ?string {
    if (!isset($_FILES[$campo]) || $_FILES[$campo]['error'] !== UPLOAD_ERR_OK) {
        return null;
    }
    
    $ext = strtolower(pathinfo($_FILES[$campo]['name'], PATHINFO_EXTENSION));
    if ($ext !== 'pdf') {
        $_SESSION['mensaje'] = "Error: El archivo debe ser estrictamente en formato PDF.";
        return null;
    }
    
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeReal = finfo_file($finfo, $_FILES[$campo]['tmp_name']);
    finfo_close($finfo);

    if ($mimeReal !== 'application/pdf') {
        $_SESSION['mensaje'] = "Error: El contenido del archivo no es un PDF válido.";
        return null;
    }
    
    if ($_FILES[$campo]['size'] > 4 * 1024 * 1024) {
        $_SESSION['mensaje'] = "Error: El documento PDF no debe superar los 4MB.";
        return null;
    }

    $nombre_unico = $prefijo . "_" . bin2hex(random_bytes(10)) . ".pdf";
    $directorio_destino = __DIR__ . "/../assets/uploads/cartas_finales/";
    
    if (!is_dir($directorio_destino)) { 
        mkdir($directorio_destino, 0755, true); 
    }

    $ruta_completa = $directorio_destino . $nombre_unico;
    if (move_uploaded_file($_FILES[$campo]['tmp_name'], $ruta_completa)) {
        return "assets/uploads/cartas_finales/" . $nombre_unico;
    }
    
    $_SESSION['mensaje'] = "Error al guardar el archivo en el servidor.";
    return null;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id_solicitud = (int)$_POST['id_solicitud'];
    $id_empresa   = (int)$_SESSION['usuario_id'];
    
    // Variables de la evaluación al alumno
    $desempeno    = trim($_POST['desempeno']);
    $habilidad    = trim($_POST['habilidad']);
    $comentarios  = trim($_POST['comentarios']);
    
    // Variables de la evaluación a la facultad (NUEVO)
    $calif_facultad  = (int)$_POST['calificacion_facultad'];
    $coment_facultad = trim($_POST['comentario_facultad']);

    $opcion_carta = $_POST['opcion_carta'] ?? 'automatica';

    // Añadimos a.facultad a la consulta
    $datos = DB::fetchOne(
        "SELECT s.id_alumno, a.nombre, a.ape_pat, a.ape_mat, a.correo AS correo_alumno, a.facultad,
                e.nombre AS nombre_empresa, e.logo_empresa, o.titulo_vacante
         FROM solicitudes s
         INNER JOIN alumnos a ON s.id_alumno = a.id
         INNER JOIN ofertas_practicas o ON s.id_oferta = o.id_oferta
         INNER JOIN empresa e ON o.id_empresa = e.id
         WHERE s.id_solicitud = ? AND o.id_empresa = ?",
        "ii", $id_solicitud, $id_empresa
    );

    if (!$datos) {
        $_SESSION['mensaje'] = "Error: No se encontró la información o no tienes permisos.";
        header("Location: ../pages/alumnos_confirmados.php");
        exit();
    }

    $ruta_bd = '';
    $ruta_pdf_fisica = '';

    if ($opcion_carta === 'manual') {
        $ruta_bd = subirCartaFinal('carta_manual', 'carta_manual_' . $id_solicitud);
        
        if (!$ruta_bd) {
            if (!isset($_SESSION['mensaje'])) {
                $_SESSION['mensaje'] = "Debes adjuntar el documento PDF.";
            }
            header("Location: ../pages/evaluar_alumno.php?id=" . $id_solicitud);
            exit();
        }
        $ruta_pdf_fisica = __DIR__ . '/../' . $ruta_bd;

    } else {
        $nombre_completo = $datos['nombre'] . " " . $datos['ape_pat'] . " " . $datos['ape_mat'];
        $fecha_actual    = date("d/m/Y");

        $pdf = new \FPDF();
        $pdf->AddPage();
        $pdf->SetFont('Arial', 'B', 16);

        if (!empty($datos['logo_empresa']) && file_exists(__DIR__ . '/../' . $datos['logo_empresa'])) {
            $pdf->Image(__DIR__ . '/../' . $datos['logo_empresa'], 10, 10, 30);
        }

        $pdf->Cell(0, 20, utf8_decode('CARTA DE TERMINACIÓN DE PRÁCTICAS'), 0, 1, 'C');
        $pdf->Ln(20);
        $pdf->SetFont('Arial', '', 12);

        $text = "A QUIEN CORRESPONDA:\n\n" .
                "Por medio de la presente, la empresa " . $datos['nombre_empresa'] .
                " hace constar que el alumno(a) " . $nombre_completo .
                " ha concluido satisfactoriamente su periodo de prácticas profesionales desempeñando el cargo de " .
                $datos['titulo_vacante'] . ".\n\n" .
                "Durante este periodo, el alumno demostró un desempeño calificado como " . $desempeno .
                "/5, destacando principalmente en la habilidad de " . $habilidad . ".\n\n" .
                "Comentarios adicionales:\n" . $comentarios . "\n\n" .
                "Se extiende la presente para los fines legales y académicos que al interesado convengan, a los " . $fecha_actual . ".";

        $pdf->MultiCell(0, 10, utf8_decode($text));
        $pdf->Ln(30);
        $pdf->Cell(0, 10, "__________________________", 0, 1, 'C');
        $pdf->Cell(0, 10, utf8_decode($datos['nombre_empresa']), 0, 1, 'C');

        $carpeta_cartas = __DIR__ . '/../assets/uploads/cartas_finales/';
        if (!file_exists($carpeta_cartas)) {
            mkdir($carpeta_cartas, 0755, true); 
        }

        $nombre_archivo = "carta_final_" . $id_solicitud . "_" . bin2hex(random_bytes(8)) . ".pdf";
        $ruta_pdf_fisica = $carpeta_cartas . $nombre_archivo;
        $ruta_bd        = "assets/uploads/cartas_finales/" . $nombre_archivo;

        $pdf->Output('F', $ruta_pdf_fisica);
    }

    // --- GUARDAR EN LA BASE DE DATOS ---
    
    // 1. Actualizar el estatus de la solicitud a 3 (Finalizado)
    DB::query(
        "UPDATE solicitudes SET estatus = 3, ruta_carta_final = ? WHERE id_solicitud = ?",
        "si", $ruta_bd, $id_solicitud
    );

    // 2. Insertar la evaluación de la facultad (NUEVO PASO)
    DB::insert(
        "INSERT INTO evaluaciones_facultad (id_solicitud, id_empresa, facultad, calificacion, comentario)
         VALUES (?, ?, ?, ?, ?)",
        "iisis", $id_solicitud, $id_empresa, $datos['facultad'], $calif_facultad, $coment_facultad
    );

    // --- ENVIAR CORREO AL ALUMNO ---
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = $_ENV['SMTP_USER'];
        $mail->Password   = $_ENV['SMTP_PASS'];
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port       = 465;
        $mail->setFrom($_ENV['SMTP_USER'], 'SGPP UMICH');
        $mail->addAddress($datos['correo_alumno']);
        $mail->isHTML(true);
        $mail->Subject = utf8_decode('¡Felicidades! Has finalizado tus prácticas profesionales');
        $mail->Body    = "Hola <b>" . htmlspecialchars($datos['nombre']) . "</b>,<br><br>Adjuntamos tu carta oficial de terminación de prácticas generada por <b>" . htmlspecialchars($datos['nombre_empresa']) . "</b>. <br><br>Por favor, ingresa al SGPP para descargarla y evaluar tu experiencia con la empresa. ¡Mucho éxito en tu carrera profesional!";
        
        if (file_exists($ruta_pdf_fisica)) {
            $mail->addAttachment($ruta_pdf_fisica);
        }
        
        $mail->send();

        $_SESSION['mensaje'] = "¡Prácticas finalizadas! Se ha enviado la carta y tu evaluación de la facultad ha sido guardada.";
        header("Location: ../pages/alumnos_confirmados.php");
        exit();
        
    } catch (Exception $e) {
        $_SESSION['mensaje'] = "Evaluación guardada y alumno liberado, pero hubo un error al enviar el correo con el PDF.";
        header("Location: ../pages/alumnos_confirmados.php");
        exit();
    }
}
?>