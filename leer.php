<!doctype html>
<html lang="es">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lista de Vendedores</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
      body {
        background-color: #0d0d0d;
        color: #f8d6ff;
        font-family: 'Poppins', sans-serif;
      }

      h1 {
        font-weight: 700;
        color: #ff66b2;
        text-shadow: 0 0 10px #ff66b2;
      }

      .container {
        margin-top: 70px;
      }

      .card {
        background-color: #1a1a1a;
        border: 1px solid #ff66b2;
        border-radius: 15px;
        box-shadow: 0 0 15px #ff66b2;
      }

      thead {
        background-color: #ff66b2;
        color: #0d0d0d;
        font-weight: bold;
      }

      tbody tr:hover {
        background-color: #ff99cc33;
        transition: 0.2s;
      }

      .btn-xs {
        font-size: 0.8rem;
        padding: 5px 10px;
        border-radius: 10px;
        font-weight: 500;
      }

      .btn-danger {
        background-color: #ff4d94;
        border: none;
      }

      .btn-danger:hover {
        background-color: #ff3385;
        box-shadow: 0 0 10px #ff66b2;
      }

      .btn-info {
        background-color: #ff99cc;
        border: none;
        color: #1a1a1a;
      }

      .btn-info:hover {
        background-color: #ffb3d9;
        box-shadow: 0 0 10px #ff66b2;
      }

      .btn-agregar {
        background-color: #ff66b2;
        border: none;
        color: #0d0d0d;
        font-weight: 600;
        box-shadow: 0 0 10px #ff66b2;
      }

      .btn-agregar:hover {
        background-color: #ff99cc;
        box-shadow: 0 0 15px #ff99cc;
      }
    </style>
  </head>

  <body>
    <div class="container text-center">
      <div class="card p-4 shadow-lg">
        <h1 class="mb-4">Lista de Vendedores</h1>

        <div class="mb-3 text-end">
          <a href="crear.php" class="btn btn-agregar">+ Agregar Nuevo</a>
        </div>

        <table class="table table-dark table-hover align-middle mb-0">
          <thead>
            <tr>
              <th scope="col">ID</th>
              <th scope="col">Nombre</th>
              <th scope="col">Dirección</th>
              <th scope="col">Fecha</th>
              <th scope="col" colspan="2" class="text-center">Acciones</th>
            </tr>
          </thead>
          <tbody>
            <?php
              include("conexion.php");
              $sql = "SELECT * FROM vendedor";
              $con_sql = mysqli_query($conexion, $sql);

              while ($rows = mysqli_fetch_array($con_sql)) {
                  echo '
                  <tr>
                      <td>' . $rows['id'] . '</td>
                      <td>' . $rows['vendedor'] . '</td>
                      <td>' . $rows['direccion'] . '</td>
                      <td>' . $rows['fechaventa'] . '</td>
                      <td class="text-center">
                          <a class="btn btn-danger btn-xs" href="leer.php?eli_id=' . $rows['id'] . '">
                              Eliminar
                          </a>
                      </td>
                      <td class="text-center">
                          <a class="btn btn-info btn-xs" href="conexion_detalle.php?det_id=' . $rows['id'] . '">
                              Detalle
                          </a>
                      </td>
                  </tr>';
              }
            ?>
          </tbody>
        </table>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
