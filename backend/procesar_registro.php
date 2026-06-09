<?php
// backend/procesar_registro.php

require_once __DIR__ . '/../bootstrap.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../index.php");
    exit();
}

// ── Función para subir imágenes de forma segura ───────────────────────────────
function subirImagen(string $campo, string $prefijo): ?string {
    if (!isset($_FILES[$campo]) || $_FILES[$campo]['error'] !== UPLOAD_ERR_OK) {
        return null;
    }
    $extensiones_validas = ['jpg', 'jpeg', 'png', 'webp'];
    $ext = strtolower(pathinfo($_FILES[$campo]['name'], PATHINFO_EXTENSION));
    
    if (!in_array($ext, $extensiones_validas)) {
        echo "<script>alert('Error: Solo se permiten imágenes JPG, PNG o WEBP.'); window.history.back();</script>";
        exit();
    }
    
    $info = getimagesize($_FILES[$campo]['tmp_name']);
    if ($info === false) {
        echo "<script>alert('Error: El archivo no es una imagen válida.'); window.history.back();</script>";
        exit();
    }
    
    if ($_FILES[$campo]['size'] > 2 * 1024 * 1024) {
        echo "<script>alert('Error: La imagen no debe superar 2MB.'); window.history.back();</script>";
        exit();
    }
    
    $nombre_unico = $prefijo . "_" . bin2hex(random_bytes(8)) . "." . $ext;
    $ruta_destino = __DIR__ . "/../assets/uploads/" . $nombre_unico;
    
    if (move_uploaded_file($_FILES[$campo]['tmp_name'], $ruta_destino)) {
        return "assets/uploads/" . $nombre_unico;
    }
    return null;
}

// ── Función para subir PDFs de forma segura ───────────────────────────────────
function subirPDF(string $campo, string $prefijo): ?string {
    if (!isset($_FILES[$campo]) || $_FILES[$campo]['error'] !== UPLOAD_ERR_OK) {
        return null;
    }

    // 1. Validar extensión visual estricta
    $ext = strtolower(pathinfo($_FILES[$campo]['name'], PATHINFO_EXTENSION));
    if ($ext !== 'pdf') {
        echo "<script>alert('Error: El archivo debe ser estrictamente formato PDF.'); window.history.back();</script>";
        exit();
    }

    // 2. Validar tipo MIME real analizando el contenido del archivo
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeReal = finfo_file($finfo, $_FILES[$campo]['tmp_name']);
    finfo_close($finfo);

    if ($mimeReal !== 'application/pdf') {
        echo "<script>alert('Error: El contenido del archivo no corresponde a un PDF real.'); window.history.back();</script>";
        exit();
    }

    // 3. Limitar tamaño máximo (Ejemplo: 4MB)
    if ($_FILES[$campo]['size'] > 4 * 1024 * 1024) {
        echo "<script>alert('Error: El documento PDF no debe superar los 4MB.'); window.history.back();</script>";
        exit();
    }

    // 4. Generar nombre único impredecible
    $nombre_unico = $prefijo . "_" . bin2hex(random_bytes(16)) . ".pdf";
    $directorio_destino = __DIR__ . "/../assets/uploads/pdf/";
    
    if (!is_dir($directorio_destino)) {
        mkdir($directorio_destino, 0755, true);
    }

    $ruta_completa = $directorio_destino . $nombre_unico;

    if (move_uploaded_file($_FILES[$campo]['tmp_name'], $ruta_completa)) {
        return "assets/uploads/pdf/" . $nombre_unico;
    }

    return null;
}

// ── 1. Recepción y Validaciones Globales ──────────────────────────────────────
$rol    = $_POST['rol'] ?? '';
$correo = trim($_POST['correo'] ?? '');
$pass_raw = $_POST['pass'] ?? '';

if (strlen($pass_raw) < 8) {
    echo "<script>alert('Error: La contraseña debe tener al menos 8 caracteres.'); window.history.back();</script>";
    exit();
}
$pass = password_hash($pass_raw, PASSWORD_DEFAULT);

// ✅ PARCHE DE SEGURIDAD: Colisión de correos en las 3 tablas
$correo_duplicado = DB::fetchOne(
    "SELECT correo FROM alumnos WHERE correo = ?
     UNION
     SELECT correo FROM empresa WHERE correo = ?
     UNION
     SELECT correo FROM administradores WHERE correo = ?",
    "sss", $correo, $correo, $correo
);

if ($correo_duplicado) {
    echo "<script>alert('Error: Este correo electrónico ya se encuentra registrado en el sistema.'); window.history.back();</script>";
    exit();
}

// ── 2. Validaciones Específicas de Alumno ─────────────────────────────────────
if ($rol === 'alumno') {
    $matricula = trim($_POST['matricula'] ?? '');
    $telefono  = trim($_POST['tel_alumno'] ?? '');

    if (!preg_match('/^[a-zA-Z0-9._-]+@umich\.mx$/i', $correo)) {
        echo "<script>alert('Error: Solo se permiten correos institucionales @umich.mx.'); window.history.back();</script>";
        exit();
    }

    $partes_correo    = explode('@', $correo);
    $matricula_correo = $partes_correo[0];
    if (strtolower($matricula) !== strtolower($matricula_correo)) {
        echo "<script>alert('Error: La matrícula no coincide con el prefijo del correo institucional.'); window.history.back();</script>";
        exit();
    }

    if (!preg_match('/^[0-9]{10}$/', $telefono)) {
        echo "<script>alert('Error: El teléfono debe tener 10 dígitos.'); window.history.back();</script>";
        exit();
    }
}

// Variables para el Token de Verificación
$codigo_verificacion = bin2hex(random_bytes(16));
$token_expira_verif  = date("Y-m-d H:i:s", strtotime('+48 hours'));

// ── 3. Procesamiento según el Rol ─────────────────────────────────────────────
if ($rol === 'alumno') {
    $nombre     = trim($_POST['nombre_alumno']);
    $ape_pat    = trim($_POST['ape_pat']);
    $ape_mat    = trim($_POST['ape_mat']);
    $matricula  = trim($_POST['matricula']);
    $tel_alumno = trim($_POST['tel_alumno']);
    $facultad   = trim($_POST['facultad']);
    $carrera    = trim($_POST['carrera']);

    if (DB::existe("SELECT id FROM alumnos WHERE matricula = ?", "s", $matricula)) {
        echo "<script>alert('Error: La matrícula ya se encuentra registrada.'); window.history.back();</script>";
        exit();
    }

    // ✅ CORRECCIÓN: Llamadas a la función subirPDF con los 2 argumentos correctos
    $ruta_foto_bd = subirImagen('foto_alumno', 'alumno');
    $ruta_cv_bd   = subirPDF('cv_alumno', 'cv'); 

    DB::insert(
        "INSERT INTO alumnos
            (nombre, ape_pat, ape_mat, matricula, correo, password,
             telefono, facultad, carrera, foto_alumno, cv_alumno,
             estatus, codigo_verificacion, token_verificacion_expira)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 0, ?, ?)",
        "sssssssssssss",
        $nombre, $ape_pat, $ape_mat, $matricula, $correo, $pass,
        $tel_alumno, $facultad, $carrera, $ruta_foto_bd, $ruta_cv_bd,
        $codigo_verificacion, $token_expira_verif
    );

} elseif ($rol === 'empresa') {
    $nombre_empresa = trim($_POST['nombre_empresa']);
    $razon_social   = trim($_POST['razon_social']);
    $sector         = trim($_POST['sector']);
    $tel_empresa    = trim($_POST['tel_empresa']);
    $ubicacion      = trim($_POST['ubicacion']);
    $rfc            = strtoupper(trim($_POST['rfc']));

    if (!preg_match('/^[A-Z&Ñ]{3,4}[0-9]{6}[A-Z0-9]{3}$/', $rfc)) {
        echo "<script>alert('Error: El formato del RFC no es válido.'); window.history.back();</script>";
        exit();
    }

    // ✅ CORRECCIÓN: Llamadas a la función con los 2 argumentos correctos
    $ruta_logo_bd = subirImagen('logo_empresa', 'logo');
    $ruta_acta_bd = subirPDF('acta_cons', 'acta');

    DB::insert(
        "INSERT INTO empresa
            (nombre, rfc, razon_social, acta_cons, correo, password,
             sector, telefono, ubicacion, logo_empresa, estatus, codigo_verificacion,
             token_verificacion_expira)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 0, ?, ?)",
        "ssssssssssss",
        $nombre_empresa, $rfc, $razon_social, $ruta_acta_bd, $correo, $pass,
        $sector, $tel_empresa, $ubicacion, $ruta_logo_bd,
        $codigo_verificacion, $token_expira_verif
    );

} else {
    echo "<script>alert('Rol desconocido.'); window.history.back();</script>";
    exit();
}

// ── 4. Enviar Correo de Verificación ──────────────────────────────────────────
$link = $_ENV['APP_URL'] . "/backend/verificar_cuenta.php?token=" . urlencode($codigo_verificacion);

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
    $mail->addAddress($correo);
    $mail->isHTML(true);
    $mail->Subject = 'Verifica tu cuenta - SGPP';
    $mail->Body    = "
        <div style='font-family: Arial, sans-serif; border: 1px solid #c89b42; padding: 20px; border-radius: 10px; max-width: 500px; margin: 0 auto;'>
            <h2 style='color: #3b0d18; text-align: center;'>¡Bienvenido al SGPP!</h2>
            <p>Gracias por registrarte. Para activar tu cuenta haz clic en el botón:</p>
            <div style='text-align: center; margin: 30px 0;'>
                <a href='$link' style='background-color: #c89b42; color: white; padding: 12px 25px; text-decoration: none; border-radius: 5px; font-weight: bold; font-size: 16px;'>Activar mi cuenta</a>
            </div>
            <p style='font-size: 0.8rem; color: #888; text-align: center;'>Si el botón no funciona, copia y pega este enlace:<br><br>$link</p>
        </div>";

    $mail->send();
    // Aquí sí podemos usar el Flash Message porque redirige a index.php
    $_SESSION['mensaje'] = "¡Registro exitoso! Te hemos enviado un correo para activar tu cuenta.";
    header("Location: ../index.php");
    exit();
} catch (Exception $e) {
    $_SESSION['mensaje'] = "Registro guardado, pero hubo un error al enviar el correo. Contacta a soporte.";
    header("Location: ../index.php");
    exit();
}