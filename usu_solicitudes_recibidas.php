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

$sqlSolicitudes = $conexion->prepare("
    SELECT sc.id, sc.estado, sc.fecha_solicitud, sc.comentario, a.placa, a.marca, a.modelo, a.imagen, u.nombre AS comprador
    FROM solicitudes_compra sc
    JOIN autos a ON sc.placa_auto = a.placa
    JOIN usuarios u ON sc.cedula_comprador = u.cedula
    WHERE a.cedula_usuario = ?
    ORDER BY sc.fecha_solicitud DESC
");
$sqlSolicitudes->bind_param("s", $cedula_usuario);
$sqlSolicitudes->execute();
$resultSolicitudes = $sqlSolicitudes->get_result();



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
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Solicitudes Recibidas | E-CAR</title>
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
}

/* Nueva estructura: flex para la tarjeta */
.solicitud {
  background-color: #1f1f1f;
  border-radius: 14px;
  box-shadow: 0 8px 16px rgba(255, 0, 0, 0.2);
  margin-bottom: 25px;
  display: flex;
  gap: 20px;
  overflow: hidden;
  transition: transform 0.3s ease;
  align-items: center;
  padding: 15px 20px;
}

.solicitud:hover {
  transform: translateY(-5px);
}

/* Imagen con tamaño fijo, ancho controlado */
.solicitud img {
  width: 200px;
  height: auto;
  border-radius: 10px;
  object-fit: cover;
  flex-shrink: 0;
  box-shadow: 0 4px 10px rgba(255, 0, 0, 0.3);
}

/* Contenido textual ocupa el resto del espacio */
.solicitud .body {
  flex: 1;
}

/* Espaciado dentro del texto */
.solicitud .body p {
  margin: 6px 0;
  line-height: 1.4;
}

.comentario {
  background: #2a2a2a;
  border-left: 5px solid #8B0000;
  padding: 10px 15px;
  font-style: italic;
  color: #ffcccb;
  margin-top: 10px;
  white-space: pre-wrap;
  border-radius: 6px;
}

/* Botones más compactos y con margen */
.btn {
  margin-right: 10px;
  padding: 6px 14px;
  font-size: 0.9rem;
}

#logo-link {
  color: inherit;
  text-decoration: none;
}

#logo-link:hover {
  color: #ff4d4d; /* efecto hover opcional */
}


/* Para pantallas pequeñas, que pase a columna */
@media (max-width: 768px) {
  .solicitud {
    flex-direction: column;
    align-items: center;
  }
  .solicitud img {
    width: 90%;
    max-width: 300px;
  }
  .solicitud .body {
    width: 100%;
    margin-top: 15px;
    text-align: center;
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
    <h1 class="mb-4">Solicitudes Recibidas - <?= htmlspecialchars($nombre_usuario) ?></h1>

    <?php if ($resultSolicitudes->num_rows > 0): ?>
      <?php while($sol = $resultSolicitudes->fetch_assoc()): ?>
        <div class="solicitud">
          <?php if (!empty($sol['imagen'])): ?>
            <img src="imagenes/<?= htmlspecialchars($sol['imagen']) ?>" alt="Imagen del auto">
          <?php endif; ?>
          <div class="body">
            <p><b>Auto:</b> <?= htmlspecialchars($sol['marca'] . " " . $sol['modelo'] . " (" . $sol['placa'] . ")") ?></p>
            <p><b>Comprador:</b> <?= htmlspecialchars($sol['comprador']) ?></p>
            <p><b>Fecha:</b> <?= htmlspecialchars($sol['fecha_solicitud']) ?></p>
            <p><b>Estado:</b> <?= ucfirst(htmlspecialchars($sol['estado'])) ?></p>

            <div class="comentario">
              <b>Oferta / Comentario:</b><br>
              <?= nl2br(htmlspecialchars($sol['comentario'])) ?>
            </div>

            <?php if ($sol['estado'] === 'pendiente'): ?>
              <form class="mt-3 form-respuesta" data-id="<?= $sol['id'] ?>">
              <input type="hidden" name="id" value="<?= $sol['id'] ?>">
              <button type="button" data-accion="aceptado" class="btn btn-success btn-sm btn-accion">
  <i class="fas fa-check"></i> Aceptar
</button>
<button type="button" data-accion="rechazado" class="btn btn-danger btn-sm btn-accion">
  <i class="fas fa-times"></i> Rechazar
</button>

              </form>
            <?php endif; ?>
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
    <?php else: ?>
      <p class="no-solicitudes">No tienes solicitudes para tus autos aún.</p>
    <?php endif; ?>
  </main>
  <script>
document.querySelectorAll('.btn-accion').forEach(boton => {
  boton.addEventListener('click', async function () {
    const form = boton.closest('.form-respuesta');
    const id = form.dataset.id;
    const accion = boton.dataset.accion;

    const formData = new FormData();
    formData.append('id', id);
    formData.append('accion', accion);

    try {
      const response = await fetch('responder_solicitud.php', {
        method: 'POST',
        body: formData
      });

      const mensaje = await response.text();
      
      // Mostrar alerta y recargar (o puedes ocultar el bloque si prefieres)
      alert(`Solicitud ${accion === 'aceptado' ? 'aceptada' : 'rechazada'} correctamente.`);
      location.reload();

    } catch (error) {
      alert('Hubo un error al procesar la solicitud.');
      console.error(error);
    }
  });
});
</script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
