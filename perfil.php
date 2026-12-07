<?php
session_start();

if (!isset($_SESSION['autenticado']) || $_SESSION['autenticado'] !== true) {
    header('Location: index.php');
    exit();
}

// Devuelve el dato de la sesión ya escapado, o "No registrado" si está vacío
// (teléfono y dirección pueden ser NULL en la base de datos)
function dato(string $clave): string
{
    $valor = trim((string)($_SESSION[$clave] ?? ''));
    if ($valor === '') {
        return '<span class="vacio">No registrado</span>';
    }
    return htmlspecialchars($valor, ENT_QUOTES, 'UTF-8');
}

// Iniciales para el círculo del avatar
$iniciales = mb_strtoupper(
    mb_substr($_SESSION['nombre'] ?? '', 0, 1) . mb_substr($_SESSION['apellido'] ?? '', 0, 1)
);
if ($iniciales === '') {
    $iniciales = '?';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MediPTY - Mi perfil</title>
    <link rel="stylesheet" href="/Projecto_final_web/Farmacia/assests/css/perfil.css">
</head>
<body class="perfil-pagina">

    <?php include __DIR__ . "/include/header.php"; ?>

    <main class="perfil-contenido">
        <section class="perfil-tarjeta">
            <div class="perfil-cabecera">
                <div class="perfil-avatar" aria-hidden="true"><?= htmlspecialchars($iniciales, ENT_QUOTES, 'UTF-8') ?></div>
                <h1>Mi perfil</h1>
            </div>

            <dl class="perfil-datos">
                <div class="dato"><dt>Nombre</dt><dd><?= dato('nombre') ?></dd></div>
                <div class="dato"><dt>Apellido</dt><dd><?= dato('apellido') ?></dd></div>
                <div class="dato"><dt>Teléfono</dt><dd><?= dato('telefono') ?></dd></div>
                <div class="dato"><dt>Dirección</dt><dd><?= dato('direccion') ?></dd></div>
                <div class="dato"><dt>Correo</dt><dd><?= dato('correo') ?></dd></div>
            </dl>

            <a class="btn-volver" href="catalogo.php">Volver al catálogo</a>
            <div class="perfil-reset">
              <p>Si restableces el tema, el sitio vuelve al modo claro.</p>
        <form method="post" action="Funciones/borrar_tema.php">
        <button type="submit" class="btn-reset">Restablecer tema</button>
    </form>
</div>
        </section>
    </main>

    <?php include __DIR__ . "/include/footer.php"; ?>

</body>
</html>
