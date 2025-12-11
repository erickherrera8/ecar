<?php

session_start();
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

$cedula = $_POST['cedula'];
$clave = $_POST['clave'];

$sql = "SELECT * FROM usuarios WHERE cedula = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("s", $cedula);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 1) {
    $usuario = $resultado->fetch_assoc();

    if (password_verify($clave, $usuario['clave'])) {
        $_SESSION['cedula'] = $usuario['cedula'];
        $_SESSION['nombre'] = $usuario['nombre'];
        $_SESSION['rol'] = $usuario['rol'];

        echo $usuario['rol']; // 'admin' o 'usuario'
    } else {
        echo "Clave incorrecta.";
    }
} else {
    echo "Usuario no encontrado.";
}

$conexion->close();
?>
