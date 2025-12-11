<?php
session_start();
if (!isset($_SESSION['cedula'])) {
    echo "Debes iniciar sesión para solicitar un auto.";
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

$placa = $_POST['placa_auto'] ?? '';
$comentario = trim($_POST['comentario'] ?? '');
$cedula_comprador = $_SESSION['cedula'];

if (!$placa) {
    echo "No se especificó ningún auto.";
    exit;
}

if (empty($comentario)) {
    echo "Debes ingresar tu oferta y número de contacto.";
    exit;
}

// Verificar que el comprador no sea dueño del auto
$sql = $conexion->prepare("SELECT cedula_usuario FROM autos WHERE placa = ?");
$sql->bind_param("s", $placa);
$sql->execute();
$result = $sql->get_result()->fetch_assoc();

if (!$result) {
    echo "Auto no encontrado.";
    exit;
}

if ($result['cedula_usuario'] === $cedula_comprador) {
    echo "No puedes solicitar compra de tu propio auto.";
    exit;
}

// Verificar si ya existe una solicitud pendiente o aceptada
$sql2 = $conexion->prepare("SELECT * FROM solicitudes_compra WHERE placa_auto = ? AND cedula_comprador = ? AND estado IN ('pendiente', 'aceptado')");
$sql2->bind_param("ss", $placa, $cedula_comprador);
$sql2->execute();
$existe = $sql2->get_result();

if ($existe->num_rows > 0) {
    echo "Ya has solicitado este auto.";
    exit;
}

// Insertar solicitud con comentario
$insert = $conexion->prepare("INSERT INTO solicitudes_compra (placa_auto, cedula_comprador, estado, fecha_solicitud, comentario) VALUES (?, ?, 'pendiente', NOW(), ?)");
$insert->bind_param("sss", $placa, $cedula_comprador, $comentario);

if ($insert->execute()) {
    echo "Solicitud enviada correctamente.";
} else {
    echo "Error al enviar la solicitud: " . $conexion->error;
}
?>
