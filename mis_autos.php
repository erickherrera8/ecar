<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();

if (!isset($_SESSION['cedula'])) {
    echo "Inicia sesión para ver tus autos.";
    exit;
}

echo "<h3>Usuario: " . $_SESSION['nombre'] . " - Cédula: " . $_SESSION['cedula'] . "</h3>";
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

$cedula = $_SESSION['cedula'];

$sql = "SELECT * FROM autos WHERE cedula_usuario = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("s", $cedula);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<p>No tienes autos publicados.</p>";
} else {
    echo "<h2>Mis Autos Publicados</h2>";
    while ($auto = $result->fetch_assoc()) {
        echo "<p><b>{$auto['marca']} {$auto['modelo']} ({$auto['anio']})</b><br>
              Placa: {$auto['placa']}<br>
              Precio: $ {$auto['precio']}<br>
              Descripción: {$auto['descripcion']}<br><hr></p>";
    }
}

$conexion->close();
?>
