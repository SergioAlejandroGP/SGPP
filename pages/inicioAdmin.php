<?php
// Evitar que el navegador guarde la página en caché
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

require_once '../bootstrap.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

$empresas = DB::fetchAll(
    "SELECT id, nombre, razon_social, rfc, correo, telefono, sector, acta_cons
     FROM empresa
     WHERE aprobado_admin = 0
     ORDER BY id ASC"
);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración - SGPP</title>
    <link rel="stylesheet" href="../css/solicitudes_empresa.css">
    <style>
        .btn-pdf { background: #0a0038; color: #fff; padding: 8px 15px; border-radius: 5px; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; font-size: 0.9rem; }
        .btn-pdf:hover { background: #0a0038; }
        .navbar-admin { background-color: #0a0038; }
    </style>
</head>
<body>
    <nav class="navbar navbar-admin">
        <div class="nav-izquierda">
            <h2 style="color: #c89b42; font-family: 'Cabin Sketch';">SGPP Admin</h2>
        </div>
        <div class="nav-derecha">
            <a href="../backend/logout.php" class="btn-volver" style="color: #ff4d4d;">
                <ion-icon name="log-out-outline"></ion-icon> Cerrar Sesión
            </a>
        </div>
    </nav>

    <main>
        <div class="encabezado">
            <h1>Validación de Empresas</h1>
            <p>Revisa las actas constitutivas de las nuevas empresas antes de permitirles publicar vacantes.</p>
        </div>

        <section class="grid-solicitudes">
            <?php if (!empty($empresas)): ?>
                <?php foreach ($empresas as $empresa): ?>
                    <div class="tarjeta-candidato" style="border-color: #c89b42;">
                        <div class="cabecera-candidato" style="justify-content: center;">
                            <div class="info-principal" style="text-align: center;">
                                <h3 style="font-size: 1.3rem;"><?php echo htmlspecialchars($empresa['nombre']); ?></h3>
                                <p class="carrera" style="color: #ccc;"><?php echo htmlspecialchars($empresa['razon_social']); ?></p>
                            </div>
                        </div>
                        <div class="cuerpo-candidato">
                            <p><ion-icon name="document-text-outline"></ion-icon> <strong>RFC:</strong> <?php echo htmlspecialchars($empresa['rfc']); ?></p>
                            <p><ion-icon name="business-outline"></ion-icon> <strong>Sector:</strong> <?php echo htmlspecialchars($empresa['sector']); ?></p>
                            <p><ion-icon name="mail-outline"></ion-icon> <strong>Correo:</strong> <?php echo htmlspecialchars($empresa['correo']); ?></p>
                            <p><ion-icon name="call-outline"></ion-icon> <strong>Teléfono:</strong> <?php echo htmlspecialchars($empresa['telefono']); ?></p>
                            <div style="text-align: center; margin-top: 15px;">
                                <?php if (!empty($empresa['acta_cons'])): ?>
                                    <a href="../descargar/archivo.php?archivo=<?php echo urlencode($empresa['acta_cons']); ?>" target="_blank" class="btn-pdf">
                                        <ion-icon name="download-outline"></ion-icon> Ver Acta Constitutiva (PDF)
                                    </a>
                                <?php else: ?>
                                    <span style="color: #ff4d4d; font-size: 0.8rem;">No subió documento</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="acciones-candidato botones-decision" style="margin-top: 20px;">
                        <div class="acciones-candidato botones-decision" style="margin-top: 20px; display: flex; gap: 10px;">
                                <form action="../backend/gestionar_empresa.php" method="POST" style="flex: 1; display: flex;">
                                    <input type="hidden" name="id" value="<?php echo $empresa['id']; ?>">
                                    <input type="hidden" name="accion" value="rechazar">
                                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                                    <button type="submit" class="btn-rechazar" style="width: 100%; display: inline-flex; align-items: center; justify-content: center; gap: 5px;" onclick="return confirm('¿Rechazar y eliminar esta empresa permanentemente?');">
                                        <ion-icon name="close-circle"></ion-icon> Rechazar
                                    </button>
                                </form>

                                <form action="../backend/gestionar_empresa.php" method="POST" style="flex: 1; display: flex;">
                                    <input type="hidden" name="id" value="<?php echo $empresa['id']; ?>">
                                    <input type="hidden" name="accion" value="aprobar">
                                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                                    <button type="submit" class="btn-aceptar" style="width: 100%; display: inline-flex; align-items: center; justify-content: center; gap: 5px;" onclick="return confirm('¿Aprobar empresa? Se le enviará un correo dándole acceso al sistema.');">
                                        <ion-icon name="checkmark-circle"></ion-icon> Aprobar
                                    </button>
                                </form>
                            </div>    
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="mensaje-vacio">
                    <ion-icon name="shield-checkmark-outline"></ion-icon>
                    <h3>Todo al día</h3>
                    <p>No hay nuevas empresas pendientes de validación.</p>
                </div>
            <?php endif; ?>
        </section>
    </main>
    <?php $msg = obtenerMensajeFlash(); ?>
    <?php if ($msg): ?>
    <div class="toast" id="toast">
        <span class="toast-icono">✓</span>
        <?= htmlspecialchars($msg) ?>
        <button class="toast-cerrar" onclick="cerrarToast()">✕</button>
    </div>
    <script>
        // Cierra al hacer clic en el fondo oscuro
        document.addEventListener('click', function(e) {
            const toast = document.getElementById('toast');
            if (e.target === document.body || !toast.contains(e.target)) {
                cerrarToast();
            }
        });
        // Se cierra solo después de 4 segundos
        setTimeout(cerrarToast, 4000);

        function cerrarToast() {
            const toast = document.getElementById('toast');
            toast.classList.add('toast-salir');
            setTimeout(() => toast.remove(), 400);
        }
    </script>
    <?php endif; ?>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>
</html>
