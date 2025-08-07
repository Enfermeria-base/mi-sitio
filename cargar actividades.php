<?php
header('Content-Type: application/json');

$conexion = new mysqli("localhost", "root", "", "base_enfermeria");
if ($conexion->connect_error) {
    http_response_code(500);
    echo json_encode(["error" => "Error en la conexión a la base de datos"]);
    exit;
}

$datos = [];

$resultado = $conexion->query("SELECT dia, hora, actividad FROM actividades");
while ($fila = $resultado->fetch_assoc()) {
    $clave = $fila["dia"] . "_" . $fila["hora"];
    $datos[$clave] = $fila["actividad"];
}

$conexion->close();

echo json_encode($datos);
