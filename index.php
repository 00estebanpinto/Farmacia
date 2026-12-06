<?php
$mensajes = [
    1 => "Correo o contraseña incorrectos.",
    2 => "Por favor, completa todos los campos.",
    6 => "Ocurrió un error al iniciar sesión. Intenta de nuevo.",
];
$error = (int)($_GET['error'] ?? 0);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MediPTY - Iniciar sesión</title>
    <link rel="stylesheet" href="/Projecto_final_web/Farmacia/assests/css/auth.css">
</head>
<body class="auth-pagina">
    <main class="auth-tarjeta">
        <div class="auth-marca">MediPTY Farmacia</div>

        <div class="auth-contenido">
            <h1>Iniciar sesión</h1>

            <?php if (isset($mensajes[$error])): ?>
                <p class="alerta" role="alert"><?= $mensajes[$error] ?></p>
            <?php endif; ?>

            <form action="/Projecto_final_web/Farmacia/Funciones/login.php" method="post">
                <div class="campo">
                    <label for="correo">Correo</label>
                    <input type="email" id="correo" name="correo"
                           autocomplete="email" required>
                </div>

                <div class="campo">
                    <label for="password">Contraseña</label>
                    <input type="password" id="password" name="password"
                           autocomplete="current-password" required>
                </div>

                <button type="submit" class="btn btn-primario">Iniciar sesión</button>
            </form>

            <div class="auth-alterno">
                <p>¿No tienes una cuenta?</p>
                <a class="btn btn-secundario"
                   href="/Projecto_final_web/Farmacia/crear_cuenta.php">Registrarse</a>
            </div>
        </div>
    </main>
</body>
</html>