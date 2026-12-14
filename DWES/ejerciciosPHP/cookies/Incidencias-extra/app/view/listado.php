<?php declare(strict_types=1); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Incidencias</title>
</head>
<body>
    <header>
        <h1>Incidencias TIC</h1>
        <nav>
            Hola, <?= htmlspecialchars($nombre) ?> |
            <a href="index.php?accion=logout">Cerrar sesión</a>
        </nav>
        <hr>
    </header>

    <main>
        <h2>Listado de incidencias</h2>
        <?php if (count($incidencias) === 0): ?>
            <p>No tienes incidencias registradas.</p>
        <?php else: ?>
            <table border="1" cellpadding="6">
                <thead>
                    <tr>
                        <th>Título</th>
                        <th>Aula</th>
                        <th>Prioridad</th>
                        <th>Estado</th>
                        <th>Fecha</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($incidencias as $inc): ?>
                        <tr>
                            <td><?= htmlspecialchars((string) $inc['titulo']) ?></td>
                            <td><?= htmlspecialchars((string) $inc['aula']) ?></td>
                            <td><?= htmlspecialchars((string) $inc['prioridad']) ?></td>
                            <td><?= htmlspecialchars((string) $inc['estado']) ?></td>
                            <td><?= htmlspecialchars((string) $inc['fecha_creacion']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </main>
</body>
</html>