<?php

$conexion = new mysqli("localhost", "nayeli", "nayeli123", "bd-ventas2");


if ($conexion->connect_error) {

    die("Conexión fallida: " . $conexion->connect_error);

}


?>