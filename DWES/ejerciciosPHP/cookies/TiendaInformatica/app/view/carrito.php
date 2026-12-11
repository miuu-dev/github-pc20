<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrito - Tienda Informática</title>
</head>
<body>
    <header>
        <h1>Mi Carrito</h1>
        <nav>
            <a href="index.php">Catálogo</a> |
            <a href="index.php?controller=carrito&action=index">Carrito (<?= $totalUnidades ?>)</a>
        </nav>
    </header>

    <main>
        <?php if (empty($lineas)): ?>
            <p>Tu carrito está vacío</p>
        <?php else: ?>
            <table border="1" cellpadding="8" cellspacing="0">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Precio unitario</th>
                        <th>Cantidad</th>
                        <th>Subtotal</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($lineas as $linea): ?>
                        <?php $producto = $linea['producto']; ?>
                        <tr>
                            <td><?= htmlspecialchars($producto->getNombre()) ?></td>
                            <td><?= number_format($producto->getPrecio(), 2, ',', '.') ?> €</td>
                            <td>
                                <!-- Formulario para modificar cantidad -->
                                <form method="POST" action="index.php?controller=carrito&action=actualizar">
                                    <input type="hidden" name="id" value="<?= $producto->getId() ?>">
                                    <input type="number" name="cantidad" value="<?= $linea['cantidad'] ?>" min="0" max="<?= $producto->getStock() ?>" required>
                                    <button type="submit">Actualizar</button>
                                </form>
                            </td>
                            <td><?= number_format($linea['subtotal'], 2, ',', '.') ?> €</td>
                            <td>
                                <!-- Botón Eliminar línea -->
                                <form method="POST" action="index.php?controller=carrito&action=eliminar">
                                    <input type="hidden" name="id" value="<?= $producto->getId() ?>">
                                    <button type="submit">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <p><strong>Total del carrito: <?= number_format($totalCarrito, 2, ',', '.') ?> €</strong></p>

            <!-- Botón Vaciar carrito -->
            <form method="POST" action="index.php?controller=carrito&action=vaciar">
                <button type="submit">Vaciar carrito</button>
            </form>
        <?php endif; ?>

        <p><a href="index.php">← Volver al catálogo</a></p>
    </main>
</body>
</html>