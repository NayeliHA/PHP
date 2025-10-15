<?php
include 'conexion.php';

if (isset($_GET['edi_id'])) {
    $id = $_GET['edi_id'];
    $sql = "SELECT * FROM vendedor WHERE id='$id'";
    $resultado = mysqli_query($conexion, $sql);
    $row = mysqli_fetch_assoc($resultado);
}
?>

<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Editar Vendedor</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #0d0d0d;
      color: #ffe6f2;
      font-family: 'Poppins', sans-serif;
    }

    .card {
      background-color: #1a1a1a;
      border: 2px solid #ff66b2;
      box-shadow: 0 0 20px rgba(255, 102, 178, 0.6);
      border-radius: 20px;
      max-width: 550px;
      margin: auto;
    }

    h1 {
      color: #ff80c0;
      text-shadow: 0 0 8px #ff66b2;
    }

    label {
      color: #ffb3d9;
      font-weight: 600;
    }

    input.form-control {
      background-color: #262626;
      color: #ffe6f2;
      border: 1px solid #ff66b2;
      border-radius: 10px;
      box-shadow: inset 0 0 8px rgba(255, 102, 178, 0.3);
    }

    input.form-control:focus {
      border-color: #ff99cc;
      box-shadow: 0 0 8px #ff99cc;
      background-color: #333;
    }

    .btn-primary {
      background-color: #ff66b2;
      border: none;
      font-weight: 600;
      box-shadow: 0 0 10px #ff66b2;
      color: #fff;
      border-radius: 10px;
      transition: 0.3s;
    }

    .btn-primary:hover {
      background-color: #ff99cc;
      color: #000;
      box-shadow: 0 0 15px #ff99cc;
    }

    .btn-secondary {
      background-color: #333;
      border: 1px solid #ff66b2;
      color: #ffe6f2;
      border-radius: 10px;
      font-weight: 500;
      transition: 0.3s;
    }

    .btn-secondary:hover {
      background-color: #ff66b2;
      color: #000;
      box-shadow: 0 0 10px #ff99cc;
    }
  </style>
</head>
<body>
  <div class="container mt-5">
    <div class="card p-4">
      <h1 class="text-center mb-4">Editar Vendedor</h1>
      <form method="post" action="actualizar.php">
        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

        <div class="mb-3">
          <label>Nombre:</label>
          <input type="text" name="nombre" class="form-control" value="<?php echo $row['vendedor']; ?>" required>
        </div>
        <div class="mb-3">
          <label>Dirección:</label>
          <input type="text" name="direccion" class="form-control" value="<?php echo $row['direccion']; ?>" required>
        </div>
        <div class="mb-3">
          <label>Fecha Venta:</label>
          <input type="date" name="fecha" class="form-control" value="<?php echo $row['fechaventa']; ?>" required>
        </div>

        <button type="submit" class="btn btn-primary w-100 mt-2">💾 Actualizar</button>
        <a href="leer.php" class="btn btn-secondary w-100 mt-3">⬅ Volver</a>
      </form>
    </div>
  </div>
</body>
</html>
