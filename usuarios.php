<?php

?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Gestión de Usuarios | E-CAR</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  
  <!-- Bootstrap y FontAwesome -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <!-- DataTables -->
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.dataTables.min.css" />

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

  <style>
    body {
      display: flex;
      min-height: 100vh;
      background-color: #f8f9fa;
    }
    .sidebar {
      width: 250px;
      background-color: #343a40;
      color: white;
      padding-top: 20px;
      height: 100vh;
      position: fixed;
    }
    .sidebar h4 {
      text-align: center;
      font-weight: bold;
      margin-bottom: 20px;
    }
    .sidebar a {
      display: block;
      color: white;
      padding: 12px 20px;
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
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      margin-bottom: 30px;
    }
    h2 {
      color: #8B0000;
      margin-bottom: 20px;
    }
    button {
      margin-top: 10px;
    }
    .btn-secondary {
      margin-left: 10px;
    }
    table.dataTable thead {
      background-color: #8B0000;
      color: white;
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
    <h2>Gestión de Usuarios</h2>

    <!-- Formulario -->
    <div class="form-container">
      <form id="formUsuario">
        <div class="row">
          <div class="col-md-6 mb-3">
            <input type="text" class="form-control" name="cedula" placeholder="Cédula" required>
          </div>
          <div class="col-md-6 mb-3">
            <input type="text" class="form-control" name="nombre" placeholder="Nombre" required>
          </div>
          <div class="col-md-6 mb-3">
            <input type="email" class="form-control" name="correo" placeholder="Correo" required>
          </div>
          <div class="col-md-6 mb-3">
            <input type="text" class="form-control" name="telefono" placeholder="Teléfono">
          </div>
          <div class="col-md-6 mb-3">
            <input type="password" class="form-control" name="clave" placeholder="Clave" required>
          </div>
          <div class="col-md-6 mb-3">
            <select name="rol" class="form-select" required>
              <option value="">-- Rol --</option>
              <option value="admin">Administrador</option>
              <option value="usuario">Usuario</option>
            </select>
          </div>
        </div>
        <button type="submit" class="btn btn-primary" id="btnGuardar">Guardar</button>
        <button type="button" class="btn btn-secondary" id="btnCancelar" style="display:none;">Cancelar</button>
      </form>
    </div>

    <!-- Tabla -->
    <table id="tablaUsuarios" class="display table table-bordered table-striped w-100">
      <thead>
        <tr>
          <th>Cédula</th>
          <th>Nombre</th>
          <th>Correo</th>
          <th>Teléfono</th>
          <th>Rol</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody></tbody>
    </table>
  </div>

  <!-- DataTables Scripts -->
  <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
  <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>

  <!-- JS Lógica -->
  <script>
    let tabla;

    function cargarUsuarios() {
      $.post("crudusu_acciones.php", { accion: "consultar", cedula: "" }, function(data) {
        let filas = data.map(function(user) {
          return [
            user.cedula,
            user.nombre,
            user.correo,
            user.telefono,
            user.rol,
            `<button class="btn btn-sm btn-warning editar" data-cedula="${user.cedula}">Editar</button>
             <button class="btn btn-sm btn-danger eliminar" data-cedula="${user.cedula}">Eliminar</button>`
          ];
        });
        tabla.clear().rows.add(filas).draw();
      }, "json");
    }

    function limpiarFormulario() {
      $('#formUsuario')[0].reset();
      $('input[name="cedula"]').prop('readonly', false);
      $('#btnGuardar').text('Guardar');
      $('#btnCancelar').hide();
    }

    $(document).ready(function() {
      tabla = $('#tablaUsuarios').DataTable({
        dom: 'Bfrtip',
        buttons: ['copy', 'csv', 'excel', 'pdf', 'print']
      });

      cargarUsuarios();

      $('#formUsuario').submit(function(e) {
        e.preventDefault();
        let accion = ($('#btnGuardar').text() === 'Guardar') ? 'insertar' : 'actualizar';

        $.post("crudusu_acciones.php", $(this).serialize() + "&accion=" + accion, function(response) {
          if (typeof response === "string") response = JSON.parse(response);
          if (response.success) {
            alert(response.message);
            cargarUsuarios();
            limpiarFormulario();
          } else {
            alert("Error: " + response.message);
          }
        });
      });

      $('#tablaUsuarios').on('click', '.editar', function() {
        let cedula = $(this).data('cedula');
        $.post("crudusu_acciones.php", { accion: "consultar", cedula }, function(data) {
          if (data.length > 0) {
            let u = data[0];
            $('input[name="cedula"]').val(u.cedula).prop('readonly', true);
            $('input[name="nombre"]').val(u.nombre);
            $('input[name="correo"]').val(u.correo);
            $('input[name="telefono"]').val(u.telefono);
            $('input[name="clave"]').val('');
            $('select[name="rol"]').val(u.rol);
            $('#btnGuardar').text('Actualizar');
            $('#btnCancelar').show();
          }
        }, "json");
      });

      $('#tablaUsuarios').on('click', '.eliminar', function() {
        if (confirm("¿Seguro que deseas eliminar este usuario?")) {
          let cedula = $(this).data('cedula');
          $.post("crudusu_acciones.php", { accion: "eliminar", cedula }, function(response) {
            if (typeof response === "string") response = JSON.parse(response);
            if (response.success) {
              alert(response.message);
              cargarUsuarios();
            } else {
              alert("Error: " + response.message);
            }
          });
        }
      });

      $('#btnCancelar').click(function() {
        limpiarFormulario();
      });
    });
  </script>

</body>
</html>
