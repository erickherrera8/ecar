<?php
/*
$conexion = new mysqli("10.10.35.45", "herrera", "Herrera.2025", "Herrera_4");
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
*/
$conexion = new mysqli("localhost", "root", "erick", "autos_venta");
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Sanitizar entrada
$cedula = $_POST['cedula'];
$nombre = $_POST['nombre'];
$correo = $_POST['correo'];
$clave = $_POST['clave'];
$telefono = $_POST['telefono'];
$rol = $_POST['rol'];

// Validar rol
if (!in_array($rol, ['admin', 'usuario'])) {
    echo "Rol no válido.";
    exit;
}

// Encriptar la clave (opcional)
$clave_encriptada = password_hash($clave, PASSWORD_BCRYPT);

// Verificar si la cédula ya existe
$sql_check = "SELECT * FROM usuarios WHERE cedula = ?";
$stmt_check = $conexion->prepare($sql_check);
$stmt_check->bind_param("s", $cedula);
$stmt_check->execute();
$resultado = $stmt_check->get_result();

if ($resultado->num_rows > 0) {
    echo "La cédula ya está registrada.";
} else {
    $sql = "INSERT INTO usuarios (cedula, nombre, correo, clave, telefono, rol) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("ssssss", $cedula, $nombre, $correo, $clave_encriptada, $telefono, $rol);

    if ($stmt->execute()) {
        echo "Usuario registrado correctamente.";
    } else {
        echo "Error al registrar: " . $stmt->error;
    }
}

$conexion->close();
?>
