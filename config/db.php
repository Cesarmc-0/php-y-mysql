<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "prueba_user";

$conexion = mysqli_connect($host, $user, $pass, $db);

if (mysqli_connect_errno()) {
    die("Error de conexión: " . mysqli_connect_error());
}

// echo 'conexion exitosa';
?>