<?php
session_start();

$mensajes = [
    1 => "Completa todos los campos.",
    2 => "El correo no tiene un formato válido.",
    3 => "Las contraseñas no coinciden.",
    4 => "La contraseña debe tener al menos 8 caracteres.",
    5 => "Ese correo ya está registrado.",
    6 => "Ocurrió un error al crear la cuenta. Intenta de nuevo.",
];
$error = (int)($_GET['error'] ?? 0);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MediPTY - Registro</title>
    <link rel="stylesheet" href="/Projecto_final_web/Farmacia/assests/css/auth.css">
</head>
<body class="auth-pagina">
    <main class="auth-tarjeta">
        <div class="auth-marca">MediPTY Farmacia</div>

        <div class="auth-contenido">
            <h1>Crear cuenta</h1>

            <?php if (isset($mensajes[$error])): ?>
                <p class="alerta" role="alert"><?= $mensajes[$error] ?></p>
            <?php endif; ?>

            <form action="Funciones/registro.php" method="POST">
                <div class="campo">
                    <label for="nombre">Nombre</label>
                    <input type="text" id="nombre" name="nombre" maxlength="60" required>
                </div>

                <div class="campo">
                    <label for="apellido">Apellido</label>
                    <input type="text" id="apellido" name="apellido" maxlength="60" required>
                </div>

                <div class="campo">
                    <label for="telefono">Teléfono</label>
                    <input type="text" id="telefono" name="telefono" maxlength="15" required>
                </div>

                <div class="campo">
                    <label for="direccion">Dirección</label>
                    <input type="text" id="direccion" name="direccion" maxlength="100" required>
                </div>

                <div class="campo">
                    <label for="correo">Correo</label>
                    <input type="email" id="correo" name="correo" maxlength="120" required>
                </div>

                <div class="campo">
                    <label for="password">Contraseña</label>
                    <input type="password" id="password" name="password" minlength="8" required>
                </div>

                <div class="campo">
                    <label for="password2">Confirmar contraseña</label>
                    <input type="password" id="password2" name="password2" minlength="8" required>
                </div>

                <button type="submit" class="btn btn-primario">Registrarme</button>
            </form>

            <p>¿Ya tienes cuenta? <a href="index.php">Inicia sesión</a></p>
        </div>
    </main>
</body>
</html>