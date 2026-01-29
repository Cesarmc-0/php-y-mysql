<?php
function validarRegistro($nombre, $correo, $pass, $confirm_pass) {
    if (empty($nombre) || empty($correo) || empty($pass)) {
        return "Todos los campos son obligatorios.";
    }
    
    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        return "El formato del correo electrónico no es válido.";
    }
    
    if (strlen($pass) < 8) {
        return "La contraseña debe tener al menos 6 caracteres.";
    }
    
    if ($pass !== $confirm_pass) {
        return "Las contraseñas no coinciden.";
    }
    
    return true; // Si todo está bien
}
?>