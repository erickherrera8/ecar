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

// Consultas para dashboard
$autos_publicados = $conexion->query("SELECT COUNT(*) AS total FROM autos WHERE cedula_usuario = '$cedula_usuario'")->fetch_assoc()['total'];

$solicitudes_pendientes = $conexion->query("
    SELECT COUNT(*) AS total 
    FROM solicitudes_compra 
    WHERE estado = 'pendiente' 
    AND placa_auto IN (SELECT placa FROM autos WHERE cedula_usuario = '$cedula_usuario')
")->fetch_assoc()['total'];

$autos_comprados = $conexion->query("
    SELECT COUNT(*) AS total 
    FROM solicitudes_compra 
    WHERE estado = 'aceptado' 
    AND cedula_comprador = '$cedula_usuario'
")->fetch_assoc()['total'];

// Últimos autos publicados (5 más recientes)
$ultimos_autos = $conexion->query("
    SELECT placa, marca, modelo, anio, precio, imagen 
    FROM autos 
    WHERE cedula_usuario = '$cedula_usuario' 
    ORDER BY fecha_publicacion DESC 
    LIMIT 5
");

// Últimas solicitudes recibidas para autos del usuario (5 más recientes)
$ultimas_solicitudes = $conexion->query("
    SELECT sc.id, sc.estado, sc.fecha_solicitud, a.placa, a.marca, a.modelo, u.nombre AS comprador 
    FROM solicitudes_compra sc
    JOIN autos a ON sc.placa_auto = a.placa
    JOIN usuarios u ON sc.cedula_comprador = u.cedula
    WHERE a.cedula_usuario = '$cedula_usuario'
    ORDER BY sc.fecha_solicitud DESC
    LIMIT 5
");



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
  <title>Dashboard Usuario | E-CAR</title>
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

  .content {
    margin-left: 250px;
    padding: 40px 30px;
    background-color: #181818;
    width: 100%;
  }

  .card {
    background-color: #1f1f1f;
    border: none;
    border-radius: 14px;
    color: #eee;
    box-shadow: 0 5px 15px rgba(255, 0, 0, 0.2);
    transition: transform 0.3s ease;
  }

  .card:hover {
    transform: scale(1.03);
  }

  .card h5 {
    color: #ff4d4d;
    font-weight: bold;
  }

  .card .icon {
    font-size: 2.8rem;
    color: #ff4d4d;
    margin-bottom: 10px;
  }

  table.table-dark {
    background-color: #222;
  }

  table th {
    background-color: #8B0000;
    color: white;
  }

  table tr:hover {
    background-color: #2a2a2a;
  }

  .btn-outline-danger {
    border-color: #ff4d4d;
    color: #ff4d4d;
  }

  .btn-outline-danger:hover {
    background-color: #ff4d4d;
    color: #fff;
  }

  .btn-success,
  .btn-danger {
    font-weight: 500;
  }

  .badge {
    font-size: 0.9rem;
    padding: 5px 12px;
    border-radius: 20px;
  }

  .badge.bg-warning {
    background-color: #ffc107;
    color: #111;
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
    <h1 class="mb-4">¡Hola, <?php echo htmlspecialchars($nombre_usuario); ?>!</h1>

    <div class="row g-4 mb-5">
      <div class="col-md-4">
        <div class="card p-4 text-center">
          <div class="icon"><i class="fas fa-car"></i></div>
          <h5>Autos publicados</h5>
          <p class="fs-2"><?php echo $autos_publicados; ?></p>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card p-4 text-center">
          <div class="icon"><i class="fas fa-envelope-open-text"></i></div>
          <h5>Solicitudes pendientes</h5>
          <p class="fs-2"><?php echo $solicitudes_pendientes; ?></p>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card p-4 text-center">
          <div class="icon"><i class="fas fa-shopping-cart"></i></div>
          <h5>Autos comprados</h5>
          <p class="fs-2"><?php echo $autos_comprados; ?></p>
        </div>
      </div>
    </div>

    <h3 class="mb-3">Últimos autos publicados</h3>
    <div class="table-responsive mb-5">
      <table class="table table-dark table-striped table-hover align-middle">
        <thead>
          <tr>
            <th>Imagen</th>
            <th>Placa</th>
            <th>Marca</th>
            <th>Modelo</th>
            <th>Año</th>
            <th>Precio</th>
            <th>Ver</th>
          </tr>
        </thead>
        <tbody>
          <?php while($auto = $ultimos_autos->fetch_assoc()): ?>
            <tr>
              <td>
                <?php if (!empty($auto['imagen'])): ?>
                  <img src="imagenes/<?php echo htmlspecialchars($auto['imagen']); ?>" alt="Auto" style="width:80px; border-radius:8px;">
                <?php else: ?>
                  <span>No hay imagen</span>
                <?php endif; ?>
              </td>
              <td><?php echo htmlspecialchars($auto['placa']); ?></td>
              <td><?php echo htmlspecialchars($auto['marca']); ?></td>
              <td><?php echo htmlspecialchars($auto['modelo']); ?></td>
              <td><?php echo htmlspecialchars($auto['anio']); ?></td>
              <td>$<?php echo number_format($auto['precio'], 2); ?></td>
              <td><a href="usu_auto_detalle.php?placa=<?php echo urlencode($auto['placa']); ?>" class="btn btn-sm btn-outline-danger">Ver más</a></td>
            </tr>
          <?php endwhile; ?>
          <?php if ($ultimos_autos->num_rows == 0): ?>
            <tr><td colspan="7" class="text-center">No hay autos publicados aún.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <h3 class="mb-3">Últimas solicitudes recibidas</h3>
    <div class="table-responsive">
      <table class="table table-dark table-striped table-hover align-middle">
        <thead>
          <tr>
            <th>Auto</th>
            <th>Comprador</th>
            <th>Fecha</th>
            <th>Estado</th>
            <th>Acción</th>
          </tr>
        </thead>
        <tbody>
          <?php while($sol = $ultimas_solicitudes->fetch_assoc()): ?>
            <tr>
              <td><?php echo htmlspecialchars($sol['marca'] . ' ' . $sol['modelo'] . " (" . $sol['placa'] . ")"); ?></td>
              <td><?php echo htmlspecialchars($sol['comprador']); ?></td>
              <td><?php echo htmlspecialchars($sol['fecha_solicitud']); ?></td>
              <td>
                <?php if ($sol['estado'] == 'pendiente'): ?>
                  <span class="badge bg-warning text-dark">Pendiente</span>
                <?php elseif ($sol['estado'] == 'aceptado'): ?>
                  <span class="badge bg-success">Aceptado</span>
                <?php else: ?>
                  <span class="badge bg-danger">Rechazado</span>
                <?php endif; ?>
              </td>
              <td>
                <?php if ($sol['estado'] == 'pendiente'): ?>
                  <form method="POST" action="responder_solicitud.php" class="d-flex gap-2">
                    <input type="hidden" name="id" value="<?php echo $sol['id']; ?>">
                    <button type="submit" name="accion" value="aceptado" class="btn btn-sm btn-success">Aceptar</button>
                    <button type="submit" name="accion" value="rechazado" class="btn btn-sm btn-danger">Rechazar</button>
                  </form>
                <?php else: ?>
                  <button class="btn btn-sm btn-secondary" disabled>No disponible</button>
                <?php endif; ?>
              </td>
            </tr>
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
          <?php if ($ultimas_solicitudes->num_rows == 0): ?>
            <tr><td colspan="5" class="text-center">No hay solicitudes recientes.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
