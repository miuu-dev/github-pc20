<?php
declare(strict_types=1);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Iniciar sesión</title>
</head>
<body>
    <header>
        <h1>Incidencias TIC</h1>
        <nav>
            <a href="index.php?accion=login">Iniciar sesión</a>
            <a href="index.php?accion=register">Crear cuenta</a>
        </nav>
        <hr>
    </header>

    <main>
        <h2>Iniciar sesión</h2>

        <?php if ($error !== ''): ?>
            <p><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form action="index.php?accion=login" method="POST">
            <p>
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required>
            </p>

            <p>
                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password" required>
            </p>

            <p>
                <label>
                    <input type="checkbox" name="recordar" value="1" <?= $recordar ? 'checked' : ''?>>
                    Recordar mi email
                </label>
            </p>

            <p>
                <button type="submit">Entrar</button>
            </p>
        </form>
    </main>

    <footer>
        <hr>
        <p>Incidencias TIC · 2026</p>
    </footer>
</body>
</html>