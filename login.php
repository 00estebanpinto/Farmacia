//CODIGO REUTILIZADO
//TODO: Agregar consulta con base de datos para validar usuario y contraseña
<?php
session_start();

const user_test = "estudiante01";
const pass_test = "LabPHP2026!";
const nombre_test = "Ana Martínez";

$Username = $_POST['username'] ?? "";
$Password = $_POST['password'] ?? "";

if ($Username === user_test && $Password === pass_test) {

    session_regenerate_id(true);

    $_SESSION['username'] = $Username;
    $_SESSION['nombre'] = nombre_test;
    $_SESSION['autenticado'] = true;

    header("Location: panel.php");
    exit();

} else {

    header("Location: index.php?error=1");
    exit();
    

}
?>