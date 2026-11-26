<html>
    <head>
        <title>MediPTY-Login</title>
    </head>
    <body>
        <h1>MediPTY Login</h1>
        <?php if (isset($_GET['error'])): ?>
            <p style="color: red;">Usuario o contraseña incorrectos.</p>
        <?php endif; ?>
        <form action="/Projecto_final_web/Farmacia/Funciones/login.php" method="post">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username"><br><br>
            <label for="password">Password:</label>
            <input type="password" id="password" name="password"><br><br>
            <input type="submit" value="Login">
        </form>

        <form>
            <p>¿No tienes una cuenta? Regístrate ahora.</p>
            <button><a href="/Projecto_final_web/Farmacia/Funciones/registro.php">Registrarse</a></button>
        </form>
    </body>
</html>