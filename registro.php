<?php
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST['nombre']);
    $correo = trim($_POST['correo']);
    $contrasena = $_POST['contrasena'];

    if (empty($nombre) || empty($correo) || empty($contrasena)) {
        echo "⚠ Por favor, completa todos los campos.";
        exit();
    }

    // Verificar si ya existe el correo
    $stmt = $conexion->prepare("SELECT id FROM usuarios WHERE correo = ?");
    $stmt->bind_param("s", $correo);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        echo "⚠ Este correo ya está registrado.";
        $stmt->close();
        $conexion->close();
        exit();
    }
    $stmt->close();

    // Encriptar la contraseña
    $contrasena_hash = password_hash($contrasena, PASSWORD_DEFAULT);

    // Insertar usuario nuevo
    $stmt = $conexion->prepare("INSERT INTO usuarios (nombre, correo, contrasena) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $nombre, $correo, $contrasena_hash);

    if ($stmt->execute()) {
        // Redirigir al login con mensaje de éxito (usamos GET para enviar mensaje)
        header("Location: login.html?registro=exitoso");
        exit();
    } else {
        echo "❌ Error al registrar: " . $stmt->error;
    }

    $stmt->close();
    $conexion->close();
} else {
    echo "Acceso no autorizado.";
}
?>
