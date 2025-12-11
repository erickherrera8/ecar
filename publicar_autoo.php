<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Publicar Auto | E-CAR</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <style>
    * {
      margin: 0; padding: 0; box-sizing: border-box;
      font-family: 'Segoe UI', sans-serif;
    }

    body {
      background: url('ford.jpg') no-repeat center center fixed;
      background-size: cover;
      position: relative;
      color: #eee;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    body::before {
      content: "";
      position: fixed;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: rgba(0,0,0,0.6);
      z-index: -1;
    }

    header {
      background-color: #8B0000;
      padding: 15px 40px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .logo {
      font-size: 2em;
      color: white;
      font-weight: bold;
      letter-spacing: 2px;
    }

    nav ul {
      list-style: none;
      display: flex;
      gap: 20px;
    }

    nav a {
      text-decoration: none;
      color: white;
      font-weight: bold;
      transition: color 0.3s;
    }

    nav a:hover {
      color: #ffcccb;
    }

    main {
      flex: 1;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 40px 20px;
    }

    .form-container {
      background-color: rgba(42, 42, 42, 0.9);
      padding: 40px 30px;
      border-radius: 12px;
      box-shadow: 0 8px 16px rgba(0,0,0,0.8);
      width: 100%;
      max-width: 500px;
    }

    .form-container h2 {
      margin-bottom: 25px;
      color: #ffcccb;
      text-align: center;
    }

    label {
      display: block;
      margin-bottom: 8px;
      color: #ffcccb;
      font-weight: bold;
    }

    input[type="text"],
    input[type="number"],
    input[type="file"],
    textarea {
      width: 100%;
      padding: 12px 15px;
      margin-bottom: 20px;
      border-radius: 8px;
      border: none;
      font-size: 1rem;
    }

    textarea {
      resize: vertical;
      min-height: 100px;
    }

    button {
      width: 100%;
      background-color: #8B0000;
      color: white;
      font-weight: bold;
      padding: 14px;
      font-size: 1.1rem;
      border: none;
      border-radius: 25px;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    button:hover {
      background-color: #a30000;
    }

    #resultado {
      margin-top: 20px;
      color: #ff6666;
      font-weight: 600;
      text-align: center;
    }

    footer {
      background-color: #111;
      color: #bbb;
      text-align: center;
      padding: 30px 20px;
      border-top: 4px solid #8B0000;
    }

    .redes a {
      color: #bbb;
      margin: 0 10px;
      font-size: 1.5em;
      transition: color 0.3s;
      text-decoration: none;
    }

    .redes a:hover {
      color: #ffcccb;
    }
  </style>
</head>
<body>

  <header>
    <div class="logo">E-CAR</div>
    <nav>
      <ul>
        <li><a href="index.html">Inicio</a></li>
        <li><a href="usuario.php">Comprar</a></li>
        <li><a href="publicar_autoo.php">Vender</a></li>
        <li><a href="login.html">Iniciar Sesión</a></li>
        <li><a href="formulario.html">Registrarse</a></li>
      </ul>
    </nav>
  </header>

  <main>
    <div class="form-container">
      <h2>Publicar Auto</h2>
      <form id="formAuto" enctype="multipart/form-data" method="POST">
        <label for="placa"><i class="fas fa-car"></i> Placa:</label>
        <input type="text" name="placa" id="placa" required>

        <label for="marca"><i class="fas fa-flag-checkered"></i> Marca:</label>
        <input type="text" name="marca" id="marca" required>

        <label for="modelo"><i class="fas fa-car-side"></i> Modelo:</label>
        <input type="text" name="modelo" id="modelo" required>

        <label for="anio"><i class="fas fa-calendar-alt"></i> Año:</label>
        <input type="number" name="anio" id="anio" required>

        <label for="precio"><i class="fas fa-dollar-sign"></i> Precio:</label>
        <input type="number" name="precio" id="precio" step="0.01" required>

        <label for="descripcion"><i class="fas fa-align-left"></i> Descripción:</label>
        <textarea name="descripcion" id="descripcion" required></textarea>

        <label for="imagen"><i class="fas fa-image"></i> Imagen:</label>
        <input type="file" name="imagen" id="imagen" accept="image/*" required>

        <button type="submit">Publicar</button>
      </form>
      <div id="resultado"></div>
    </div>
  </main>

  <footer>
    <p>© 2025 E-CAR. Todos los derechos reservados.</p>
    <div class="redes">
      <a href="#"><i class="fab fa-facebook-f"></i></a>
      <a href="#"><i class="fab fa-instagram"></i></a>
      <a href="#"><i class="fab fa-twitter"></i></a>
    </div>
  </footer>

  <script>
    $('#formAuto').submit(function(e) {
      e.preventDefault();
      var formData = new FormData(this);

      $.ajax({
        url: 'publicar_auto.php',
        type: 'POST',
        data: formData,
        contentType: false,
        processData: false,
        success: function(res) {
  if (res.trim() === "ok") {
    window.location.href = "usu_mis_autos.php";
  } else {
    $('#resultado').html(res);
  }
},
        error: function(xhr, status, error) {
          $('#resultado').html("Error en la subida: " + error);
        }
      });
    });
  </script>

</body>
</html>
