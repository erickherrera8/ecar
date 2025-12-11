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

$accion = $_POST['accion'] ?? '';
$placa = $_POST['placa'] ?? '';
$cedula_usuario = $_POST['cedula_usuario'] ?? '';
$marca = $_POST['marca'] ?? '';
$modelo = $_POST['modelo'] ?? '';
$anio = $_POST['anio'] ?? 0;
$precio = $_POST['precio'] ?? 0;
$descripcion = $_POST['descripcion'] ?? '';
$imagen = $_POST['imagen'] ?? '';
$estado = $_POST['estado'] ?? 'disponible';

// Mostrar todos los autos
if ($accion === 'consultar_todos') {
    $sql = "SELECT * FROM autos";
    $result = $conexion->query($sql);

    if ($result && $result->num_rows > 0) {
        echo "<table id='tablaAutos' class='display table table-bordered table-striped w-100'>
            <thead>
                <tr>
                    <th>Placa</th>
                    <th>Cédula</th>
                    <th>Marca</th>
                    <th>Modelo</th>
                    <th>Año</th>
                    <th>Precio</th>
                    <th>Estado</th>
                    <th>Imagen</th>
                    <th>Fecha</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>";

        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                <td>{$row['placa']}</td>
                <td>{$row['cedula_usuario']}</td>
                <td>{$row['marca']}</td>
                <td>{$row['modelo']}</td>
                <td>{$row['anio']}</td>
                <td>\${$row['precio']}</td>
                <td>{$row['estado']}</td>
                <td><img src='imagenes/{$row['imagen']}' width='100'></td>
                <td>{$row['fecha_publicacion']}</td>
                <td>
                    <button class='btn btn-sm btn-warning actualizar-auto' data-placa='{$row['placa']}'>Actualizar</button>
                    <button class='btn btn-sm btn-danger eliminar-auto' data-placa='{$row['placa']}'>Eliminar</button>
                </td>
            </tr>";
        }

        echo "</tbody></table>";
    } else {
        echo "No hay autos registrados.";
    }

    $conexion->close();
    exit;
}

// Procedimiento almacenado para insertar/actualizar/eliminar/consultar
$stmt = $conexion->prepare("CALL sp_crud_autos(?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

$stmt->bind_param(
    "sssssidsss",
    $accion, $placa, $cedula_usuario, $marca, $modelo,
    $anio, $precio, $descripcion, $imagen, $estado
);

if ($accion === 'consultar') {
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        echo "<table id='tablaAutos' class='display table table-bordered table-striped w-100'>
            <thead>
                <tr>
                    <th>Placa</th>
                    <th>Cédula</th>
                    <th>Marca</th>
                    <th>Modelo</th>
                    <th>Año</th>
                    <th>Precio</th>
                    <th>Estado</th>
                    <th>Imagen</th>
                    <th>Fecha</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>";

        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                <td>{$row['placa']}</td>
                <td>{$row['cedula_usuario']}</td>
                <td>{$row['marca']}</td>
                <td>{$row['modelo']}</td>
                <td>{$row['anio']}</td>
                <td>\${$row['precio']}</td>
                <td>{$row['estado']}</td>
                <td><img src='imagenes/{$row['imagen']}' width='100'></td>
                <td>{$row['fecha_publicacion']}</td>
                <td>
                    <button class='btn btn-sm btn-warning actualizar-auto' data-placa='{$row['placa']}'>Actualizar</button>
                    <button class='btn btn-sm btn-danger eliminar-auto' data-placa='{$row['placa']}'>Eliminar</button>
                </td>
            </tr>";
        }

        echo "</tbody></table>";
    } else {
        echo "No se encontraron autos con esa placa.";
    }
} else {
    if ($stmt->execute()) {
        echo "Operación $accion realizada correctamente.";
    } else {
        echo "Error en la operación: " . $conexion->error;
    }
}

$stmt->close();
$conexion->close();
?>
