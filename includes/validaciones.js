document.addEventListener("DOMContentLoaded", function () {
    const nombre      = document.querySelector('[name="nombre"]');
    const correo      = document.querySelector('[name="correo"]');
    const pass        = document.querySelector('[name="contrasena"]');
    const confirmPass = document.querySelector('[name="confirmar_contrasena"]');

    function mostrarError(input, mensaje) {
        const existing = input.parentElement.querySelector('.error-msg');
        if (existing) existing.remove();

        if (mensaje) {
            const span = document.createElement('span');
            span.className = 'error-msg text-red-500 text-xs mt-1 block';
            span.textContent = mensaje;
            input.parentElement.appendChild(span);
            input.classList.add('border-red-500');
            input.classList.remove('border-green-500');
        } else {
            input.classList.remove('border-red-500');
            input.classList.add('border-green-500');
        }
    }

    function validarNombre() {
        const val = nombre.value.trim();
        if (val.length < 3)                              return mostrarError(nombre, 'Mínimo 3 caracteres.');
        if (!/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/.test(val))    return mostrarError(nombre, 'Solo puede contener letras.');
        mostrarError(nombre, null);
    }

    function validarCorreo() {
        const val = correo.value.trim();
        const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!regex.test(val)) return mostrarError(correo, 'Formato de correo inválido.');
        mostrarError(correo, null);
    }

    function validarPassword() {
        const val = pass.value;
        if (val.length < 8)          return mostrarError(pass, 'Mínimo 8 caracteres.');
        if (!/[A-Z]/.test(val))      return mostrarError(pass, 'Debe tener al menos una mayúscula.');
        if (!/[0-9]/.test(val))      return mostrarError(pass, 'Debe tener al menos un número.');
        mostrarError(pass, null);
    }

    function validarConfirmacion() {
        if (confirmPass.value !== pass.value) return mostrarError(confirmPass, 'Las contraseñas no coinciden.');
        mostrarError(confirmPass, null);
    }

    nombre.addEventListener('input', validarNombre);
    correo.addEventListener('input', validarCorreo);
    pass.addEventListener('input', () => {
        validarPassword();
        if (confirmPass.value) validarConfirmacion();
    });
    confirmPass.addEventListener('input', validarConfirmacion);

    document.querySelector('form').addEventListener('submit', function (e) {
        validarNombre();
        validarCorreo();
        validarPassword();
        validarConfirmacion();

        if (document.querySelectorAll('.error-msg').length > 0) {
            e.preventDefault();
        }
    });
});