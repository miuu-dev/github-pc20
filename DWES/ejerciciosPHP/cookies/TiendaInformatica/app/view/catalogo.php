
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo - Tienda Informática</title>
</head>
<body>
    <header>
        <h1>Catálogo de Productos</h1>
        <nav>
            <a href="index.php?controller=carrito&action=index">Ver carrito</a>
        </nav>
    </header>

    <main>
        <!-- Filtro por categoría (GET) -->
        <form method="GET" action="index.php">
            <label for="categoria">Filtrar por categoría:</label>
            <select name="categoria" id="categoria">
                <option value="" <?= $categoria === '' ? 'selected' : '' ?>>Todas</option>
                <?php foreach (Producto::CATEGORIAS as $cat): ?>
                    <option value="<?= htmlspecialchars($cat) ?>" <?= $categoria === $cat ? 'selected' : '' ?>>
                        <?= htmlspecialchars(ucfirst($cat)) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button type="submit">Filtrar</button>
        </form>

        <hr>

        <!-- Tabla de productos -->
        <?php if (empty($productos)): ?>
            <p>No hay productos disponibles en esta categoría.</p>
        <?php else: ?>
            <table border="1" cellpadding="8" cellspacing="0">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Categoría</th>
                        <th>Precio</th>
                        <th>Stock</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($productos as $producto): ?>
                        <tr>
                            <td><?= htmlspecialchars($producto->getNombre()) ?></td>
                            <td><?= htmlspecialchars(ucfirst($producto->getCategoria())) ?></td>
                            <td><?= number_format($producto->getPrecio(), 2, ',', '.') ?> €</td>
                            <td><?= $producto->getStock() ?></td>
                            <td>
                                <!-- Formulario POST para añadir al carrito -->
                                <form method="POST" action="index.php?controller=carrito&action=agregar">
                                    <input type="hidden" name="id" value="<?= $producto->getId() ?>">
                                    <button type="submit" <?= $producto->getStock() === 0 ? 'disabled' : '' ?>>
                                        <?= $producto->getStock() === 0 ? 'Sin stock' : 'Añadir al carrito' ?>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </main>
</body>
</html>