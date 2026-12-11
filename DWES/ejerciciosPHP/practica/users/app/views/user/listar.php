<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listar todos los usuarios</title>
    <link rel="stylesheet" href="css/style2.css">
</head>
<body>
    <h1>Lista de usuarios</h1>
    <a href="index.php?accion=crear">Nuevo usuario</a>

    <ul>
        <?php foreach($usuarios as $u): ?>
            <li>
                <?= htmlspecialchars($u['nombre']) ?>
                (<?= htmlspecialchars($u['email']) ?>)
            </li>
        <?php endforeach; ?>
    </ul>
</body>
</html>