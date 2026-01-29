<?php
session_start(); 
require_once 'config/db.php';
require_once 'includes/validaciones.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST['nombre']);
    $correo = trim($_POST['correo']);
    $pass = $_POST['contrasena'];
    $confirm_pass = $_POST['confirmar_contrasena'];
    $validacion = validarRegistro($nombre, $correo, $pass, $confirm_pass);

if ($validacion === true) {
    $nombre_escaped = mysqli_real_escape_string($conexion, $nombre);
    $correo_escaped = mysqli_real_escape_string($conexion, $correo);
    $pass_hash = password_hash($pass, PASSWORD_DEFAULT);

    $sql = "INSERT INTO usuario (nombre, email, contrasena, created_at) 
            VALUES ('$nombre_escaped', '$correo_escaped', '$pass_hash', NOW())";

    if (mysqli_query($conexion, $sql)) {
        $_SESSION['success'] = "Registro exitoso.";
        header("Location: index.php");
        exit();
    } else {
        $_SESSION['error'] = "Error al registrar: " . mysqli_error($conexion);
    }
}
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">

    <div class="bg-white p-8 rounded-lg shadow-md w-96">
        <h2 class="text-2xl font-bold mb-6 text-center text-gray-800">Crear Cuenta</h2>

        <?php if (isset($_SESSION['error'])): ?>
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
        <?= $_SESSION['error'] ?>
            <?php unset($_SESSION['error']); ?>
    </div>
        <?php endif; ?>

        <form action="register.php" method="POST" class="space-y-4">
            
            <div>
                <label class="block text-sm font-medium text-gray-700">Nombre</label>
                <input type="text" name="nombre" required 
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Correo Electrónico</label>
                <input type="email" name="correo" required 
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Contraseña</label>
                <input type="password" name="contrasena" required 
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Confirmar Contraseña</label>
                <input type="password" name="confirmar_contrasena" required 
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <button type="submit" 
                class="w-full bg-blue-600 text-white py-2 rounded-md hover:bg-blue-700 transition duration-300">
                Registrarse
            </button>
        </form>
    </div>
<script src="includes/validaciones.js"></script>
</body>
</html>