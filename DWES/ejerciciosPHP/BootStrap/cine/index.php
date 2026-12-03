<?php
require_once 'conexion.php';

$peliculas = [];
$editando = null; # si editamos una película, aquí guardaremos sus datos
$carpetaImgs = __DIR__ . '/imagenes';
$errores = [];

if (!is_dir($carpetaImgs)) {
    mkdir($carpetaImgs, 0775, true);
}

$extensionesPermitidas = [
    'jpg'  => 'image/jpeg',
    'jpeg' => 'image/jpeg',
    'png'  => 'image/png',
    'webp' => 'image/webp',
    'gif'  => 'image/gif',
];

/**
 * Busca el siguiente número disponible y devuelve "posterXX" (ej: poster14).
 * Revisa tanto la tabla peliculas como los archivos existentes en $carpetaImgs.
 */
function generarNombrePosterXX(PDO $pdo, string $carpetaImgs): string
{
    $maxNumero = 0;

    // 1. Revisar nombres en la tabla peliculas
    $stmt = $pdo->query("SELECT imagen FROM peliculas");
    foreach ($stmt->fetchAll(PDO::FETCH_COLUMN) as $img) {
        if (is_string($img) && preg_match('/^poster(\d+)/i', basename($img), $coincidencia)) {
            $num = (int) $coincidencia[1];
            if ($num > $maxNumero) {
                $maxNumero = $num;
            }
        }
    }

    // 2. Revisar archivos en la carpeta imagenes/
    $archivos = scandir($carpetaImgs) ?: [];
    foreach ($archivos as $archivo) {
        if ($archivo === '.' || $archivo === '..') {
            continue;
        }
        if (preg_match('/^poster(\d+)/i', pathinfo($archivo, PATHINFO_FILENAME), $coincidencia)) {
            $num = (int) $coincidencia[1];
            if ($num > $maxNumero) {
                $maxNumero = $num;
            }
        }
    }

    $siguiente = $maxNumero + 1;
    $parteNumerica = $siguiente < 100
        ? str_pad((string) $siguiente, 2, '0', STR_PAD_LEFT)
        : (string) $siguiente;

    return 'poster' . $parteNumerica;
}

/**
 * Procesa un archivo subido en $_FILES['fichero'] y lo guarda como "posterXX.<ext>".
 * Devuelve el nombre "posterXX" (o "posterXX.<ext>" si la extensión no es .jpeg).
 */
function subirPoster(
    array $archivo,
    string $carpetaDestino,
    array $extensionesPermitidas,
    array &$errores,
    PDO $pdo
): ?string {
    if ($archivo['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($archivo['error'] !== UPLOAD_ERR_OK) {
        $errores[] = 'Error al subir el archivo de imagen (código ' . $archivo['error'] . ').';
        return null;
    }

    $ext = strtolower(pathinfo($archivo['name'], PATHINFO_EXTENSION));
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeReal = $finfo ? finfo_file($finfo, $archivo['tmp_name']) : false;
    if ($finfo) {
        finfo_close($finfo);
    }

    if (!isset($extensionesPermitidas[$ext]) || $mimeReal !== $extensionesPermitidas[$ext]) {
        $errores[] = 'Formato de imagen no permitido. Usa JPG, JPEG, PNG, WEBP o GIF.';
        return null;
    }

    $basePoster = generarNombrePosterXX($pdo, $carpetaDestino);
    $nombreArchivoDisco = $basePoster . '.' . $ext;
    $rutaDestino = rtrim($carpetaDestino, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $nombreArchivoDisco;

    if (!move_uploaded_file($archivo['tmp_name'], $rutaDestino)) {
        $errores[] = 'No se pudo mover la imagen a la carpeta de destino.';
        return null;
    }

    // Si es jpg/jpeg, guardamos "posterXX" en BD (igual que poster04, poster13...);
    // si es png/webp/gif, guardamos "posterXX.ext" para no perder la extensión.
    return in_array($ext, ['jpg', 'jpeg'], true) ? $basePoster : $nombreArchivoDisco;
}

/**
 * Elimina un archivo de imagen dentro de $carpetaImgs de forma segura.
 */
function eliminarArchivoPoster(?string $nombreImagen, string $carpetaImgs): void
{
    if (!$nombreImagen) {
        return;
    }

    $base = basename($nombreImagen);
    $candidatos = [
        $base,
        $base . '.jpeg',
        $base . '.jpg',
        $base . '.png',
        $base . '.webp',
        $base . '.gif',
    ];

    foreach ($candidatos as $archivo) {
        $ruta = rtrim($carpetaImgs, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $archivo;
        if (is_file($ruta)) {
            @unlink($ruta);
        }
    }
}

/**
 * Resuelve la ruta pública relativa (imagenes/...) para mostrar en <img>.
 */
function resolverRutaImagen(?string $nombreImagen, string $carpetaImgs): string
{
    if (!$nombreImagen) {
        return '';
    }

    $base = basename($nombreImagen);

    if (is_file($carpetaImgs . DIRECTORY_SEPARATOR . $base)) {
        return 'imagenes/' . rawurlencode($base);
    }

    foreach (['.jpeg', '.jpg', '.png', '.webp', '.gif'] as $ext) {
        if (is_file($carpetaImgs . DIRECTORY_SEPARATOR . $base . $ext)) {
            return 'imagenes/' . rawurlencode($base . $ext);
        }
    }

    $tieneExtension = (bool) preg_match('/\.(jpe?g|png|webp|gif)$/i', $base);
    return 'imagenes/' . rawurlencode($tieneExtension ? $base : $base . '.jpeg');
}

// ELIMINAR película
if (isset($_GET['eliminar']) && is_numeric($_GET['eliminar'])) {
    $idEliminar = (int) $_GET['eliminar'];

    $stmt = $pdo->prepare("SELECT imagen FROM peliculas WHERE id = :id");
    $stmt->execute([':id' => $idEliminar]);
    $fila = $stmt->fetch();

    if ($fila) {
        $stmtDelete = $pdo->prepare("DELETE FROM peliculas WHERE id = :id");
        $stmtDelete->execute([':id' => $idEliminar]);
        eliminarArchivoPoster($fila['imagen'] ?? null, $carpetaImgs);
    }

    header('Location: index.php');
    exit;
}

// CARGAR película para EDITAR
if (isset($_GET['editar']) && is_numeric($_GET['editar'])) {
    $idEditar = (int) $_GET['editar'];
    $stmt = $pdo->prepare("SELECT id, nombre, imagen FROM peliculas WHERE id = :id");
    $stmt->execute([':id' => $idEditar]);
    $editando = $stmt->fetch() ?: null;
}

// INSERTAR o ACTUALIZAR película
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['guardar'])) {
    $nombre = trim($_POST['nombre'] ?? '');
    $id = !empty($_POST['id']) ? (int) $_POST['id'] : null;
    $imagenActual = !empty($_POST['imagen_actual']) ? $_POST['imagen_actual'] : null;
    $imagenNombre = $imagenActual;

    if ($nombre === '') {
        $errores[] = 'El título de la película es obligatorio.';
    }

    $hayFichero = isset($_FILES['fichero']) && $_FILES['fichero']['error'] !== UPLOAD_ERR_NO_FILE;

    if ($hayFichero) {
        $nuevaImagen = subirPoster($_FILES['fichero'], $carpetaImgs, $extensionesPermitidas, $errores, $pdo);
        if ($nuevaImagen !== null) {
            $imagenNombre = $nuevaImagen;
        }
    } elseif (!$id) {
        $errores[] = 'Debes seleccionar una imagen para el póster.';
    }

    if (empty($errores)) {
        if ($id) {
            $stmt = $pdo->prepare("UPDATE peliculas SET nombre = :nombre, imagen = :imagen WHERE id = :id");
            $stmt->execute([
                ':nombre' => $nombre,
                ':imagen' => $imagenNombre,
                ':id'     => $id,
            ]);

            if ($hayFichero && $imagenActual && $imagenActual !== $imagenNombre) {
                eliminarArchivoPoster($imagenActual, $carpetaImgs);
            }
        } else {
            $stmt = $pdo->prepare("INSERT INTO peliculas (nombre, imagen) VALUES (:nombre, :imagen)");
            $stmt->execute([
                ':nombre' => $nombre,
                ':imagen' => $imagenNombre,
            ]);
        }

        header('Location: index.php');
        exit;
    }

    if ($id) {
        $editando = [
            'id'     => $id,
            'nombre' => $nombre,
            'imagen' => $imagenActual,
        ];
    }
}

$stmt = $pdo->query("SELECT id, nombre, imagen FROM peliculas ORDER BY id DESC");
$peliculas = $stmt->fetchAll();
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Películas</title>
    <!-- css de bootstrap -->
    <link rel="stylesheet" href="static/css/bootstrap.min.css">
</head>

<body class="bg-light">
    <!-- barra de navegación superior -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">Navbar</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuCine">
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
                    <li class="nav-item">
                        <a class="nav-link" href="#" aria-disabled>Disabled</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- zona de trabajo principal  -->
    <div class="container">
        <div class="row g-4">

            <!-- columna izquierda: 4 columnas -->
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h2 class="h4 mb-3">
                            <?= $editando ? 'Editar película' : 'Añadir película' ?>
                        </h2>

                        <form action="index.php" method="POST" enctype="multipart/form-data">
                            <?php if ($editando): ?>
                                <input type="hidden" name="id" value="<?= htmlspecialchars($editando['id']) ?>">
                                <input type="hidden" name="imagen_actual" value="<?= htmlspecialchars($editando['imagen']) ?>">
                            <?php endif; ?>

                            <div class="mb-3">
                                <label for="nombre" class="form-label">Título Película</label>
                                <input
                                    type="text"
                                    class="form-control"
                                    id="nombre"
                                    name="nombre"
                                    value="<?= $editando ? htmlspecialchars($editando['nombre']) : '' ?>"
                                    required>
                            </div>

                            <div class="mb-3">
                                <label for="fichero" class="form-label">Imagen Película</label>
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
                                    <a href="index.php" class="btn btn-secondary">Cancelar</a>
                                <?php endif; ?>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- columna derecha: 8 columnas -->
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h2 class="h4 mb-3">Listado de películas</h2>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle text-center">
                            <thead class="table-light">
                                <tr>
                                    <td>#</td>
                                    <td>Título</td>
                                    <td>Imagen</td>
                                    <td>Acción</td>
                                </tr>
                            </thead>

                            <tbody>
                                <?php if(empty($peliculas)): ?>
                                    <tr>
                                        <td colspan="4" class="text-muted py-4">No hay películas registradas todavía</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($peliculas as $peli): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($peli['id']) ?></td>
                                            <td><?= htmlspecialchars($peli['nombre']) ?></td>
                                            <td>
                                                <img src="imagenes/<?= $peli['imagen'] ?>.jpeg" alt="<?= htmlspecialchars($peli['nombre']) ?>" style="width: 100px; height: auto;" class="img-thumbnail">
                                            </td>
                                            <td>    
                                                <a href="index.php?editar=<?= urlencode($peli['id']) ?> " class="btn btn-primary" >✏️</a>
                                                <a href="index.php?eliminar=<?= urlencode($peli['id']) ?> " class="btn btn-danger" onclick="return confirm('¿Seguro que quiere borrar esta película?')">🗑️</a>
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
    <script src="static/js/bootstrap.min.js"></script>
</body>

</html>