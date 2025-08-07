<?php
// conexion.php - conexión a base de datos MySQL sin session_start()

$conexion = new mysqli("localhost", "root", "", "base_enfermeria");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
?>
