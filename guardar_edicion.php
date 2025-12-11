<?php
session_start();
if (!isset($_SESSION['cedula']) || $_SESSION['rol'] !== 'usuario') {
    header("Location: login.html");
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


$cedula = $_SESSION['cedula'];
$placa = $_POST['placa'];
$marca = $_POST['marca'];
$modelo = $_POST['modelo'];
$anio = $_POST['anio'];
$precio = $_POST['precio'];
$descripcion = $_POST['descripcion'];

// Verificar que el auto sea del usuario
$check = $conexion->prepare("SELECT imagen FROM autos WHERE placa = ? AND cedula_usuario = ?");
$check->bind_param("ss", $placa, $cedula);
$check->execute();
$res = $check->get_result();
if ($res->num_rows === 0) {
    die("Auto no encontrado o sin permisos.");
}
$auto = $res->fetch_assoc();
$imagenAnterior = $auto['imagen'];

// Procesar nueva imagen si se subió
$nuevaImagen = $imagenAnterior;
if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
    $tmp = $_FILES['imagen']['tmp_name'];
    $nombre = basename($_FILES['imagen']['name']);
    $ext = strtolower(pathinfo($nombre, PATHINFO_EXTENSION));
    $permitidas = ['jpg', 'jpeg', 'png', 'gif'];

    if (in_array($ext, $permitidas)) {
        $nuevoNombre = uniqid() . "." . $ext;
        $destino = "imagenes/" . $nuevoNombre;
        if (move_uploaded_file($tmp, $destino)) {
            // Borrar imagen anterior
            if (!empty($imagenAnterior) && file_exists("imagenes/" . $imagenAnterior)) {
                unlink("imagenes/" . $imagenAnterior);
            }
            $nuevaImagen = $nuevoNombre;
        }
    }
}

$update = $conexion->prepare("UPDATE autos SET marca=?, modelo=?, anio=?, precio=?, descripcion=?, imagen=? WHERE placa=? AND cedula_usuario=?");
$update->bind_param("sssdssss", $marca, $modelo, $anio, $precio, $descripcion, $nuevaImagen, $placa, $cedula);

if ($update->execute()) {
    header("Location: usu_mis_autos.php");
    exit;
} else {
    echo "Error al guardar los cambios.";
}
?>
