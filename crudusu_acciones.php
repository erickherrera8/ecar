<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json');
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


$accion   = $_POST['accion'] ?? '';
$cedula   = $_POST['cedula'] ?? '';
$nombre   = $_POST['nombre'] ?? null;
$correo   = $_POST['correo'] ?? null;
$clave    = $_POST['clave'] ?? null;
$telefono = $_POST['telefono'] ?? null;
$rol      = $_POST['rol'] ?? null;

if (in_array($accion, ['insertar', 'actualizar'])) {
    if (empty($clave)) {
        echo json_encode(['success' => false, 'message' => 'La clave no puede estar vacía']);
        exit();
    } else {
        $clave = password_hash($clave, PASSWORD_BCRYPT);
    }
}

if ($accion === 'consultar') {
    $stmt = $conexion->prepare("CALL sp_crud_usuarios(?, ?, NULL, NULL, NULL, NULL, NULL)");
    if (!$stmt) {
        echo json_encode(['success' => false, 'message' => "Error en prepare: " . $conexion->error]);
        exit();
    }
    $stmt->bind_param("ss", $accion, $cedula);
    $stmt->execute();
    $res = $stmt->get_result();
    $datos = [];
    while ($row = $res->fetch_assoc()) {
        $datos[] = $row;
    }
    echo json_encode($datos);
    $stmt->close();

} elseif (in_array($accion, ['insertar', 'actualizar'])) {
    $stmt = $conexion->prepare("CALL sp_crud_usuarios(?, ?, ?, ?, ?, ?, ?)");
    if (!$stmt) {
        echo json_encode(['success' => false, 'message' => "Error en prepare: " . $conexion->error]);
        exit();
    }
    $stmt->bind_param("sssssss", $accion, $cedula, $nombre, $correo, $clave, $telefono, $rol);
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => ucfirst($accion) . " exitoso"]);
    } else {
        echo json_encode(['success' => false, 'message' => "Error: " . $stmt->error]);
    }
    $stmt->close();

} elseif ($accion === 'eliminar') {
    $stmt = $conexion->prepare("CALL sp_crud_usuarios(?, ?, NULL, NULL, NULL, NULL, NULL)");
    if (!$stmt) {
        echo json_encode(['success' => false, 'message' => "Error en prepare: " . $conexion->error]);
        exit();
    }
    $stmt->bind_param("ss", $accion, $cedula);
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => "Usuario eliminado correctamente"]);
    } else {
        echo json_encode(['success' => false, 'message' => "Error al eliminar: " . $stmt->error]);
    }
    $stmt->close();

} else {
    echo json_encode(['success' => false, 'message' => "Acción no válida"]);
}

$conexion->close();
