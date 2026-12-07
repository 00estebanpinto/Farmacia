<?php
// Guarda la preferencia de tema (claro u oscuro) en una cookie
// y devuelve al usuario a la página donde estaba.
// No necesita sesión: también lo pueden usar los visitantes.

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../home.php');
    exit();
}

// Solo se aceptan dos valores; cualquier otra cosa se trata como "claro"
$tema = $_POST['tema'] ?? '';
if ($tema !== 'claro' && $tema !== 'oscuro') {
    $tema = 'claro';
}

setcookie('tema', $tema, [
    'expires'  => time() + (7 * 24 * 60 * 60),   // 7 días
    'path'     => '/',                            // válida en todo el sitio
    'samesite' => 'Lax',
]);

// Volver a la página de origen. Solo se aceptan rutas locales (que empiecen
// con una sola "/"), para que nadie pueda usar este archivo para redirigir a otro sitio.
$volver = $_POST['volver'] ?? '';
if (!preg_match('#^/[^/\\\\]#', $volver)) {
    $volver = '../home.php';
}

header('Location: ' . $volver);
exit();
