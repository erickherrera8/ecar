<?php
session_start();
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'usuario') {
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
$cedula_usuario = $_SESSION['cedula'];
$nombre_usuario = $_SESSION['nombre'];

$sqlAceptados = $conexion->prepare("
    SELECT a.placa, a.marca, a.modelo, a.anio, a.precio, a.descripcion, a.imagen, u.nombre AS vendedor
    FROM solicitudes_compra sc
    JOIN autos a ON sc.placa_auto = a.placa
    JOIN usuarios u ON a.cedula_usuario = u.cedula
    WHERE sc.cedula_comprador = ? AND sc.estado = 'aceptado'
");
$sqlAceptados->bind_param("s", $cedula_usuario);
$sqlAceptados->execute();
$resultAceptados = $sqlAceptados->get_result();



$sqlNotificaciones = $conexion->prepare("
  SELECT COUNT(*) AS total 
  FROM solicitudes_compra 
  WHERE cedula_comprador = ? 
    AND estado IN ('aceptado', 'rechazado') 
    AND notificado = FALSE
");
$sqlNotificaciones->bind_param("s", $cedula_usuario);
$sqlNotificaciones->execute();
$resNotificaciones = $sqlNotificaciones->get_result();
$notificacionCount = $resNotificaciones->fetch_assoc()['total'];


$sqlNotifSolicitudes = $conexion->prepare("
  SELECT COUNT(*) AS total 
  FROM solicitudes_compra sc
  JOIN autos a ON sc.placa_auto = a.placa
  WHERE a.cedula_usuario = ?
    AND sc.estado = 'pendiente'
    AND sc.notificado_vendedor = FALSE
");
$sqlNotifSolicitudes->bind_param("s", $cedula_usuario);
$sqlNotifSolicitudes->execute();
$resNotifSolicitudes = $sqlNotifSolicitudes->get_result();
$notifSolicitudesCount = $resNotifSolicitudes->fetch_assoc()['total'];
?>



<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Autos Comprados | E-CAR</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet"/>
  <style>
    body {
      min-height: 100vh;
      background: #121212;
      color: #eee;
      display: flex;
      font-family: 'Segoe UI', sans-serif;
    }

    /* Sidebar */
    .sidebar {
      width: 250px;
      background-color: #1a1a1a;
      padding: 25px 15px;
      height: 100vh;
      position: fixed;
      overflow-y: auto;
      border-right: 2px solid #8B0000;
    }

    .sidebar h3 {
      color: #fff;
      font-weight: bold;
      margin-bottom: 30px;
      text-align: center;
    }

    .sidebar a {
      display: block;
      color: #ccc;
      padding: 12px 18px;
      margin: 10px 0;
      text-decoration: none;
      border-left: 5px solid transparent;
      transition: all 0.3s ease;
    }

    .sidebar a:hover,
    .sidebar a.active {
      background-color: #8B0000;
      color: #fff;
      border-left: 5px solid #fff;
    }

    /* Content */
    .content {
      margin-left: 250px;
      padding: 40px 30px;
      background-color: #181818;
      width: 100%;
      min-height: 100vh;
    }

    h1 {
      color: #ffcccb;
      margin-bottom: 25px;
      text-align: center;
    }

    /* GRID contenedor para tarjetas */
    .autos-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
      gap: 25px;
    }

    /* Tarjeta auto */
    .auto {
      background-color: #222;
      border-radius: 15px;
      box-shadow: 0 8px 20px rgba(255, 0, 0, 0.3);
      overflow: hidden;
      display: flex;
      flex-direction: column;
      transition: transform 0.3s ease;
      cursor: default;
    }
    .auto:hover {
      transform: translateY(-8px);
      box-shadow: 0 12px 28px rgba(255, 0, 0, 0.5);
    }

    .auto img {
      width: 100%;
      height: 180px;
      object-fit: cover;
      border-bottom: 3px solid #8B0000;
      border-top-left-radius: 15px;
      border-top-right-radius: 15px;
    }

    .auto-details {
      padding: 15px 20px;
      color: #eee;
      flex-grow: 1;
    }

    .auto-details p {
      margin: 10px 0;
      font-size: 1rem;
    }

    .no-autos {
      color: #ff6666;
      text-align: center;
      font-weight: 600;
      font-size: 1.3rem;
      margin-top: 40px;
    }

    @media (max-width: 480px) {
      .autos-grid {
        grid-template-columns: 1fr;
      }
    }


    #logo-link {
  color: inherit;
  text-decoration: none;
}

#logo-link:hover {
  color: #ff4d4d; /* efecto hover opcional */
}

  </style>
</head>
<body>

<nav class="sidebar">
<h3><a href="index.php" id="logo-link">E-CAR</a></h3>
    <a href="usu_autos_disponibles.php"><i class="fas fa-car-side"></i> Comprar Autos</a>
    <a href="usu_mis_autos.php"><i class="fas fa-car"></i> Vender Autos</a>
    <a href="usu_solicitudes_recibidas.php" class="<?= $notifSolicitudesCount > 0 ? 'active' : '' ?>">
  <i class="fas fa-envelope-open-text"></i> 
  Solicitudes de Compra
  <?php if ($notifSolicitudesCount > 0): ?>
    <span style="background: #ff4d4d; color: white; padding: 2px 6px; border-radius: 10px; font-size: 0.85rem; margin-left: 5px;">
      <?= $notifSolicitudesCount ?>
    </span>
  <?php endif; ?>
</a>
    <a href="usu_autos_comprados.php" class="<?= $notificacionCount > 0 ? 'active' : '' ?>">
  <i class="fas fa-shopping-cart"></i> 
  Autos Comprados 
  <?php if ($notificacionCount > 0): ?>
    <span style="color: #ff4d4d; font-weight: bold;">(<?= $notificacionCount ?>)</span>
  <?php endif; ?>
</a>
    <a href="usuario.php"><i class="fas fa-tachometer-alt"></i> Panel de Usuario</a>
    <a href="logout.php" class="mt-5 text-danger"><i class="fas fa-sign-out-alt"></i> Cerrar sesión</a>
  </nav>


  <main class="content">
    <h1>Autos que has comprado (aceptados) - Usuario: <?= htmlspecialchars($nombre_usuario) ?></h1>

    <?php if ($resultAceptados->num_rows > 0): ?>
      <div class="autos-grid">
      <?php while($auto = $resultAceptados->fetch_assoc()): ?>
        <div class="auto">
          <?php if (!empty($auto['imagen'])): ?>
            <img src="imagenes/<?= htmlspecialchars($auto['imagen']) ?>" alt="Imagen del auto">
          <?php endif; ?>
          <div class="auto-details">
            <p><b>Placa:</b> <?= htmlspecialchars($auto['placa']) ?></p>
            <p><b>Marca:</b> <?= htmlspecialchars($auto['marca']) ?></p>
            <p><b>Modelo:</b> <?= htmlspecialchars($auto['modelo']) ?></p>
            <p><b>Año:</b> <?= htmlspecialchars($auto['anio']) ?></p>
            <p><b>Precio:</b> $<?= number_format($auto['precio'], 2) ?></p>
            <p><b>Vendedor:</b> <?= htmlspecialchars($auto['vendedor']) ?></p>
            <p><b>Descripción:</b><br> <?= nl2br(htmlspecialchars($auto['descripcion'])) ?></p>
          </div>
        </div>
      <?php endwhile;
      $marcarVistas = $conexion->prepare("
      UPDATE solicitudes_compra 
      SET notificado = TRUE 
      WHERE cedula_comprador = ? 
        AND estado IN ('aceptado', 'rechazado') 
        AND notificado = FALSE
    ");
    $marcarVistas->bind_param("s", $cedula_usuario);
    $marcarVistas->execute();



    $marcarSolicitudesVistas = $conexion->prepare("
    UPDATE solicitudes_compra sc
    JOIN autos a ON sc.placa_auto = a.placa
    SET sc.notificado_vendedor = TRUE
    WHERE a.cedula_usuario = ?
      AND sc.estado = 'pendiente'
      AND sc.notificado_vendedor = FALSE
  ");
  $marcarSolicitudesVistas->bind_param("s", $cedula_usuario);
  $marcarSolicitudesVistas->execute();

     ?>
      </div>
    <?php else: ?>
      <p class="no-autos">No tienes autos aceptados aún.</p>
    <?php endif; ?>
  </main>

</body>
</html>
