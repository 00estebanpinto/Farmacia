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
</head>
<body>
    <h1>Crear cuenta</h1>

    <?php if (isset($mensajes[$error])): ?>
        <p style="color:red;"><?= $mensajes[$error] ?></p>
    <?php endif; ?>

    <form action="Funciones/registro.php" method="POST">
        <label>Nombre
            <input type="text" name="nombre" maxlength="60" required>
        </label><br>
        <label>Apellido
            <input type="text" name="apellido" maxlength="60" required>
        </label><br>
        <label>Teléfono
            <input type="text" name="telefono" maxlength="15" required>
        </label><br>
        <label>Dirección
            <input type="text" name="direccion" maxlength="100" required>
        </label><br>
        <label>Correo
            <input type="email" name="correo" maxlength="120" required>
        </label><br>
        <label>Contraseña
            <input type="password" name="password" minlength="8" required>
        </label><br>
        <label>Confirmar contraseña
            <input type="password" name="password2" minlength="8" required>
        </label><br>
        <button type="submit">Registrarme</button>
    </form>

    <p>¿Ya tienes cuenta? <a href="index.php">Inicia sesión</a></p>
</body>
</html>