<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - SGPP</title>
    <link rel="stylesheet" href="./css/registro.css">
    <link rel="icon" href="assets/favicon.png" type="image/png">
</head>
<body>
    <section>
        <form id="formRegistro" action="./backend/procesar_registro.php" method="POST" enctype="multipart/form-data">
            <h1>Crear Cuenta</h1>
            
            <div class="selector-rol">
                <label>
                    <input type="radio" name="rol" value="alumno" id="radioAlumno" checked> Alumno
                </label>
                <label>
                    <input type="radio" name="rol" value="empresa" id="radioEmpresa"> Empresa
                </label>
            </div>

            
            <div class="inputbox">
                    <ion-icon name="person-outline"></ion-icon>
                    <input type="text" name="nombre_alumno" class="req-alumno" required>
                    <label>Nombre(s)</label>
                </div>
                <div class="inputbox">
                    <ion-icon name="person-outline"></ion-icon>
                    <input type="text" name="ape_pat" class="req-alumno" required>
                    <label>Apellido Paterno</label>
                </div>

            <div id="camposAlumno">
                <div class="inputbox">
                <ion-icon name="mail-outline"></ion-icon>
                <input type="email" id="correo" name="correo" required>
                <label for="correo">Correo Electrónico</label>
            </div>

            <div class="inputbox">
                <ion-icon name="lock-closed-outline"></ion-icon>
                <input type="password" id="pass" name="pass" required>
                <label for="pass">Contraseña</label>
            </div>
                <div class="inputbox">
                    <ion-icon name="person-outline"></ion-icon>
                    <input type="text" name="ape_mat" class="req-alumno" required>
                    <label>Apellido Materno</label>
                </div>
                <div class="inputbox">
                    <ion-icon name="id-card-outline"></ion-icon>
                    <input type="text" name="matricula" class="req-alumno" required>
                    <label>Matrícula</label>
                </div>
                <div class="inputbox">
                    <ion-icon name="call-outline"></ion-icon>
                    <input type="text" name="tel_alumno" class="req-alumno" required>
                    <label>Teléfono</label>
                </div>
                <div class="inputbox">
                    <ion-icon name="business-outline"></ion-icon>
                    <input type="text" name="facultad" class="req-alumno" required>
                    <label>Facultad</label>
                </div>
                <div class="inputbox">
                    <ion-icon name="school-outline"></ion-icon>
                    <input type="text" name="carrera" class="req-alumno" required>
                    <label>Carrera</label>
                </div>
                <div class="inputbox" style="margin-top: 25px; border-bottom: none;">
                    <label style="position: static; font-size: 0.85rem; color: #c89b42;">Foto de Perfil (Opcional - JPG/PNG):</label>
                    <input type="file" name="foto_alumno" accept="image/png, image/jpeg" style="background-color: rgba(18, 36, 51, 0.85); color: #fff; padding: 10px; border: 1px solid rgba(200, 155, 66, 0.4); border-radius: 5px; width: 100%;">
                </div>
                <div class="inputbox" style="margin-top: 15px; border-bottom: none;">
                    <label style="position: static; font-size: 0.85rem; color: #c89b42;">Currículum Vitae (Opcional - Solo PDF):</label>
                    <input type="file" name="cv_alumno" accept=".pdf, application/pdf" style="background-color: rgba(18, 36, 51, 0.85); color: #fff; padding: 10px; border: 1px solid rgba(200, 155, 66, 0.4); border-radius: 5px; width: 100%;">
                </div>
            </div>

            <div id="camposEmpresa" style="display: none;">
                <div class="inputbox">
                    <ion-icon name="business-outline"></ion-icon>
                    <input type="text" name="nombre_empresa" class="req-empresa">
                    <label>Nombre de la Empresa</label>
                </div>
                <div class="inputbox">
                    <ion-icon name="document-text-outline"></ion-icon>
                    <input type="text" 
                        name="rfc" 
                        id="rfc"
                        class="req-empresa" 
                        style="text-transform: uppercase;"
                        pattern="^[A-Z&Ñ]{3,4}[0-9]{6}[A-Z0-9]{3}$"
                        title="El RFC debe tener un formato válido (Ej: ABC123456XYZ)">
                    <label>RFC</label>
                </div>
                <div class="inputbox">
                    <ion-icon name="briefcase-outline"></ion-icon>
                    <input type="text" name="razon_social" class="req-empresa">
                    <label>Razón Social</label>
                </div>
                <div class="inputbox">
                    <ion-icon name="newspaper-outline"></ion-icon>
                    <label style="position: static; font-size: 0.85rem; " >Acta Constitutiva / Constancia Fiscal (Solo PDF):</label>
                    <input type="file" name="acta_cons" accept=".pdf, application/pdf" style="background-color: rgba(18, 36, 51, 0.85); color: #fff; padding: 10px; border: 1px solid rgba(200, 155, 66, 0.4); border-radius: 5px; width: 100%;">
                </div>

                <div class="inputbox">
                    <ion-icon name="construct-outline"></ion-icon>
                    <input type="text" name="sector" class="req-empresa">
                    <label>Sector</label>
                </div>
                <div class="inputbox">
                    <ion-icon name="call-outline"></ion-icon>
                    <input type="text" name="tel_empresa" class="req-empresa">
                    <label>Teléfono</label>
                </div>
                <div class="inputbox">
                    <ion-icon name="location-outline"></ion-icon>
                    <input type="text" name="ubicacion" class="req-empresa">
                    <label>Ubicación</label>
                </div>
                <div class="inputbox" style="margin-top: 25px; border-bottom: none;">
                    <label style="position: static; font-size: 0.85rem; color: #c89b42;">Logo de la Empresa (Opcional):</label>
                    <input type="file" name="logo_empresa" accept="image/*" style="background-color: rgba(18, 36, 51, 0.85); color: #fff; padding: 10px; border: 1px solid rgba(200, 155, 66, 0.4); border-radius: 5px; width: 100%;">
                </div>
            </div>

            <button type="submit">Registrarse</button>

            <div class="register">
                <p>¿Ya tienes una cuenta? <a href="index.php">Iniciar Sesión</a></p>  
            </div>
        </form>
    </section>

    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <script src="./js/registro.js"></script>
</body>
</html>