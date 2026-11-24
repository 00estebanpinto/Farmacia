<?php
session_start();
require_once "conexion.php";

// Solo aceptar envíos del formulario
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit();
}

$username = trim($_POST['username'] ?? "");
$password = $_POST['password'] ?? "";

if ($username === "" || $password === "") {
    header("Location: index.php?error=1");
    exit();
}

// Buscar al usuario (consulta preparada)
$sql  = "SELECT id_usuario, username, password_hash, rol
         FROM usuarios
         WHERE username = ?
         LIMIT 1";
$stmt = mysqli_prepare($conexion, $sql);

if ($stmt === false) {
    exit("Error al preparar la consulta");
}

mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$resultado = mysqli_stmt_get_result($stmt);
$usuario   = mysqli_fetch_assoc($resultado);
mysqli_stmt_close($stmt);

// Verificar que exista y que la contraseña coincida con el hash
if ($usuario && password_verify($password, $usuario['password_hash'])) {

    session_regenerate_id(true);

    $_SESSION['id_usuario']  = $usuario['id_usuario'];
    $_SESSION['username']    = $usuario['username'];
    $_SESSION['rol']         = $usuario['rol'];
    $_SESSION['autenticado'] = true;

    if ($usuario['rol'] === 'Admin') {
        header("Location: admin/index.php");
    } else {
        header("Location: home.php");
    }
    exit();

} else {
    header("Location: index.php?error=1");
    exit();
}