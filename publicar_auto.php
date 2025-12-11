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

$cedula = $_SESSION['cedula'];
$placa = $_POST['placa'];
$marca = $_POST['marca'];
$modelo = $_POST['modelo'];
$anio = $_POST['anio'];
$precio = $_POST['precio'];
$descripcion = $_POST['descripcion'];

if (!isset($_FILES['imagen'])) {
    echo "No se recibió el archivo 'imagen'.";
    exit;
}

if ($_FILES['imagen']['error'] !== UPLOAD_ERR_OK) {
    echo "Error al subir archivo: código de error " . $_FILES['imagen']['error'];
    exit;
}

$nombreTmp = $_FILES['imagen']['tmp_name'];
$nombreArchivo = basename($_FILES['imagen']['name']);
$ext = strtolower(pathinfo($nombreArchivo, PATHINFO_EXTENSION));
$extPermitidas = ['jpg', 'jpeg', 'png', 'gif'];

if (!in_array($ext, $extPermitidas)) {
    echo "Error: formato de imagen no permitido.";
    exit;
}

$carpetaRelativa = "imagenes/";
$carpetaDestino = __DIR__ . DIRECTORY_SEPARATOR . $carpetaRelativa;

if (!is_dir($carpetaDestino)) {
    if (!mkdir($carpetaDestino, 0755, true)) {
        echo "No se pudo crear la carpeta de destino.";
        exit;
    }
}

$nuevoNombre = uniqid() . "." . $ext;
$rutaDestino = $carpetaDestino . $nuevoNombre;

if (!move_uploaded_file($nombreTmp, $rutaDestino)) {
    echo "Error al mover el archivo a la carpeta destino.";
    exit;
}

$verifica = $conexion->prepare("SELECT * FROM autos WHERE placa = ?");
$verifica->bind_param("s", $placa);
$verifica->execute();
$existe = $verifica->get_result();

if ($existe->num_rows > 0) {
    echo "Esa placa ya está registrada.";
    exit;
}

$sql = "INSERT INTO autos (placa, cedula_usuario, marca, modelo, anio, precio, descripcion, imagen, estado, fecha_publicacion)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'disponible', NOW())";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("ssssidss", $placa, $cedula, $marca, $modelo, $anio, $precio, $descripcion, $nuevoNombre);

if ($stmt->execute()) {
    echo "ok";
} else {
    echo "error";
}


$conexion->close();
?>
