const campoPassword = document.getElementById('pass');
const checkboxMostrar = document.getElementById('verPass');

checkboxMostrar.addEventListener('change', function() {
    if (this.checked) {
        campoPassword.type = 'text';
    } else {
        campoPassword.type = 'password';
    }
});

const formulario = document.getElementById('formLogin');
const campoUsuario = document.getElementById('usuario');

formulario.addEventListener('submit', function(evento) {
    const valorUsuario = campoUsuario.value.trim();
    const valorPass = campoPassword.value.trim();

    if (valorUsuario === '' || valorPass === '') {
        alert('Por favor, no dejes campos vacíos o con solo espacios.');
        evento.preventDefault(); 
        return; 
    }

    const regexCorreo = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!regexCorreo.test(valorUsuario)) {
        alert('Por favor, ingresa un formato de correo electrónico válido (ejemplo@correo.com).');
        evento.preventDefault(); 
        return; 
    }
});
const parametrosURL = new URLSearchParams(window.location.search);
const mensajeError = document.getElementById('mensajeError');

if (parametrosURL.has('error')) {
    let tipoError = parametrosURL.get('error');
    
    if (tipoError === 'inactivo') {
        mensajeError.innerText = "Tu cuenta no está activada. Revisa tu correo.";
    } else {
        mensajeError.innerText = "Contraseña o correo incorrectos.";
    }

    mensajeError.style.display = 'block';
    document.getElementById('cajaUsuario').classList.add('error');
    document.getElementById('cajaPass').classList.add('error');

    window.history.replaceState({}, document.title, window.location.pathname);
}