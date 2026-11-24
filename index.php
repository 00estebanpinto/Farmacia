<html>
    <head>
        <title>MediPTY-Login</title>
    </head>
    <body>
        <h1>MediPTY Login</h1>
        <form action="login.php" method="post">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username"><br><br>
            <label for="password">Password:</label>
            <input type="password" id="password" name="password"><br><br>
            <input type="submit" value="Login">
        </form>
        <?php
        include "include/footer.php";
        ?>
    </body>
</html>