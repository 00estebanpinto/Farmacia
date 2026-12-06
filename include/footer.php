<?php
// Footer común de MediPTY (la página debe haber llamado session_start() antes)
if (!defined('BASE_URL')) {
    define('BASE_URL', '/Projecto_final_web/Farmacia');
}
$autenticado = !empty($_SESSION['autenticado']);
?>
<link rel="stylesheet" href="<?= BASE_URL ?>/assests/css/footer.css">

<footer class="footer-principal">
    <div class="footer-contenido">
        <p class="footer-copy">&copy; <?= date('Y') ?> MediPTY Farmacia. Todos los derechos reservados.</p>

        <?php if ($autenticado): ?>
            <a class="footer-enlace" href="<?= BASE_URL ?>/Funciones/logout.php">Cerrar sesión</a>
        <?php endif; ?>

                <?php if (!$autenticado): ?>
                    <p> Inicia sesión para acceder a las demas funcionalidades </p>
            <a class="footer-enlace" href="<?= BASE_URL ?>/index.php">Iniciar sesión</a>
        <?php endif; ?>
    </div>
</footer>