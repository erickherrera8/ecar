<?php
session_start();
if (!isset($_SESSION['cedula'])) {
    echo "No autorizado.";
    exit;
}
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

$id = $_POST['id'] ?? null;
$accion = $_POST['accion'] ?? null;

if (!$id || !in_array($accion, ['aceptado', 'rechazado'])) {
    echo "Datos inválidos.";
    exit;
}

$sqlCheck = "
    SELECT sc.id
    FROM solicitudes_compra sc
    JOIN autos a ON sc.placa_auto = a.placa
    WHERE sc.id = ? AND a.cedula_usuario = ?
";
$stmtCheck = $conexion->prepare($sqlCheck);
$stmtCheck->bind_param("is", $id, $_SESSION['cedula']);
$stmtCheck->execute();
$resCheck = $stmtCheck->get_result();

if ($resCheck->num_rows === 0) {
    echo "Sin permiso.";
    exit;
}

$sqlUpdate = "UPDATE solicitudes_compra SET estado = ? WHERE id = ?";
$stmtUpdate = $conexion->prepare($sqlUpdate);
$stmtUpdate->bind_param("si", $accion, $id);

if ($stmtUpdate->execute()) {
    echo "ok";
} else {
    echo "error";
}
?>
