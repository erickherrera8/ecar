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


// Consultas
$usuarios = $conexion->query("SELECT COUNT(*) AS total FROM usuarios")->fetch_assoc()['total'];
$autos_totales = $conexion->query("SELECT COUNT(*) AS total FROM autos")->fetch_assoc()['total'];
$autos_vendidos = $conexion->query("
    SELECT COUNT(*) AS total FROM solicitudes_compra 
    WHERE estado = 'aceptado'
")->fetch_assoc()['total'];
$autos_con_ofertas = $conexion->query("
    SELECT COUNT(DISTINCT placa_auto) AS total 
    FROM solicitudes_compra 
    WHERE estado = 'pendiente'
")->fetch_assoc()['total'];
$autos_disponibles = $autos_totales - $autos_vendidos;




?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Administración - E-CAR</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap + FontAwesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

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
        .card {
            border-left: 5px solid transparent;
            transition: transform 0.3s, border-color 0.3s;
        }
        .card:hover {
            transform: scale(1.05);
        }
        .card:nth-child(1) { border-left-color: #007bff; }
        .card:nth-child(2) { border-left-color: #28a745; }
        .card:nth-child(3) { border-left-color: #ffc107; }
        .card:nth-child(4) { border-left-color: #dc3545; }

        .image-container {
            text-align: center;
            margin-top: 40px;
        }

        .image-container img {
    width: 100%;
    height: auto;
    border-radius: 0;
    box-shadow: none;
    display: block;
}

    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
    <<h3><a href="index.php" style="color: inherit; text-decoration: none;">ADMINISTRADOR E-CAR</a></h3>
    <a href="admin.php"><i class="fas fa-home"></i> Panel principal</a>
    <a href="autos_admin.php"><i class="fas fa-car"></i> Ver Autos</a>
    <a href="gestion_autos.php"><i class="fas fa-edit"></i> Gestión de Autos</a>
    <a href="usuarios.php"><i class="fas fa-users"></i> Ver Usuarios</a>
    <div class="logout-btn">
      <a href="logout.php" class="btn btn-danger w-100 mt-4"><i class="fas fa-sign-out-alt"></i> Cerrar sesión</a>
    </div>
  </div>

    <!-- Main Content -->
    <div class="content">
        <h1 class="mb-4">Bienvenido Administrador</h1>

        <div class="row g-4">
            <div class="col-md-3">
                <div class="card shadow-sm p-3 text-center">
                    <h5>Usuarios registrados</h5>
                    <p class="fs-3 text-primary"><i class="fas fa-users"></i> <?php echo $usuarios; ?></p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow-sm p-3 text-center">
                    <h5>Autos publicados</h5>
                    <p class="fs-3 text-success"><i class="fas fa-car"></i> <?php echo $autos_totales; ?></p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow-sm p-3 text-center">
                    <h5>Autos vendidos</h5>
                    <p class="fs-3 text-danger"><i class="fas fa-check-circle"></i> <?php echo $autos_vendidos; ?></p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow-sm p-3 text-center">
                    <h5>Con ofertas</h5>
                    <p class="fs-3 text-warning"><i class="fas fa-gavel"></i> <?php echo $autos_con_ofertas; ?></p>
                </div>
            </div>
        </div>

        <!-- Imagen decorativa -->
        <div class="image-container mt-5">
            <img src="fotoadmin.jpg" alt="E-CAR Admin">
        </div>
    </div>

</body>
</html>
