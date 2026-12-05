<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Películas</title>

    <!-- CSS de Bootstrap -->
    <link rel="stylesheet" href="static/css/bootstrap.min.css">
</head>

<body class="bg-light">

    <!-- Barra de navegación superior -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container-fluid">

            <a class="navbar-brand" href="index.php">Cine</a>

            <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#menuCine">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menuCine">
                <ul class="navbar-nav me-auto">

                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">Home</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#">Features</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#">Pricing</a>
                    </li>

                </ul>
            </div>
        </div>
    </nav>

    <!-- Zona de trabajo principal -->
    <div class="container">
        <?php if (!empty($mensaje)): ?>
            <div class="alert alert-warning">
                <?= htmlspecialchars($mensaje) ?>
            </div>
        <?php endif; ?>

        <div class="row g-4">

            <!-- Columna izquierda: formulario -->
            <div class="col-md-4">

                <div class="card shadow-sm">
                    <div class="card-body">

                        <h2 class="h4 mb-3">
                            <?= $editando ? 'Editar película' : 'Añadir película' ?>
                        </h2>

                        <form action="index.php" method="POST" enctype="multipart/form-data">

                            <?php if ($editando): ?>

                                <input type="hidden" name="id"
                                    value="<?= htmlspecialchars($editando['id']) ?>">

                                <input type="hidden" name="imagen_actual"
                                    value="<?= htmlspecialchars($editando['imagen']) ?>">

                            <?php endif; ?>

                            <div class="mb-3">

                                <label for="nombre" class="form-label">
                                    Título Película
                                </label>

                                <input
                                    type="text"
                                    class="form-control"
                                    id="nombre"
                                    name="nombre"
                                    value="<?= $editando ? htmlspecialchars($editando['nombre']) : '' ?>"
                                    required>

                            </div>

                            <div class="mb-3">

                                <label for="fichero" class="form-label">
                                    Imagen Película
                                </label>

                                <input
                                    type="file"
                                    class="form-control"
                                    id="fichero"
                                    name="fichero"
                                    accept="image/*">

                            </div>

                            <div class="d-flex gap-2">

                                <button type="submit" name="guardar" class="btn btn-primary">
                                    <?= $editando ? 'Actualizar' : 'Añadir' ?>
                                </button>

                                <?php if ($editando): ?>

                                    <a href="index.php" class="btn btn-secondary">
                                        Cancelar
                                    </a>

                                <?php endif; ?>

                            </div>

                        </form>

                    </div>
                </div>

            </div>

            <!-- Columna derecha: listado de películas -->
            <div class="col-md-8">

                <div class="card shadow-sm">

                    <div class="card-body">
                        <h2 class="h4 mb-3">Listado de películas</h2>
                    </div>

                    <div class="table-responsive">

                        <table class="table table-striped table-hover align-middle text-center">

                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Título</th>
                                    <th>Imagen</th>
                                    <th>Acción</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php if (empty($peliculas)): ?>

                                    <tr>
                                        <td colspan="4" class="text-muted py-4">
                                            No hay películas registradas todavía
                                        </td>
                                    </tr>

                                <?php else: ?>

                                    <?php foreach ($peliculas as $peli): ?>
                                        <?php
                                        $valorImagen = trim((string) ($peli['imagen'] ?? ''));
                                        $rutaImagen = '';

                                        if ($valorImagen !== '') {
                                            $nombreLimpio = basename($valorImagen);
                                            $extensionActual = strtolower(pathinfo($nombreLimpio, PATHINFO_EXTENSION));
                                            $nombreSinExt = pathinfo($nombreLimpio, PATHINFO_FILENAME);
                                            $dirImgs = __DIR__ . '/../imgs/';

                                            if ($extensionActual !== '' && is_file($dirImgs . $nombreLimpio)) {
                                                $rutaImagen = 'imgs/' . $nombreLimpio;
                                            } else {
                                                foreach (['jpg', 'jpeg', 'png', 'webp', 'JPG', 'JPEG', 'PNG', 'WEBP'] as $ext) {
                                                    if (is_file($dirImgs . $nombreSinExt . '.' . $ext)) {
                                                        $rutaImagen = 'imgs/' . $nombreSinExt . '.' . $ext;
                                                        break;
                                                    }
                                                }
                                            }
                                        }
                                        ?>

                                        <tr>

                                            <td>
                                                <?= htmlspecialchars($peli['id']) ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($peli['nombre']) ?>
                                            </td>

                                            <td>
                                                <?php if ($rutaImagen !== ''): ?>
                                                    <img
                                                        src="<?= htmlspecialchars($rutaImagen) ?>"
                                                        alt="<?= htmlspecialchars($peli['nombre']) ?>"
                                                        style="width: 100px; height: auto;"
                                                        class="img-thumbnail">
                                                <?php else: ?>
                                                    <span class="text-muted">Sin imagen</span>
                                                <?php endif; ?>
                                            </td>

                                            <td>

                                                <a href="index.php?editar=<?= urlencode($peli['id']) ?>"
                                                    class="btn btn-primary">
                                                    ✏️
                                                </a>

                                                <a href="index.php?eliminar=<?= urlencode($peli['id']) ?>"
                                                    class="btn btn-danger"
                                                    onclick="return confirm('¿Seguro que quiere borrar esta película?')">
                                                    🗑️
                                                </a>

                                            </td>

                                        </tr>

                                    <?php endforeach; ?>

                                <?php endif; ?>

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- JavaScript de Bootstrap -->
    <script src="static/js/bootstrap.bundle.min.js"></script>

</body>
</html>