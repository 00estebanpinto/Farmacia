<?php
$mensajes=[
    1 => "Usuario o contraseña incorrectos.",
    2 => "Por favor, completa todos los campos.",
    6 => "Ocurrió un error al iniciar sesión. Intenta de nuevo.",
];
$error = (int)($_GET['error'] ?? 0);
?>
<html>
    <head>
        <title>MediPTY-Login</title>
    </head>
    <body>
        <h1>MediPTY Login</h1>
       <?php if (isset($mensajes[$error])): ?>
        <p style="color:red;"><?= $mensajes[$error] ?></p>
    <?php endif; ?>
        <form action="/Projecto_final_web/Farmacia/Funciones/login.php" method="post">
            <label for="correo">Correo:</label>
            <input type="text" id="correo" name="correo"><br><br>
            <label for="password">Password:</label>
            <input type="password" id="password" name="password"><br><br>
            <input type="submit" value="Login">
        </form>

        <form>
            <p>¿No tienes una cuenta? Regístrate ahora.</p>
            <button><a href="/Projecto_final_web/Farmacia/crear_cuenta.php">Registrarse</a></button>
        </form>
    </body>
</html>