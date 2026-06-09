const radioAlumno = document.getElementById('radioAlumno');
const radioEmpresa = document.getElementById('radioEmpresa');
const divAlumno = document.getElementById('camposAlumno');
const divEmpresa = document.getElementById('camposEmpresa');

const inputsAlumno = document.querySelectorAll('.req-alumno');
const inputsEmpresa = document.querySelectorAll('.req-empresa');

function actualizarFormulario() {
    if (radioAlumno.checked) {
        divAlumno.style.display = 'block';
        divEmpresa.style.display = 'none';
        
        inputsAlumno.forEach(input => input.setAttribute('required', ''));
        inputsEmpresa.forEach(input => input.removeAttribute('required'));

        // ✅ Quitar required del acta (no está en .req-empresa)
        document.querySelector('[name="acta_cons"]').removeAttribute('required');

    } else {
        divAlumno.style.display = 'none';
        divEmpresa.style.display = 'block';
        
        inputsEmpresa.forEach(input => input.setAttribute('required', ''));
        inputsAlumno.forEach(input => input.removeAttribute('required'));

        // ✅ Restaurar required del acta al cambiar a empresa
        document.querySelector('[name="acta_cons"]').setAttribute('required', '');
    }
}

actualizarFormulario();

radioAlumno.addEventListener('change', actualizarFormulario);
radioEmpresa.addEventListener('change', actualizarFormulario);

const formRegistro = document.getElementById('formRegistro');

formRegistro.addEventListener('submit', function(evento) {
    if (radioAlumno.checked) {
        const nombre = document.querySelector('input[name="nombre_alumno"]').value;
        const apePat = document.querySelector('input[name="ape_pat"]').value;
        const matricula = document.querySelector('input[name="matricula"]').value.trim();
        const carrera = document.querySelector('input[name="carrera"]').value;
        const correo = document.getElementById('correo').value.trim();
        const telefono = document.querySelector('input[name="tel_alumno"]').value.trim();

        // 1. Validar que el teléfono tenga exactamente 10 dígitos numéricos
        const regexTelefono = /^[0-9]{10}$/;
        if (!regexTelefono.test(telefono)) {
            alert('Error: El número de teléfono debe contener exactamente 10 dígitos.');
            evento.preventDefault();
            return; // Detiene la ejecución
        }

        // 2. Validar que el correo sea dominio @umich.mx
        if (!correo.toLowerCase().endsWith('@umich.mx')) {
            alert('Error: Debes usar tu correo institucional (@umich.mx).');
            evento.preventDefault();
            return;
        }

        // 3. Validar que la matrícula coincida con el inicio del correo
        // Si el correo es "2405624h@umich.mx", esto extrae solo "2405624h"
        const matriculaDelCorreo = correo.split('@')[0]; 
        
        if (matricula.toLowerCase() !== matriculaDelCorreo.toLowerCase()) {
            alert('Error: Tu matrícula (' + matricula + ') no coincide con tu correo (' + correo + ').');
            evento.preventDefault();
            return;
        }

        // Si pasa todas las validaciones, mostramos la confirmación
        const mensaje = `¿Seguro que tus datos son correctos?\n\n` +
                        `Nombre: ${nombre} ${apePat}\n` +
                        `Matrícula: ${matricula}\n` +
                        `Teléfono: ${telefono}\n` +
                        `Carrera: ${carrera}\n` +
                        `Correo: ${correo}\n\n` +
                        `Presiona Aceptar para crear tu cuenta o Cancelar para corregir.`;

        if (!confirm(mensaje)) {
            evento.preventDefault(); 
        }
    }
});

const inputRFC = document.getElementById('rfc');

inputRFC.addEventListener('input', function() {
    // Convertir a mayúsculas automáticamente
    this.value = this.value.toUpperCase();
    
    // Regex oficial del SAT
    const rfcRegex = /^[A-Z&Ñ]{3,4}[0-9]{6}[A-Z0-9]{3}$/;
    
    if (this.value !== "" && !rfcRegex.test(this.value)) {
        this.style.borderBottom = "2px solid #ff4d4d"; // Rojo si es inválido
    } else {
        this.style.borderBottom = "2px solid #4CAF50"; // Verde si es válido
    }
});

// 1. Seleccionamos los campos de teléfono de alumno y de empresa
const camposTelefonoRegistro = document.querySelectorAll('input[name="tel_alumno"], input[name="tel_empresa"]');

// 2. Le agregamos el "vigilante" a cada campo
camposTelefonoRegistro.forEach(function(campo) {
    campo.addEventListener('input', function() {
        // Reemplaza cualquier carácter que NO sea del 0 al 9 por un espacio vacío
        this.value = this.value.replace(/[^0-9]/g, '');
        
     if (this.value.length > 10) this.value = this.value.slice(0, 10);
    });
});