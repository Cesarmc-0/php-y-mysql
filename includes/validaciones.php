<?php
function validarRegistro($nombre, $correo, $pass, $confirm_pass) {
    
    if (empty($nombre) || empty($correo) || empty($pass) || empty($confirm_pass)) {
        return "Todos los campos son obligatorios.";
    }

    if (strlen($nombre) < 3) {
        return "El nombre debe tener al menos 3 caracteres.";
    }

    if (!preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/', $nombre)) {
        return "El nombre solo puede contener letras.";
    }

    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        return "Formato de correo inválido.";
    }

    if (strlen($pass) < 8) {
        return "La contraseña debe tener mínimo 8 caracteres.";
    }

    if (!preg_match('/[A-Z]/', $pass)) {
        return "La contraseña debe tener al menos una mayúscula.";
    }

    if (!preg_match('/[0-9]/', $pass)) {
        return "La contraseña debe tener al menos un número.";
    }

    if ($pass !== $confirm_pass) {
        return "Las contraseñas no coinciden.";
    }

    return true;
}
?>