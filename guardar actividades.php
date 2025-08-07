<?php
header('Content-Type: application/json');

$conexion = new mysqli("localhost", "root", "", "base_enfermeria");
if ($conexion->connect_error) {
    http_response_code(500);
    echo json_encode(["error" => "Error en la conexión a la base de datos"]);
    exit;
}

$dia = $conexion->real_escape_string($_POST['dia']);
$hora = intval($_POST['hora']);
$actividad = $conexion->real_escape_string($_POST['actividad']);

if (empty($dia) || empty($hora)) {
    http_response_code(400);
    echo json_encode(["error" => "Datos incompletos"]);
    exit;
}

// Verificar si existe ya la actividad para ese día y hora
$consulta = "SELECT id FROM actividades WHERE dia='$dia' AND hora=$hora";
$resultado = $conexion->query($consulta);

if ($resultado->num_rows > 0) {
    // Actualizar actividad
    $update = $conexion->prepare("UPDATE actividades SET actividad=? WHERE dia=? AND hora=?");
    $update->bind_param("ssi", $actividad, $dia, $hora);
    $update->execute();
    $update->close();
} else {
    // Insertar nueva actividad
    $insert = $conexion->prepare("INSERT INTO actividades (dia, hora, actividad) VALUES (?, ?, ?)");
    $insert->bind_param("sis", $dia, $hora, $actividad);
    $insert->execute();
    $insert->close();
}

$conexion->close();

echo json_encode(["success" => true]);
