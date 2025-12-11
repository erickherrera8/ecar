<?php
session_start();
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header("Location: login.html");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Gestión de Autos | E-CAR</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />

  <!-- Bootstrap y FontAwesome -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- DataTables -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.dataTables.min.css">
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>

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
    .form-container {
      background: white;
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    h2 {
      color: #8B0000;
      margin-bottom: 20px;
    }
    button {
      margin-top: 10px;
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

  <!-- Contenido principal -->
  <div class="content">
    <h2><i class="fas fa-edit"></i> Gestión de Autos</h2>

    <div class="form-container">
      <form id="formAuto">
        <div class="row g-3">
          <div class="col-md-6">
            <input type="text" name="placa" class="form-control" placeholder="Placa" required>
          </div>
          <div class="col-md-6">
            <input type="text" name="cedula_usuario" class="form-control" placeholder="Cédula del Usuario" required>
          </div>
          <div class="col-md-6">
            <input type="text" name="marca" class="form-control" placeholder="Marca" required>
          </div>
          <div class="col-md-6">
            <input type="text" name="modelo" class="form-control" placeholder="Modelo" required>
          </div>
          <div class="col-md-6">
            <input type="number" name="anio" class="form-control" placeholder="Año" required>
          </div>
          <div class="col-md-6">
            <input type="number" step="0.01" name="precio" class="form-control" placeholder="Precio" required>
          </div>
          <div class="col-12">
            <textarea name="descripcion" class="form-control" placeholder="Descripción" required></textarea>
          </div>
          <div class="col-md-6">
            <input type="text" name="imagen" class="form-control" placeholder="Nombre de Imagen.jpg" required>
          </div>
          <div class="col-md-6">
            <select name="estado" class="form-select" required>
              <option value="disponible">Disponible</option>
              <option value="vendido">Vendido</option>
              <option value="pendiente">Pendiente</option>
            </select>
          </div>
          <div class="col-12 d-flex gap-2">
            <button type="submit" class="btn btn-success" data-action="insertar">Insertar</button>
          </div>
        </div>
      </form>
    </div>

    <div id="resultado" class="mt-4"></div>
  </div>

  <!-- JS para manejar las acciones -->
  <script>
  let accion = 'insertar';

  $('#formAuto button[type="submit"]').click(function(e) {
    e.preventDefault();
    accion = $(this).data('action');

    const formData = $('#formAuto').serialize() + '&accion=' + accion;

    $.post('autos_handler.php', formData, function(res) {
      $('#resultado').html(res);
      inicializarDataTable(); // reinicia DataTable si hay tabla
    });
  });

  $('#btnConsultar').click(function() {
    const placa = $('input[name="placa"]').val();
    if (placa.trim() === '') {
      alert('Ingrese una placa para consultar.');
      return;
    }
    $.post('autos_handler.php', { accion: 'consultar', placa: placa }, function(res) {
      $('#resultado').html(res);
      inicializarDataTable();
    });
  });

  function inicializarDataTable() {
    setTimeout(() => {
      if ($('#tablaAutos').length) {
        $('#tablaAutos').DataTable({
          destroy: true,
          dom: 'Bfrtip',
          buttons: ['copy', 'csv', 'excel', 'pdf', 'print'],
          language: {
            url: "//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json"
          }
        });
      }
    }, 300);
  }

  $(document).ready(function() {
    // Mostrar todos los autos al cargar la página
    $.post('autos_handler.php', { accion: 'consultar_todos' }, function(res) {
      $('#resultado').html(res);
      inicializarDataTable();
    });
  });


  // Evento para botón actualizar
$('#resultado').on('click', '.actualizar-auto', function() {
  const placa = $(this).data('placa');
  $.post('autos_handler.php', { accion: 'consultar', placa }, function(res) {
    $('#resultado').html(res);
    inicializarDataTable();
  });
});

// Evento para botón eliminar
$('#resultado').on('click', '.eliminar-auto', function() {
  const placa = $(this).data('placa');
  if (confirm('¿Estás seguro de eliminar este auto?')) {
    $.post('autos_handler.php', { accion: 'eliminar', placa }, function(res) {
      alert(res);
      // Volver a cargar todos los autos
      $.post('autos_handler.php', { accion: 'consultar_todos' }, function(res) {
        $('#resultado').html(res);
        inicializarDataTable();
      });
    });
  }
});

</script>


</body>
</html>
