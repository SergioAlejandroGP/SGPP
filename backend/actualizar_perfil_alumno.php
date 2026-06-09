<?php
require_once __DIR__ . '/../bootstrap.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] !== 'alumno') {
    header("Location: ../index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id_alumno = (int)$_SESSION['usuario_id'];
    $telefono  = trim($_POST['telefono']);
    $facultad  = trim($_POST['facultad']);
    $carrera   = trim($_POST['carrera']);

    $ruta_foto_bd = null;
    if (isset($_FILES['nueva_foto']) && $_FILES['nueva_foto']['error'] === UPLOAD_ERR_OK) {
        $extensiones_validas = ['jpg', 'jpeg', 'png', 'webp'];
        $ext = strtolower(pathinfo($_FILES['nueva_foto']['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, $extensiones_validas)) {
            $_SESSION['mensaje'] = "Error: Solo se permiten imágenes JPG, PNG o WEBP.";
            header("Location: ...");
            exit();
        }

        // Verificar que el contenido real del archivo sea una imagen válida
        $info = getimagesize($_FILES['nueva_foto']['tmp_name']);
        if ($info === false) {
            $_SESSION['mensaje'] = "Error: El archivo no es una imagen válida.";
            header("Location: ...");
            exit();
        }

        if ($_FILES['nueva_foto']['size'] > 2 * 1024 * 1024) {
            $_SESSION['mensaje'] = "Error: La imagen no debe superar 2MB.";
            header("Location: ...");
            exit();
        }

        // Nombre único con bytes aleatorios (igual que en procesar_registro.php)
        $nombre_archivo = "alumno_" . $id_alumno . "_" . bin2hex(random_bytes(8)) . "." . $ext;
        $ruta_subida    = __DIR__ . "/../assets/uploads/" . $nombre_archivo;

        if (move_uploaded_file($_FILES['nueva_foto']['tmp_name'], $ruta_subida)) {
            $ruta_foto_bd = "assets/uploads/" . $nombre_archivo;
        }
    }

    // --- Currículum ---
    $ruta_cv_bd = null;
    if (isset($_FILES['nuevo_cv']) && $_FILES['nuevo_cv']['error'] === UPLOAD_ERR_OK) {
        if (mime_content_type($_FILES['nuevo_cv']['tmp_name']) !== 'application/pdf') {
            $_SESSION['mensaje'] = "Error: El archivo debe ser PDF.";
            header("Location: ...");
            exit();
        }

        if ($_FILES['nuevo_cv']['size'] > 5 * 1024 * 1024) {
            $_SESSION['mensaje'] = "Error: El PDF no debe superar 5MB.";
            header("Location: ...");
            exit();
        }

        $nombre_cv   = "cv_" . $id_alumno . "_" . bin2hex(random_bytes(8)) . ".pdf";
        $ruta_subida = __DIR__ . "/../assets/uploads/cvs/" . $nombre_cv;

        if (move_uploaded_file($_FILES['nuevo_cv']['tmp_name'], $ruta_subida)) {
            $ruta_cv_bd = "assets/uploads/cvs/" . $nombre_cv;
        }
    }

    // Construir la query dinámicamente
    $campos = "telefono = ?, facultad = ?, carrera = ?";
    $tipos  = "sss";
    $params = [$telefono, $facultad, $carrera];

    if ($ruta_foto_bd !== null) {
        $campos .= ", foto_alumno = ?";
        $tipos  .= "s";
        $params[] = $ruta_foto_bd;
    }

    if ($ruta_cv_bd !== null) {
        $campos .= ", cv_alumno = ?";
        $tipos  .= "s";
        $params[] = $ruta_cv_bd;
    }

    .
    $nueva_password = $_POST['nueva_password'] ?? '';
    if (!empty($nueva_password)) {
        if (strlen($nueva_password) < 8) {
            $_SESSION['mensaje'] = "Error: La contraseña debe tener al menos 8 caracteres.";
            header("Location: ...");
            exit();
        }
        $hash = password_hash($nueva_password, PASSWORD_DEFAULT);
        $campos .= ", password = ?";
        $tipos  .= "s";
        $params[] = $hash;
    }

    $tipos  .= "i";
    $params[] = $id_alumno;

    DB::query("UPDATE alumnos SET $campos WHERE id = ?", $tipos, ...$params);
    $_SESSION['mensaje'] = "¡Perfil actualizado correctamente!";
    header("Location: ../pages/perfilAlumno.php");
    exit();
}
?>
