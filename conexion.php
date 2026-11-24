<?php
mysqli_report(MYSQLI_REPORT_OFF);

$servidor   = "localhost";
$usuario    = "root";
$contrasena = "";
$baseDatos  = "medipty";



$conexion = mysqli_connect($servidor, $usuario, $contrasena, $baseDatos);

if ($conexion === false) {
    exit("No se pudo conectar a MySQL");
}

mysqli_set_charset($conexion, "utf8mb4");
?>