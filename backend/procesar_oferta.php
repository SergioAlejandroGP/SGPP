//procesar_oferta
<?php
require_once __DIR__ . '/../bootstrap.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] !== 'empresa') {
    header("Location: ../index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id_empresa  = (int)$_SESSION['usuario_id'];
    $titulo      = trim($_POST['titulo_vacante']);
    $area        = trim($_POST['area_asignada']);
    $facultad    = trim($_POST['facultad_requerida']);
    $vacantes    = (int)$_POST['vacantes_disponibles'];
    $horario     = trim($_POST['horario']);
    $modalidad   = trim($_POST['modalidad']);
    $apoyo       = trim($_POST['apoyo_economico']);
    $requisitos  = trim($_POST['requisitos_extra']);
    $descripcion = trim($_POST['descripcion_completa']);

    $ruta_bd = null;
    if (isset($_FILES['imagen_promocional']) && $_FILES['imagen_promocional']['error'] === UPLOAD_ERR_OK) {
        $extensiones_validas = ['jpg', 'jpeg', 'png', 'webp'];
        $ext = strtolower(pathinfo($_FILES['imagen_promocional']['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, $extensiones_validas)) {
            $_SESSION['mensaje'] = "Error: Solo se permiten imágenes JPG, PNG o WEBP.";
            header("Location: ...");
            exit();
        }

        // Verificar que el contenido real del archivo sea una imagen
        $info = getimagesize($_FILES['imagen_promocional']['tmp_name']);
        if ($info === false) {
            $_SESSION['mensaje'] = "Error: El archivo no es una imagen válida.";
            header("Location: ...");
            exit();
        }

        if ($_FILES['imagen_promocional']['size'] > 2 * 1024 * 1024) {
            $_SESSION['mensaje'] = "Error: La imagen no debe superar 2MB.";
            header("Location: ...");
            exit();
        }

        // Nombre único aleatorio (antes usaba time() + nombre original, predecible y sin sanitizar)
        $nombre_unico = "oferta_" . $id_empresa . "_" . bin2hex(random_bytes(8)) . "." . $ext;
        $ruta_destino = __DIR__ . "/../assets/uploads/" . $nombre_unico;

        if (move_uploaded_file($_FILES['imagen_promocional']['tmp_name'], $ruta_destino)) {
            $ruta_bd = "assets/uploads/" . $nombre_unico;
        }
    }

    DB::insert(
        "INSERT INTO ofertas_practicas
            (id_empresa, titulo_vacante, descripcion_completa, area_asignada,
             facultad_requerida, vacantes_disponibles, horario, modalidad,
             apoyo_economico, requisitos_extra, ruta_imagen_promocional)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
        "issssisssss",
        $id_empresa, $titulo, $descripcion, $area,
        $facultad, $vacantes, $horario, $modalidad,
        $apoyo, $requisitos, $ruta_bd
    );

    $_SESSION['mensaje'] = "¡Oferta publicada exitosamente!";
    header("Location: ../pages/inicioEmpresa.php");
    exit();
}
?>
