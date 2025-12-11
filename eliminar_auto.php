<?php
session_start();
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'usuario') {
    header("Location: login.html");
    exit;
}



ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();



// Verifica si se recibió la placa por GET
if (isset($_GET['placa'])) {
    $placa = $_GET['placa'];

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
    // Prepara la consulta segura
    $stmt = $conexion->prepare("DELETE FROM autos WHERE placa = ?");
    if ($stmt) {
        $stmt->bind_param("s", $placa);
        if ($stmt->execute()) {
            // Redirige de nuevo al panel o donde quieras
            header("Location: usu_mis_autos.php");
        } else {
            echo "Error al ejecutar: " . $stmt->error;
        }
        $stmt->close();
    } else {
        echo "Error en la preparación: " . $conexion->error;
    }

    $conexion->close();
} else {
    echo "Placa no especificada.";
}
?>
