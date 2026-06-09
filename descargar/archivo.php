<?php
// descargar/archivo.php

require_once __DIR__ . '/../bootstrap.php';

// ── 1. Verificar que el usuario esté logueado ─────────────────────────────────
if (empty($_SESSION['usuario_id']) || empty($_SESSION['rol'])) {
    http_response_code(403);
    die('Acceso denegado. Debes iniciar sesión.');
}

$usuario_id = (int) $_SESSION['usuario_id'];
$rol        = $_SESSION['rol'];

// ── 2. Obtener el archivo solicitado ──────────────────────────────────────────
$archivo = $_GET['archivo'] ?? '';

// Limpiar barra inicial
$archivo = ltrim($archivo, '/');

// Solo permitir rutas dentro de assets/uploads/
if (!str_starts_with($archivo, 'assets/uploads/')) {
    http_response_code(403);
    die('Ruta no permitida.');
}

$ruta_completa = __DIR__ . '/../' . $archivo;

// ── 3. Verificar que el archivo existe ────────────────────────────────────────
if (!file_exists($ruta_completa)) {
    http_response_code(404);
    die('Archivo no encontrado.');
}

// ── 3b. Validar con realpath() para prevenir Path Traversal ──────────────────
$ruta_real = realpath($ruta_completa);
$base_real = realpath(__DIR__ . '/../assets/uploads/');

if ($ruta_real === false || $base_real === false || !str_starts_with($ruta_real, $base_real . DIRECTORY_SEPARATOR)) {
    http_response_code(403);
    die('Ruta no permitida.');
}

// ── 4. Verificar permisos según el tipo de archivo ───────────────────────────
$tiene_permiso = false;

// CVs: solo el propio alumno, empresas y admin pueden verlos
if (str_contains($archivo, '/cvs/')) {
    if ($rol === 'admin') {
        $tiene_permiso = true;
    } elseif ($rol === 'empresa') {
        $tiene_permiso = DB::existe(
            "SELECT s.id_solicitud FROM solicitudes s
             JOIN ofertas_practicas o ON s.id_oferta = o.id_oferta
             JOIN alumnos a ON s.id_alumno = a.id
             WHERE o.id_empresa = ? AND a.cv_alumno = ?",
            "is", $usuario_id, $archivo
        );
    } elseif ($rol === 'alumno') {
        $tiene_permiso = DB::existe(
            "SELECT id FROM alumnos WHERE id = ? AND cv_alumno = ?",
            "is", $usuario_id, $archivo
        );
    }
}

// Actas constitutivas: solo admin
elseif (str_contains($archivo, '/actas/')) {
    $tiene_permiso = ($rol === 'admin');
}

// Cartas finales: el alumno dueño y admin
elseif (str_contains($archivo, '/cartas_finales/')) {
    if ($rol === 'admin') {
        $tiene_permiso = true;
    } elseif ($rol === 'alumno') {
        // ✅ CORRECCIÓN: La tabla 'finalizaciones' no existe en el proyecto.
        // Las cartas se guardan en solicitudes.ruta_carta_final.
        $tiene_permiso = DB::existe(
            "SELECT id_solicitud FROM solicitudes
             WHERE id_alumno = ? AND ruta_carta_final = ?",
            "is", $usuario_id, $archivo
        );
    }
}

// Fotos de perfil y logos: cualquier usuario logueado puede verlos
elseif (
    str_contains($archivo, 'alumno_') ||
    str_contains($archivo, 'logo_')
) {
    $tiene_permiso = true;
}

// ── 5. Denegar si no tiene permiso ───────────────────────────────────────────
if (!$tiene_permiso) {
    http_response_code(403);
    die('No tienes permiso para acceder a este archivo.');
}

// ── 6. Entregar el archivo de forma segura ───────────────────────────────────
$extension = strtolower(pathinfo($ruta_completa, PATHINFO_EXTENSION));

$tipos_mime = [
    'pdf'  => 'application/pdf',
    'jpg'  => 'image/jpeg',
    'jpeg' => 'image/jpeg',
    'png'  => 'image/png',
    'webp' => 'image/webp',
];

$mime = $tipos_mime[$extension] ?? 'application/octet-stream';

header('Content-Type: ' . $mime);
header('Content-Disposition: inline; filename="' . basename($ruta_completa) . '"');
header('Content-Length: ' . filesize($ruta_completa));
header('X-Content-Type-Options: nosniff');

readfile($ruta_completa);
exit();
