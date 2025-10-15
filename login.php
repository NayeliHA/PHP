<?php
require 'conexionpdo.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["login"])) {

    $username = $_POST["username"];
    $password = $_POST["password"];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user["password"])) {
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["username"] = $user["username"];
        header("Location: dist/dashboard.php");
        exit;
    } else {
        echo "<script>alert('Usuario o contraseña incorrectos.');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login / Registro</title>
    <link rel="stylesheet" type="text/css" href="slide navbar style.css">
    <link rel="stylesheet" href="login.css">
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@500&display=swap" rel="stylesheet">
</head>
<body>
    <div class="main">  	
        <input type="checkbox" id="chk" aria-hidden="true">

        <!-- REGISTRO -->
        <div class="signup">
            <form action="registrar.php" method="POST">
                <label for="chk" aria-hidden="true">Registrarse</label>
                <input type="text" name="username" placeholder="Nombre de usuario" required>
                <input type="password" name="password" placeholder="Contraseña" required>
                <button type="submit">Registrar</button>
            </form>
        </div>

        <!-- LOGIN -->
        <div class="login">
            <form action="login.php" method="POST">
                <label for="chk" aria-hidden="true">Iniciar sesión</label>
                <input type="text" name="username" placeholder="Nombre de usuario" required>
                <input type="password" name="password" placeholder="Contraseña" required>
                <button type="submit" name="login">Ingresar</button>
            </form>
        </div>
    </div>
</body>
</html>
