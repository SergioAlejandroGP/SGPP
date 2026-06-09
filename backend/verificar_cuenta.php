<?php
// backend/verificar_cuenta.php

require_once __DIR__ . '/../bootstrap.php';

// ── 1. Obtener y validar el token ─────────────────────────────────────────────
$token = trim($_GET['token'] ?? '');

// Verificar que el token tenga el formato correcto (32 caracteres hexadecimales)
if (!preg_match('/^[a-f0-9]{32}$/', $token)) {
    mostrarError('El enlace de verificación no es válido.');
}

// ── 2. Buscar el token en la tabla de alumnos ─────────────────────────────────
// Se verifica también que el token no haya expirado (48 horas).
// Requiere columna: token_verificacion_expira DATETIME NULL en tabla alumnos.
$alumno = DB::fetchOne(
    "SELECT id, estatus, token_verificacion_expira FROM alumnos WHERE codigo_verificacion = ?",
    "s", $token
);

if ($alumno) {
    if ($alumno['estatus'] == 1) {
        mostrarMensaje(
            'Cuenta ya verificada',
            'Tu cuenta ya había sido activada anteriormente. Puedes iniciar sesión.',
            'success'
        );
    }

    // Verificar expiración del token (si la columna existe y tiene valor)
    if (
        !empty($alumno['token_verificacion_expira']) &&
        strtotime($alumno['token_verificacion_expira']) < time()
    ) {
        DB::query(
            "UPDATE alumnos SET codigo_verificacion = NULL, token_verificacion_expira = NULL WHERE id = ?",
            "i", $alumno['id']
        );
        mostrarError('El enlace de verificación ha expirado. Solicita el reenvío del correo de activación.');
    }

    // Activar la cuenta del alumno
    DB::query(
        "UPDATE alumnos SET estatus = 1, codigo_verificacion = NULL, token_verificacion_expira = NULL WHERE id = ?",
        "i", $alumno['id']
    );

    mostrarMensaje(
        '¡Cuenta activada!',
        '¡Tu cuenta ha sido verificada exitosamente! Ya puedes iniciar sesión.',
        'success'
    );
}

// ── 3. Buscar el token en la tabla de empresa ─────────────────────────────────
// Requiere columna: token_verificacion_expira DATETIME NULL en tabla empresa.
$empresa = DB::fetchOne(
    "SELECT id, estatus, token_verificacion_expira FROM empresa WHERE codigo_verificacion = ?",
    "s", $token
);

if ($empresa) {
    if ($empresa['estatus'] == 1) {
        mostrarMensaje(
            'Cuenta ya verificada',
            'Tu cuenta ya había sido activada anteriormente. Está pendiente de aprobación por un administrador.',
            'success'
        );
    }

    // Verificar expiración del token
    if (
        !empty($empresa['token_verificacion_expira']) &&
        strtotime($empresa['token_verificacion_expira']) < time()
    ) {
        DB::query(
            "UPDATE empresa SET codigo_verificacion = NULL, token_verificacion_expira = NULL WHERE id = ?",
            "i", $empresa['id']
        );
        mostrarError('El enlace de verificación ha expirado. Solicita el reenvío del correo de activación.');
    }

    // Activar el estatus de verificación de correo
    // (aprobado_admin sigue en 0 hasta que el admin apruebe)
    DB::query(
        "UPDATE empresa SET estatus = 1, codigo_verificacion = NULL, token_verificacion_expira = NULL WHERE id = ?",
        "i", $empresa['id']
    );

    mostrarMensaje(
        '¡Correo verificado!',
        'Tu correo ha sido verificado. Tu cuenta está siendo revisada por un administrador. Te avisaremos cuando sea aprobada.',
        'pendiente'
    );
}

// ── 4. Si no se encontró en ninguna tabla ─────────────────────────────────────
mostrarError('El enlace de verificación no es válido o ya fue usado.');

// ── Funciones auxiliares ──────────────────────────────────────────────────────
function mostrarMensaje(string $titulo, string $mensaje, string $tipo): never {
    $colores = [
        'success'   => '#2e7d32',
        'pendiente' => '#c89b42',
        'error'     => '#3b0d18',
    ];
    $color = $colores[$tipo] ?? '#333';

    echo "<!DOCTYPE html>
    <html lang='es'>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>Verificación de cuenta - SGPP</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                display: flex;
                justify-content: center;
                align-items: center;
                min-height: 100vh;
                margin: 0;
                background: #f5f5f5;
            }
            .caja {
                background: white;
                border: 2px solid {$color};
                border-radius: 12px;
                padding: 40px;
                max-width: 480px;
                text-align: center;
                box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            }
            h2 { color: {$color}; margin-bottom: 16px; }
            p  { color: #555; line-height: 1.6; }
            a  {
                display: inline-block;
                margin-top: 24px;
                background: {$color};
                color: white;
                padding: 12px 28px;
                border-radius: 6px;
                text-decoration: none;
                font-weight: bold;
            }
            a:hover { opacity: 0.9; }
        </style>
    </head>
    <body>
        <div class='caja'>
            <h2>{$titulo}</h2>
            <p>{$mensaje}</p>
            <a href='../index.php'>Ir al inicio</a>
        </div>
    </body>
    </html>";
    exit();
}

function mostrarError(string $mensaje): never {
    mostrarMensaje('Error de verificación', $mensaje, 'error');
}
