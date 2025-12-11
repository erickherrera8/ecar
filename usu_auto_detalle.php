<?php
session_start();
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'usuario') {
    header("Location: login.html");
    exit;
}

if (!isset($_GET['placa']) || empty($_GET['placa'])) {
    header("Location: usu_mis_autos.php");
    exit;
}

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

$stmt = $conexion->prepare("SELECT placa, marca, modelo, anio, precio, descripcion, imagen FROM autos WHERE placa = ?");
$stmt->bind_param("s", $placa);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: usu_mis_autos.php");
    exit;
}

$auto = $result->fetch_assoc();

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Detalles del Auto - <?php echo htmlspecialchars($auto['marca'] . " " . $auto['modelo']); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        body {
            background-color:rgb(0, 0, 0);
            color: #eee;
            min-height: 100vh;
            padding: 40px 20px;
        }
        .card {
            background-color:rgb(253, 241, 241);
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 6px 15px rgba(244, 67, 54, 0.5);
        }
        .card img {
            max-width: 100%;
            border-radius: 12px;
            margin-bottom: 20px;
        }
        h1, h2 {
            color: #f44336;
            margin-bottom: 20px;
        }
        .btn-back {
            background-color: #f44336;
            border: none;
            color: white;
            padding: 12px 25px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }
        .btn-back:hover {
            background-color: #ba000d;
            color: white;
        }
        dt {
            font-weight: bold;
            margin-top: 10px;
        }
        dd {
            margin-left: 0;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

<div class="container">
    <a href="usu_mis_autos.php" class="btn-back mb-4"><i class="fas fa-arrow-left"></i> Volver a Mis Autos</a>

    <div class="card">
        <?php if (!empty($auto['imagen'])): ?>
            <img src="imagenes/<?php echo htmlspecialchars($auto['imagen']); ?>" alt="Imagen de <?php echo htmlspecialchars($auto['marca'] . ' ' . $auto['modelo']); ?>">
        <?php else: ?>
            <p>No hay imagen disponible para este auto.</p>
        <?php endif; ?>

        <h1><?php echo htmlspecialchars($auto['marca'] . " " . $auto['modelo']); ?></h1>
        <h2>Precio: $<?php echo number_format($auto['precio'], 2); ?></h2>

        <dl>
            <dt>Placa:</dt>
            <dd><?php echo htmlspecialchars($auto['placa']); ?></dd>

            <dt>Año:</dt>
            <dd><?php echo htmlspecialchars($auto['anio']); ?></dd>

            <dt>Descripción:</dt>
            <dd><?php echo nl2br(htmlspecialchars($auto['descripcion'])); ?></dd>
        </dl>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
</body>
</html>
