<?php
require_once __DIR__ . '/../bootstrap.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] !== 'empresa') {
    header("Location: ../index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id_empresa = (int)$_SESSION['usuario_id'];
    $telefono   = trim($_POST['telefono']);
    $sector     = trim($_POST['sector']);
    $ubicacion  = trim($_POST['ubicacion']);

    $ruta_logo_bd = null;
    if (isset($_FILES['nuevo_logo']) && $_FILES['nuevo_logo']['error'] === UPLOAD_ERR_OK) {
        $extensiones_validas = ['jpg', 'jpeg', 'png', 'webp'];
        $ext = strtolower(pathinfo($_FILES['nuevo_logo']['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, $extensiones_validas)) {
            $_SESSION['mensaje'] = "Error: Solo se permiten imágenes JPG, PNG o WEBP.";
            header("Location: ...");
            exit();
        }

        $info = getimagesize($_FILES['nuevo_logo']['tmp_name']);
        if ($info === false) {
            $_SESSION['mensaje'] = "Error: El archivo no es una imagen válida.";
            header("Location: ...");
            exit();
        }

        if ($_FILES['nuevo_logo']['size'] > 2 * 1024 * 1024) {
            $_SESSION['mensaje'] = "Error: El PDF no debe superar 2MB.";
            header("Location: ...");
            exit();
        }

        $nombre_archivo = "logo_upd_" . $id_empresa . "_" . bin2hex(random_bytes(8)) . "." . $ext;
        $ruta_subida    = __DIR__ . "/../assets/uploads/" . $nombre_archivo;

        if (move_uploaded_file($_FILES['nuevo_logo']['tmp_name'], $ruta_subida)) {
            $ruta_logo_bd = "assets/uploads/" . $nombre_archivo;
        }
    }

    $campos = "telefono = ?, sector = ?, ubicacion = ?";
    $tipos  = "sss";
    $params = [$telefono, $sector, $ubicacion];

    if ($ruta_logo_bd !== null) {
        $campos .= ", logo_empresa = ?";
        $tipos  .= "s";
        $params[] = $ruta_logo_bd;
    }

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
    $params[] = $id_empresa;

    DB::query("UPDATE empresa SET $campos WHERE id = ?", $tipos, ...$params);
    $_SESSION['mensaje'] = "¡Tu perfil ha sido actualizado con éxito!";
    header("Location: ../pages/perfilEmpresa.php");
    exit();
}
?>
