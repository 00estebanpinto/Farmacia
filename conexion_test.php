<?php

require_once "conexion.php";


echo "Conexión exitosa, yipi";

$sql = "SELECT * FROM usuarios";
$resultado = mysqli_query($conexion, $sql);

?>
<html>

<body>
    
    <h1>Usuarios</h1>
    <table border="1">
        <tr>
            <th>ID</th><th>Username</th><th>Password</th><th>Rol</th>
        </tr>
        <?php while ($fila = mysqli_fetch_assoc($resultado)): ?>
        <tr>
            <td><?= (int)$fila["id_usuario"] ?></td>
            <td><?= htmlspecialchars($fila["username"], ENT_QUOTES, "UTF-8") ?></td>
            <td><?= htmlspecialchars($fila["password"], ENT_QUOTES, "UTF-8") ?></td>
            <td><?= htmlspecialchars($fila["rol"], ENT_QUOTES, "UTF-8") ?></td>
        </tr>
        <?php endwhile; ?>
    </table>

    <?php mysqli_free_result($resultado); ?>
</html>
