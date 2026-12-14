<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title><?= e(APP_NOMBRE) ?></title></head>
<body>
<header>
    <h1><?= e(APP_NOMBRE) ?></h1>
    <nav>
        <?php if (isset($_SESSION['usuario_id'])): ?>
            Sesión de <strong><?= e($_SESSION['usuario_nombre']) ?></strong> |
            <a href="index.php?action=listar">Mis incidencias</a> |
            <a href="index.php?action=logout">Cerrar sesión</a>
        <?php else: ?>
            <a href="index.php?action=login">Iniciar sesión</a>
        <?php endif; ?>
    </nav>
</header>
<main>
<?php if (!empty($flash)): ?>
    <p class="flash"><?= e($flash) ?></p>
<?php endif; ?>