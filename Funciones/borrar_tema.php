<?php
// Borra la cookie del tema (el sitio vuelve al modo claro).
// Se usa desde el botón al final de la página de perfil.
session_start();

if (!isset($_SESSION['autenticado']) || $_SESSION['autenticado'] !== true
    || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit();
}

// Para borrar una cookie hay que usar el mismo path con el que se creó
// y una fecha de expiración en el pasado.
setcookie('tema', '', [
    'expires'  => time() - 3600,
    'path'     => '/',
    'samesite' => 'Lax',
]);

header('Location: ../perfil.php');
exit();
