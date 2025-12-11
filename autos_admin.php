<?php
session_start();
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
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
$sql = "SELECT a.*, u.nombre FROM autos a JOIN usuarios u ON a.cedula_usuario = u.cedula";
$result = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Autos Publicados - Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap + FontAwesome + jQuery -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <style>
        body {
            display: flex;
            min-height: 100vh;
            background-color: #f4f6f9;
        }
        .sidebar {
            width: 250px;
            background-color: #343a40;
            color: white;
            height: 100vh;
            position: fixed;
            padding-top: 20px;
        }
        .sidebar h4 {
            text-align: center;
            margin-bottom: 30px;
        }
        .sidebar a {
            color: white;
            padding: 12px 20px;
            display: block;
            text-decoration: none;
            transition: background 0.3s;
        }
        .sidebar a:hover {
            background-color: #495057;
        }
        .logout-btn {
            position: absolute;
            bottom: 20px;
            width: 100%;
            text-align: center;
        }
        .content {
            margin-left: 250px;
            padding: 30px;
            width: 100%;
        }
        .card-auto {
            background-color: #fff;
            border-left: 5px solid #007bff;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 10px;
        }
        .card-auto img {
            width: 100%;
            max-width: 200px;
            height: auto;
            border-radius: 8px;
        }
        #buscador {
            margin-bottom: 30px;
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
    <h4>Administrador E-CAR</h4>
    <a href="admin.php"><i class="fas fa-home"></i> Panel principal</a>
    <a href="autos_admin.php"><i class="fas fa-car"></i> Ver Autos</a>
    <a href="gestion_autos.php"><i class="fas fa-edit"></i> Gestión de Autos</a>
    <a href="usuarios.php"><i class="fas fa-users"></i> Ver Usuarios</a>
    <div class="logout-btn">
      <a href="logout.php" class="btn btn-danger w-100 mt-4"><i class="fas fa-sign-out-alt"></i> Cerrar sesión</a>
    </div>
  </div>

    <!-- Main content -->
    <div class="content">
        <h2 class="mb-4"><i class="fas fa-car"></i> Autos Publicados por Usuarios</h2>

        <!-- Buscador -->
        <input type="text" id="buscador" class="form-control" placeholder="Buscar por marca, año, descripción o precio...">

        <!-- Lista de autos -->
        <div id="lista-autos">
        <?php if ($result->num_rows > 0): ?>
            <?php while ($auto = $result->fetch_assoc()): ?>
                <div class="card-auto row align-items-center auto-item">
                    <div class="col-md-3">
                        <?php if (!empty($auto['imagen'])): ?>
                            <img src="imagenes/<?php echo htmlspecialchars($auto['imagen']); ?>" alt="Auto">
                        <?php else: ?>
                            <img src="https://via.placeholder.com/200x150?text=Sin+imagen" alt="Sin imagen">
                        <?php endif; ?>
                    </div>
                    <div class="col-md-9">
                        <h5 class="marca-modelo"><strong><?php echo htmlspecialchars($auto['marca']) . " " . htmlspecialchars($auto['modelo']); ?></strong> (<?php echo $auto['anio']; ?>)</h5>
                        <p><strong>Publicado por:</strong> <?php echo htmlspecialchars($auto['nombre']); ?></p>
                        <p class="placa"><strong>Placa:</strong> <?php echo htmlspecialchars($auto['placa']); ?></p>
                        <p class="precio"><strong>Precio:</strong> $<?php echo number_format($auto['precio'], 2); ?></p>
                        <p class="descripcion"><strong>Descripción:</strong> <?php echo htmlspecialchars($auto['descripcion']); ?></p>
                        <p class="anio" style="display:none;"><?php echo $auto['anio']; ?></p>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No hay autos publicados actualmente.</p>
        <?php endif; ?>
        </div>
    </div>

    <!-- Filtro por JS -->
    <script>
        $(document).ready(function() {
            $("#buscador").on("keyup", function() {
                var valor = $(this).val().toLowerCase();
                $(".auto-item").filter(function() {
                    $(this).toggle(
                        $(this).text().toLowerCase().indexOf(valor) > -1
                    );
                });
            });
        });
    </script>

</body>
</html>
