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

// Recibir filtros del buscador (por GET)
$marca = isset($_GET['marca']) ? trim($_GET['marca']) : '';
$modelo = isset($_GET['modelo']) ? trim($_GET['modelo']) : '';
$anio = isset($_GET['anio']) ? intval($_GET['anio']) : 0;
$precio_max = isset($_GET['precio_max']) ? floatval($_GET['precio_max']) : 0;

// Construir consulta SQL con filtros dinámicos
$sql = "SELECT * FROM autos WHERE cedula_usuario != ? AND placa NOT IN (
            SELECT placa_auto FROM solicitudes_compra WHERE estado = 'aceptado'
        )";

$params = [];
$types = "s";
$params[] = $cedula_usuario;

if ($marca !== '') {
    $sql .= " AND marca LIKE ?";
    $types .= "s";
    $params[] = "%$marca%";
}
if ($modelo !== '') {
    $sql .= " AND modelo LIKE ?";
    $types .= "s";
    $params[] = "%$modelo%";
}
if ($anio > 0) {
    $sql .= " AND anio = ?";
    $types .= "i";
    $params[] = $anio;
}
if ($precio_max > 0) {
    $sql .= " AND precio <= ?";
    $types .= "d";
    $params[] = $precio_max;
}

$sql .= " ORDER BY anio DESC, precio ASC";

$stmt = $conexion->prepare($sql);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$resultDisponibles = $stmt->get_result();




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
  <title>Autos Disponibles | E-CAR</title>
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

    h1 {
      color: #ffcccb;
      margin-bottom: 25px;
      text-align: center;
    }

    /* Contenedor para el filtro */
    .filtros {
      margin-bottom: 30px;
      background: #222;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 6px 12px rgba(255, 0, 0, 0.3);
    }

    .auto {
      background-color: #1f1f1f;
      border-radius: 12px;
      box-shadow: 0 8px 16px rgba(255, 0, 0, 0.2);
      margin-bottom: 30px;
      padding: 20px;
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
    }

    .auto img {
  width: 300px;          /* Ancho fijo horizontal */
  height: 180px;         /* Alto para aspecto horizontal */
  border-radius: 10px;
  object-fit: cover;     /* Recorta la imagen si no encaja */
  flex-shrink: 0;
  background-color: #000; /* Por si la imagen tarda en cargar */
}


    .auto-details {
      flex: 1;
      min-width: 250px;
    }

    .auto-details p {
      margin: 6px 0;
    }

    textarea {
      width: 100%;
      max-width: 300px;
      border-radius: 8px;
      padding: 10px;
      margin-bottom: 10px;
      resize: vertical;
    }

    .btn {
      background-color: #8B0000;
      color: white;
      font-weight: bold;
      padding: 10px 18px;
      font-size: 0.95rem;
      border: none;
      border-radius: 25px;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    .btn:hover {
      background-color: #a30000;
    }

    .no-autos {
      color: #ff6666;
      text-align: center;
      font-weight: 600;
      font-size: 1.2rem;
      margin-top: 40px;
    }

    @media (max-width: 768px) {
      .auto {
        flex-direction: column;
        align-items: center;
      }
      .auto-details, textarea {
        width: 100%;
        text-align: center;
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
    <h1>Autos Disponibles para Comprar - <?= htmlspecialchars($nombre_usuario) ?></h1>

    <section class="filtros">
      <form method="GET" action="usu_autos_disponibles.php" class="row g-3 align-items-center">
        <div class="col-md-3">
          <label for="marca" class="form-label">Marca</label>
          <input type="text" id="marca" name="marca" value="<?= htmlspecialchars($marca) ?>" class="form-control" placeholder="Ejemplo: Toyota" />
        </div>
        <div class="col-md-3">
          <label for="modelo" class="form-label">Modelo</label>
          <input type="text" id="modelo" name="modelo" value="<?= htmlspecialchars($modelo) ?>" class="form-control" placeholder="Ejemplo: Corolla" />
        </div>
        <div class="col-md-2">
          <label for="anio" class="form-label">Año</label>
          <input type="number" id="anio" name="anio" min="1900" max="<?= date('Y') ?>" value="<?= $anio > 0 ? $anio : '' ?>" class="form-control" placeholder="2020" />
        </div>
        <div class="col-md-2">
          <label for="precio_max" class="form-label">Precio Máximo</label>
          <input type="number" id="precio_max" name="precio_max" min="0" step="0.01" value="<?= $precio_max > 0 ? $precio_max : '' ?>" class="form-control" placeholder="10000.00" />
        </div>
        <div class="col-md-2 d-flex align-items-end">
          <button type="submit" class="btn w-100"><i class="fas fa-filter"></i> Filtrar</button>
        </div>
      </form>
    </section>

    <?php if ($resultDisponibles->num_rows > 0): ?>
      <?php while($auto = $resultDisponibles->fetch_assoc()): ?>
        <div class="auto">
          <?php if (!empty($auto['imagen'])): ?>
            <img src="imagenes/<?= htmlspecialchars($auto['imagen']) ?>" alt="Auto">
          <?php endif; ?>

          <div class="auto-details">
            <p><b>Placa:</b> <?= htmlspecialchars($auto['placa']) ?></p>
            <p><b>Marca:</b> <?= htmlspecialchars($auto['marca']) ?></p>
            <p><b>Modelo:</b> <?= htmlspecialchars($auto['modelo']) ?></p>
            <p><b>Año:</b> <?= htmlspecialchars($auto['anio']) ?></p>
            <p><b>Precio:</b> $<?= number_format($auto['precio'], 2) ?></p>
            <p><b>Descripción:</b> <?= htmlspecialchars($auto['descripcion']) ?></p>

            <form class="mt-3 solicitud-form">
            <input type="hidden" name="placa_auto" value="<?= htmlspecialchars($auto['placa']) ?>">
              <textarea name="comentario" rows="3" placeholder="Escribe tu oferta y número de contacto..." required></textarea>
              <button type="submit" class="btn" data-placa="<?= htmlspecialchars($auto['placa']) ?>">
  <i class="fas fa-paper-plane"></i> Solicitar Compra
</button>
            </form>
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
      <p class="no-autos">No hay autos disponibles para comprar en este momento.</p>
    <?php endif; ?>
  </main>
  <script>
document.querySelectorAll('.solicitud-form').forEach(form => {
  form.addEventListener('submit', async function(e) {
    e.preventDefault(); // Evita el envío tradicional

    const button = form.querySelector('button[type="submit"]');
    const comentario = form.querySelector('textarea').value.trim();
    const placa = button.dataset.placa;

    if (!comentario) {
      alert("Debes escribir tu oferta y número de contacto.");
      return;
    }

    try {
      const formData = new FormData();
      formData.append('placa_auto', placa);
      formData.append('comentario', comentario);

      const response = await fetch('solicitar_compra.php', {
        method: 'POST',
        body: formData
      });

      const text = await response.text();

      alert(text); // Puedes usar una librería como SweetAlert para algo más elegante

      // Si fue exitosa, puedes limpiar el textarea
      if (text.includes('correctamente')) {
        form.querySelector('textarea').value = '';
      }

    } catch (error) {
      alert("Hubo un error al enviar la solicitud.");
      console.error(error);
    }
  });
});
</script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
