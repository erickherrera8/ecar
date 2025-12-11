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

$busqueda = $_GET['marca'] ?? '';
$busqueda = trim($busqueda);

$marcas = [];
$resultMarcas = $conexion->query("SELECT DISTINCT marca FROM autos ORDER BY marca ASC");
while ($row = $resultMarcas->fetch_assoc()) {
    $marcas[] = $row['marca'];
}

if ($busqueda) {
  $stmt = $conexion->prepare("SELECT placa, marca, modelo, imagen, precio FROM autos WHERE marca LIKE CONCAT('%', ?, '%')");
  $stmt->bind_param("s", $busqueda);
} else {
  $stmt = $conexion->prepare("SELECT placa, marca, modelo, imagen, precio FROM autos");
}
$stmt->execute();
$result = $stmt->get_result();
?>


<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>E-CAR | Compra y Venta de Autos</title>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <style>
    * {
      margin: 0; padding: 0; box-sizing: border-box;
    }

    html {
  scroll-behavior: smooth;
}


    body {
      font-family: 'Montserrat', sans-serif;
      background: #fff;
      color: #111;
      line-height: 1.6;
    }
    a { color: inherit; text-decoration: none; }
    ul { list-style: none; }

    header {
      background: #8B0000;
      height: 60px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 30px;
      color: white;
    }
    .logo {
      font-size: 1.8rem;
      font-weight: 700;
      color: white;
    }
    nav ul {
      display: flex;
      gap: 25px;
    }
    nav ul li a {
      color: white;
      font-weight: 600;
    }
    nav ul li a:hover,
    nav ul li a.active {
      color: #ffcccb;
    }


    .dropdown {
  position: relative;
}

.dropdown-menu {
  display: none;
  position: absolute;
  background-color: #111;
  top: 100%;
  left: 0;
  border-radius: 6px;
  overflow: hidden;
  z-index: 1000;
  min-width: 160px;
}

.dropdown-menu li a {
  display: block;
  padding: 12px 20px;
  color: white;
  font-weight: 500;
  background-color: #111;
  transition: background 0.3s;
}

.dropdown-menu li a:hover {
  background-color: #8B0000;
}

.dropdown:hover .dropdown-menu {
  display: block;
}


    .hero {
      height: 90vh;
      background: url('ford.jpg') center center/cover no-repeat;
      display: flex;
      align-items: center;
      padding-left: 60px;
      color: white;
      position: relative;
    }
    .hero::before {
      content: "";
      position: absolute;
      top: 0; left: 0; right: 0; bottom: 0;
      background: rgba(0,0,0,0.6);
      z-index: 0;
    }
    .hero-content {
      position: relative;
      z-index: 1;
      max-width: 650px;
    }
    .hero h1 {
      font-size: 3.5rem;
      margin-bottom: 20px;
    }
    .hero p {
      font-size: 1.3rem;
      margin-bottom: 30px;
    }
    .btn-primary {
      padding: 15px 40px;
      background: white;
      color: #8B0000;
      border: none;
      border-radius: 30px;
      font-weight: bold;
      font-size: 1.1rem;
      cursor: pointer;
    }
    .btn-primary:hover {
      background: #ffcccb;
    }

    .search-bar {
      margin: 40px auto;
      max-width: 600px;
      display: flex;
      justify-content: center;
    }
    .search-bar input[type="text"] {
      flex: 1;
      padding: 14px 20px;
      border: 2px solid #8B0000;
      border-radius: 30px 0 0 30px;
      font-size: 1.1rem;
    }
    .search-bar button {
      background: #8B0000;
      border: 2px solid #8B0000;
      color: white;
      padding: 14px 25px;
      border-radius: 0 30px 30px 0;
      font-weight: bold;
      cursor: pointer;
    }
    .search-bar button:hover {
      background: #a30000;
    }

    .autos-grid {
      max-width: 1200px;
      margin: 0 auto 60px;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 30px;
      padding: 0 30px;
    }
    .auto-card {
      background: #fff;
      border-radius: 15px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.2);
      overflow: hidden;
      transition: transform 0.3s ease;
      cursor: pointer;
    }
    .auto-card:hover {
      transform: translateY(-10px);
    }
    .auto-card img {
      width: 100%;
      height: 180px;
      object-fit: cover;
    }
    .auto-info {
      padding: 15px 20px;
    }
    .auto-info .marca {
      color: #8B0000;
      font-weight: bold;
      font-size: 1.3rem;
    }
    .auto-info .modelo {
      font-size: 1rem;
      color: #444;
    }

    footer {
      background: #111;
      color: #bbb;
      text-align: center;
      padding: 30px 20px;
      font-size: 0.9rem;
    }
    .redes a {
      color: #bbb;
      margin: 0 10px;
      font-size: 1.5rem;
    }
    .redes a:hover {
      color: #ffcccb;
    }

    .auto-info .precio {
  font-size: 1rem;
  color: #111;
  font-weight: bold;
  margin-top: 5px;
}


.search-bar {
  margin: 40px auto;
  max-width: 600px;
  display: flex;
  flex-direction: column;  
  align-items: center;
}

.search-title {
  color: #8B0000;
  font-weight: 700;
  font-size: 1.5rem;
  margin-bottom: 10px;
}

  </style>
</head>
<body>

<header>
  <div class="logo">E-CAR</div>
  <nav>
  <ul>
    <li><a href="index.php" class="active">Inicio</a></li>

    <li class="dropdown">
      <a href="#">Comprar <i class="fas fa-caret-down"></i></a>
      <ul class="dropdown-menu">
        <?php foreach ($marcas as $marca): ?>
          <li><a href="index.php?marca=<?= urlencode($marca) ?>#busqueda"><?= htmlspecialchars($marca) ?></a></li>
          <?php endforeach; ?>
      </ul>
    </li>

    <li><a href="publicar_autoo.php">Vender</a></li>
    <li><a href="login.html">Iniciar Sesión</a></li>
    <li><a href="formulario.html">Registrarse</a></li>
  </ul>
</nav>

</header>

<section class="hero">
  <div class="hero-content">
    <h1>Tu próximo auto te espera</h1>
    <p>Compra y vende con seguridad, confianza y facilidad.</p>
    <a href="usuario.php" class="btn-primary">Explorar Autos</a>
  </div>
</section>

<section class="search-bar" id="busqueda">
  <h2 class="search-title">Marcas con las que nos manejamos</h2>
  <form method="GET" action="index.php">
    <input type="text" name="marca" placeholder="Buscar por marca..." value="<?= htmlspecialchars($busqueda) ?>" />
    <button type="submit"><i class="fas fa-search"></i></button>
  </form>
</section>



<section class="autos-grid">
  <?php if ($result->num_rows > 0): ?>
    <?php while($auto = $result->fetch_assoc()): ?>
      <div class="auto-card" onclick="location.href='usu_auto_detalle.php?placa=<?= urlencode($auto['placa']) ?>'">
        <?php if (!empty($auto['imagen'])): ?>
          <img src="imagenes/<?= htmlspecialchars($auto['imagen']) ?>" alt="Foto del auto" />
        <?php else: ?>
          <img src="no-image.png" alt="Sin imagen" />
        <?php endif; ?>
        <div class="auto-info">
  <div class="marca"><?= htmlspecialchars($auto['marca']) ?></div>
  <div class="modelo"><?= htmlspecialchars($auto['modelo']) ?></div>
  <div class="precio">$<?= number_format($auto['precio'], 2) ?></div>
</div>

      </div>
    <?php endwhile; ?>
  <?php else: ?>
    <p style="text-align:center; color:#8B0000; font-weight:bold;">No se encontraron autos.</p>
  <?php endif; ?>
</section>

<footer>
  <p>© 2025 E-CAR. Todos los derechos reservados.</p>
  <div class="redes">
    <a href="#"><i class="fab fa-facebook-f"></i></a>
    <a href="#"><i class="fab fa-instagram"></i></a>
    <a href="#"><i class="fab fa-twitter"></i></a>
  </div>
</footer>
<script>
  document.addEventListener("DOMContentLoaded", function () {
    if (window.location.hash === "#busqueda") {
      const target = document.getElementById("busqueda");
      if (target) {
        setTimeout(() => {
          target.scrollIntoView({ behavior: 'smooth' });
        }, 200); 
      }
    }
  });
</script>
</body>
</html>
