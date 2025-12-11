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
$cedula_usuario = $_SESSION['cedula'];
$nombre_usuario = $_SESSION['nombre'];

$sqlAutos = $conexion->prepare("SELECT * FROM autos WHERE cedula_usuario = ?");
$sqlAutos->bind_param("s", $cedula_usuario);
$sqlAutos->execute();
$resultAutos = $sqlAutos->get_result();



// Contar solicitudes aceptadas o rechazadas NO notificadas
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

// Notificaciones de nuevas solicitudes para este vendedor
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
  <title>Mis Autos Publicados | E-CAR</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet"/>
  <style>
   body {
  min-height: 100vh;
  background: #121212;
  color: #eee;
  display: flex;
  font-family: 'Segoe UI', sans-serif;
}


#logo-link {
  color: inherit;
  text-decoration: none;
}

#logo-link:hover {
  color: #ff4d4d; /* efecto hover opcional */
}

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

.content {
  margin-left: 250px;
  padding: 40px 30px;
  background-color: #181818;
  width: 100%;
  min-height: 100vh;
}

.card {
  background-color: #1f1f1f;
  border: none;
  border-radius: 14px;
  color: #eee;
  box-shadow: 0 6px 15px rgba(255, 0, 0, 0.3);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
  cursor: default;
}

.card:hover {
  transform: scale(1.05);
  box-shadow: 0 10px 25px rgba(255, 0, 0, 0.5);
}

.card-img-top {
  border-top-left-radius: 14px;
  border-top-right-radius: 14px;
  height: 200px;
  object-fit: cover;
}

.card-title {
  font-weight: 700;
  font-size: 1.3rem;
  margin-bottom: 10px;
  color: #ffcccb;
}

.card-text {
  font-size: 0.95rem;
  line-height: 1.4;
}

.btn-publicar {
  display: block;
  max-width: 300px;
  margin: 40px auto 0 auto;
  background-color: #8B0000;
  color: white;
  font-weight: bold;
  padding: 14px;
  font-size: 1.1rem;
  border: none;
  border-radius: 25px;
  text-align: center;
  text-decoration: none;
  transition: background-color 0.3s ease;
  cursor: pointer;
}

.btn-publicar:hover {
  background-color: #a30000;
}

.no-autos {
  text-align: center;
  color: #ff6666;
  font-weight: 600;
  font-size: 1.2rem;
  margin-top: 50px;
}


#logo-link {
  color: inherit;
  text-decoration: none;
}

#logo-link:hover {
  color: #ff4d4d; /* efecto hover opcional */
}


/* Responsive ajustes */
@media (max-width: 768px) {
  .content {
    padding: 20px 15px;
    margin-left: 0;
  }
  .sidebar {
    position: relative;
    width: 100%;
    height: auto;
    border-right: none;
    border-bottom: 2px solid #8B0000;
  }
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
    <h1 class="mb-4">Mis Autos Publicados - <?= htmlspecialchars($nombre_usuario) ?></h1>

    <?php if ($resultAutos->num_rows > 0): ?>
      <div class="row g-4">
        <?php while($auto = $resultAutos->fetch_assoc()): ?>
          <div class="col-md-4">
            <div class="card h-100">
              <?php if (!empty($auto['imagen'])): ?>
                <img src="imagenes/<?= htmlspecialchars($auto['imagen']) ?>" class="card-img-top" style="height: 200px; object-fit: cover;" alt="Auto">
              <?php endif; ?>
              <div class="card-body">
  <h5 class="card-title"><?= htmlspecialchars($auto['marca'] . " " . $auto['modelo']) ?></h5>
  <p class="card-text">
    <b>Placa:</b> <?= htmlspecialchars($auto['placa']) ?><br>
    <b>Año:</b> <?= htmlspecialchars($auto['anio']) ?><br>
    <b>Precio:</b> $<?= number_format($auto['precio'], 2) ?>
  </p>
  <div class="d-flex justify-content-between mt-3">
    <a href="editar_auto.php?placa=<?= urlencode($auto['placa']) ?>" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i> Editar</a>
    <a href="eliminar_auto.php?placa=<?= urlencode($auto['placa']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de eliminar este auto?');"><i class="fas fa-trash-alt"></i> Eliminar</a>
  </div>
</div>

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
      <p class="no-autos">No tienes autos publicados.</p>
    <?php endif; ?>

    <a href="publicar_autoo.php" class="btn-publicar">Publicar nuevo auto</a>
  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
