<?php
require_once './bootstrap.php';

$ofertas = DB::fetchAll(
    "SELECT o.*, e.nombre AS nombre_empresa, e.logo_empresa
     FROM ofertas_practicas o
     INNER JOIN empresa e ON o.id_empresa = e.id
     WHERE o.estatus_oferta = 1 AND o.vacantes_disponibles > 0
     ORDER BY o.id_oferta DESC"
);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio - SGPP UMICH</title>
    <link rel="stylesheet" href="./css/inicio_publico.css">
    <link rel="icon" href="assets/favicon.png" type="image/png">
</head>
<body>
    <nav class="navbar">
        <div class="nav-izquierda">
            <a href="index.php" class="btn-login">
                <ion-icon name="log-in-outline"></ion-icon> Iniciar Sesión
            </a>
        </div>
        <div class="nav-derecha">
            <h2>SGPP</h2>
        </div>
    </nav>

    <main>
        <div class="encabezado">
            <h1>Empresas Buscando Talento</h1>
            <p>Descubre las opciones para realizar tus Prácticas Profesionales. ¡Inicia sesión para postularte!</p>
        </div>

        <section class="grid-empresas">
            <?php if (!empty($ofertas)): ?>
                <?php foreach ($ofertas as $oferta): ?>
                    <div class="tarjeta-empresa">
                        <ion-icon name="business-outline" class="icono-empresa"></ion-icon>

                        <h3><?php echo htmlspecialchars($oferta['titulo_vacante']); ?></h3>

                        <p class="sector">Empresa: <span><?php echo htmlspecialchars($oferta['nombre_empresa']); ?></span></p>
                        <p class="descripcion">Área solicitada: <?php echo htmlspecialchars($oferta['area_asignada']); ?></p>

                        <div style="margin-top: 20px;">
                            <a href="index.php" onclick="pedirLogin(event)" class="btn-login" style="justify-content: center; background: transparent; border: 2px solid #c89b42; color: #c89b42;">
                                Ver más detalles
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="mensaje-vacio">
                    <h3>Aún no hay vacantes publicadas.</h3>
                    <p>¡Vuelve pronto para descubrir nuevas oportunidades!</p>
                </div>
            <?php endif; ?>
        </section>
    </main>

    <script>
        function pedirLogin(event) {
            event.preventDefault();
            alert("¡Hola! Para ver los detalles completos y poder postularte a esta vacante, necesitas iniciar sesión en tu cuenta.");
            window.location.href = "index.php";
        }
    </script>

    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>
</html>
