<?php
include 'conexion.php';

if (isset($_GET['det_id'])) {
    $sql = "SELECT * FROM vendedor WHERE id='$_GET[det_id]'";
    $con_sql = mysqli_query($conexion, $sql);
    $row = mysqli_fetch_assoc($con_sql);
}
?>

<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Detalle Vendedor</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #0d0d0d;
      color: #ffd9ec;
      font-family: 'Poppins', sans-serif;
    }

    .card {
      background-color: #1a1a1a;
      border: 2px solid #ff66b2;
      box-shadow: 0 0 20px rgba(255, 102, 178, 0.6);
      border-radius: 20px;
      max-width: 500px;
      margin: auto;
    }

    h1 {
      color: #ff80c0;
      text-shadow: 0 0 8px #ff66b2;
    }

    p {
      font-size: 1.1rem;
      color: #ffe6f2;
      background-color: #262626;
      padding: 10px;
      border-radius: 10px;
      box-shadow: inset 0 0 8px rgba(255, 102, 178, 0.3);
    }

    strong {
      color: #ffb3d9;
    }

    .btn {
      background-color: #ff66b2;
      border: none;
      font-weight: 600;
      box-shadow: 0 0 10px #ff66b2;
      color: #fff;
      border-radius: 10px;
      transition: 0.3s;
    }

    .btn:hover {
      background-color: #ff99cc;
      color: #000;
      box-shadow: 0 0 15px #ff99cc;
    }
  </style>
</head>
<body>
  <div class="container mt-5">
    <div class="card p-4 text-center">
      <h1 class="mb-4">Detalle del Vendedor</h1>
      <p><strong>ID:</strong> <?php echo $row['id']; ?></p>
      <p><strong>Nombre:</strong> <?php echo $row['vendedor']; ?></p>
      <p><strong>Dirección:</strong> <?php echo $row['direccion']; ?></p>
      <p><strong>Fecha de Venta:</strong> <?php echo $row['fechaventa']; ?></p>
      <a href="conexion_editar.php?edi_id=<?php echo $row['id']; ?>" class="btn w-100 mt-3">✏ Editar</a>
      <a href="leer.php" class="btn w-100 mt-2">⬅ Volver</a>
    </div>
  </div>
</body>
</html>
