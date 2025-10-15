<?php
include 'conexion.php';

if (isset($_POST['submit_form'])) {
    $id = $_POST['id'];
    $vendedor = $_POST['vendedor'];
    $direccion = $_POST['direccion'];
    $fechaventa = $_POST['fechaventa'];

    $sql = "INSERT INTO vendedor (id, vendedor, direccion, fechaventa)
            VALUES ('$id', '$vendedor', '$direccion', '$fechaventa')";
    $con_sql = mysqli_query($conexion, $sql);

    if ($con_sql) {
        header("Location: leer.php");
        exit();
    } else {
        echo "Error al insertar: " . mysqli_error($conexion);
    }
}
?>

<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Agregar Vendedor</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #0d0d0d;
      color: #ffe6f7;
      font-family: 'Poppins', sans-serif;
    }

    h1 {
      color: #ff66b2;
      text-shadow: 0 0 10px #ff66b2;
      font-weight: 700;
    }

    .card {
      background: linear-gradient(145deg, #1a1a1a, #2a2a2a);
      border: 2px solid #ff66b2;
      border-radius: 20px;
      box-shadow: 0 0 25px #ff66b2aa;
      max-width: 500px;
      margin: auto;
    }

    label {
      color: #ffb3d9;
      font-weight: 600;
    }

    .form-control {
      background-color: #2b2b2b;
      color: #ffffff;
      border: 1px solid #ff66b2;
      border-radius: 10px;
    }

    .form-control:focus {
      border-color: #ff99cc;
      box-shadow: 0 0 10px #ff66b2;
      background-color: #1a1a1a;
      color: #fff;
    }

    .btn-primary {
      background-color: #ff66b2;
      border: none;
      font-weight: 600;
      box-shadow: 0 0 10px #ff66b2;
      transition: 0.3s;
    }

    .btn-primary:hover {
      background-color: #ff99cc;
      box-shadow: 0 0 20px #ff99cc;
      color: #0d0d0d;
    }

    .btn-secondary {
      background-color: #333;
      border: none;
      color: #ffb3d9;
    }

    .btn-secondary:hover {
      background-color: #444;
      box-shadow: 0 0 10px #ff66b2;
      color: #fff;
    }
  </style>
</head>
<body>
  <div class="container mt-5">
    <div class="card p-4">
      <h1 class="text-center mb-4">Agregar Nuevo Vendedor</h1>
      <form method="post" action="crear.php">
        <div class="mb-3">
          <label class="form-label">ID:</label>
          <input type="number" name="id" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Nombre del Vendedor:</label>
          <input type="text" name="vendedor" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Dirección:</label>
          <input type="text" name="direccion" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Fecha de Venta:</label>
          <input type="date" name="fechaventa" class="form-control" required>
        </div>
        <button type="submit" name="submit_form" class="btn btn-primary w-100">💾 Guardar</button>
        <a href="leer.php" class="btn btn-secondary w-100 mt-2">⬅ Volver</a>
      </form>
    </div>
  </div>
</body>
</html>
