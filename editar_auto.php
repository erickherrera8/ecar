<?php
session_start();
if (!isset($_SESSION['cedula']) || $_SESSION['rol'] !== 'usuario') {
    header("Location: login.html");
    exit;
}

if (!isset($_GET['placa'])) {
    die("Placa no especificada.");
}

$placa = $_GET['placa'];
$cedula = $_SESSION['cedula'];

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

// Obtener datos actuales del auto
$stmt = $conexion->prepare("SELECT * FROM autos WHERE placa = ? AND cedula_usuario = ?");
$stmt->bind_param("ss", $placa, $cedula);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Auto no encontrado o no tienes permisos.");
}

$auto = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Editar Auto | E-CAR</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <style>
    body {
      background-color: #121212;
      color: #fff;
      font-family: 'Segoe UI', sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .form-container {
      background-color: #1f1f1f;
      padding: 30px;
      border-radius: 10px;
      width: 400px;
    }

    h2 {
      text-align: center;
      color: #ffcccb;
    }

    label {
      display: block;
      margin-top: 10px;
    }

    input, textarea {
      width: 100%;
      padding: 10px;
      margin-top: 5px;
      border-radius: 5px;
      border: none;
    }

    button {
      margin-top: 20px;
      background-color: #8B0000;
      color: white;
      padding: 12px;
      border: none;
      border-radius: 25px;
      width: 100%;
      font-weight: bold;
      cursor: pointer;
    }

    button:hover {
      background-color: #a30000;
    }

    img {
      max-width: 100%;
      margin-top: 10px;
      border-radius: 10px;
    }

  </style>
</head>
<body>

  <div class="form-container">
    <h2>Editar Auto</h2>
    <form action="guardar_edicion.php" method="POST" enctype="multipart/form-data">
      <input type="hidden" name="placa" value="<?= htmlspecialchars($auto['placa']) ?>" />

      <label>Marca:</label>
      <input type="text" name="marca" value="<?= htmlspecialchars($auto['marca']) ?>" required>

      <label>Modelo:</label>
      <input type="text" name="modelo" value="<?= htmlspecialchars($auto['modelo']) ?>" required>

      <label>Año:</label>
      <input type="number" name="anio" value="<?= htmlspecialchars($auto['anio']) ?>" required>

      <label>Precio:</label>
      <input type="number" step="0.01" name="precio" value="<?= htmlspecialchars($auto['precio']) ?>" required>

      <label>Descripción:</label>
      <textarea name="descripcion" required><?= htmlspecialchars($auto['descripcion']) ?></textarea>

      <label>Imagen actual:</label>
      <img src="imagenes/<?= htmlspecialchars($auto['imagen']) ?>" alt="Auto">

      <label>Nueva Imagen (opcional):</label>
      <input type="file" name="imagen" accept="image/*">

      <button type="submit">Guardar Cambios</button>
    </form>
  </div>

</body>
</html>
