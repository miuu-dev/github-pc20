<?php

// ==========================================
// 1. CARGAR ARCHIVOS NECESARIOS
// ==========================================

require_once 'config/Database.php';
require_once 'models/Pelicula.php';


// ==========================================
// 2. CONECTAR CON LA BASE DE DATOS
// ==========================================

// Obtener la instancia Singleton
$db = Database::getInstance();

// Obtener la conexión PDO
$conexion = $db->getConexion();

// Crear el objeto Pelicula
$pelicula = new Pelicula($conexion);


// Variables iniciales
$editando = false;
$mensaje = '';


// ==========================================
// 3. AÑADIR O ACTUALIZAR PELÍCULAS
// ==========================================

if (isset($_POST['guardar'])) {

    $nombre = trim($_POST['nombre'] ?? '');

    if ($nombre === '') {
        $mensaje = 'El título de la película es obligatorio.';
    } else {

        $id = !empty($_POST['id']) ? (int) $_POST['id'] : null;

        // Si estamos editando, recuperamos la película actual
        $peliculaActual = $id ? $pelicula->getById($id) : false;

        if ($id && !$peliculaActual) {
            $mensaje = 'La película que intentas editar no existe.';
        } else {

            // Conservar el nombre base anterior al editar (si no se sube archivo nuevo)
            $imagenBaseActual = $peliculaActual ? trim((string) ($peliculaActual['imagen'] ?? '')) : '';
            $imagenBase = $imagenBaseActual;
            $seSubioNuevaImagen = false;
            $rutaNuevaGuardada = null;

            // Comprobar si se ha subido una imagen
            if (
                isset($_FILES['fichero']) &&
                $_FILES['fichero']['error'] !== UPLOAD_ERR_NO_FILE
            ) {

                if ($_FILES['fichero']['error'] !== UPLOAD_ERR_OK) {
                    $mensaje = 'Error al subir la imagen.';
                } else {

                    // Comprobar el tipo real de archivo
                    $finfo = new finfo(FILEINFO_MIME_TYPE);
                    $tipo = $finfo->file($_FILES['fichero']['tmp_name']);

                    $extensiones = [
                        'image/jpeg' => 'jpg',
                        'image/png'  => 'png',
                        'image/webp' => 'webp',
                    ];

                    if (!isset($extensiones[$tipo])) {
                        $mensaje = 'Formato de imagen no permitido.';
                    } else {

                        $directorio = __DIR__ . '/imgs/';

                        // Crear la carpeta si no existe
                        if (!is_dir($directorio) && !mkdir($directorio, 0775, true)) {
                            $mensaje = 'No se pudo crear la carpeta imgs/.';
                        } else {

                            // Limpiar nombre original y evitar colisiones en disco
                            $nombreOriginal = pathinfo($_FILES['fichero']['name'], PATHINFO_FILENAME);
                            $nombreLimpio = preg_replace('/[^a-zA-Z0-9_-]/', '_', $nombreOriginal);
                            $nombreLimpio = trim((string) $nombreLimpio, '_');

                            if ($nombreLimpio === '') {
                                $nombreLimpio = 'imagen';
                            }

                            $ext = $extensiones[$tipo];
                            $baseCandidata = $nombreLimpio;
                            $nuevoNombreConExt = $baseCandidata . '.' . $ext;
                            $rutaDestino = $directorio . $nuevoNombreConExt;

                            // Si ya existe un archivo con ese nombre en imgs/, añade sufijo _1, _2...
                            $contador = 1;
                            while (file_exists($rutaDestino)) {
                                $baseCandidata = $nombreLimpio . '_' . $contador;
                                $nuevoNombreConExt = $baseCandidata . '.' . $ext;
                                $rutaDestino = $directorio . $nuevoNombreConExt;
                                $contador++;
                            }

                            if (move_uploaded_file($_FILES['fichero']['tmp_name'], $rutaDestino)) {
                                $imagenBase = $baseCandidata; // Sin extensión para la BD
                                $seSubioNuevaImagen = true;
                                $rutaNuevaGuardada = $rutaDestino;
                            } else {
                                $mensaje = 'No se pudo guardar la imagen.';
                            }
                        }
                    }
                }
            }

            // Guardar los cambios si no hay errores
            if ($mensaje === '') {

                if ($id) {

                    // Actualizar película guardando solo el nombre sin extensión
                    $actualizado = $pelicula->update($id, $nombre, $imagenBase);

                    if ($actualizado) {
                        // Eliminar archivos anteriores si se sustituyó por una imagen nueva
                        if (
                            $seSubioNuevaImagen &&
                            $imagenBaseActual !== '' &&
                            $imagenBaseActual !== $imagenBase
                        ) {
                            $patronAnterior = __DIR__ . '/imgs/' . basename($imagenBaseActual) . '.*';
                            foreach (glob($patronAnterior) as $archivoAnterior) {
                                if (is_file($archivoAnterior)) {
                                    unlink($archivoAnterior);
                                }
                            }
                        }

                        header('Location: index.php');
                        exit;
                    } else {
                        if ($rutaNuevaGuardada !== null && is_file($rutaNuevaGuardada)) {
                            unlink($rutaNuevaGuardada);
                        }
                        $mensaje = 'No se pudo actualizar la película.';
                    }

                } else {

                    // Añadir película guardando solo el nombre sin extensión
                    $creado = $pelicula->create($nombre, $imagenBase);

                    if ($creado) {
                        header('Location: index.php');
                        exit;
                    } else {
                        if ($rutaNuevaGuardada !== null && is_file($rutaNuevaGuardada)) {
                            unlink($rutaNuevaGuardada);
                        }
                        $mensaje = 'No se pudo guardar la película.';
                    }
                }
            }
        }
    }
}


// ==========================================
// 4. ELIMINAR PELÍCULAS
// ==========================================

if (isset($_GET['eliminar'])) {

    $id = (int) $_GET['eliminar'];

    $peliculaActual = $pelicula->getById($id);

    if ($peliculaActual) {

        $eliminado = $pelicula->delete($id);

        if ($eliminado && !empty($peliculaActual['imagen'])) {
            $baseBorrar = basename((string) $peliculaActual['imagen']);
            $patronBorrar = __DIR__ . '/imgs/' . $baseBorrar . '.*';

            foreach (glob($patronBorrar) as $archivoImagen) {
                if (is_file($archivoImagen)) {
                    unlink($archivoImagen);
                }
            }
        }
    }

    header('Location: index.php');
    exit;
}


// ==========================================
// 5. EDITAR PELÍCULAS
// ==========================================

if (isset($_GET['editar'])) {

    $id = (int) $_GET['editar'];

    // Recuperar película por ID
    $editando = $pelicula->getById($id);

    if (!$editando) {
        header('Location: index.php');
        exit;
    }
}


// ==========================================
// 6. OBTENER TODAS LAS PELÍCULAS
// ==========================================

$peliculas = $pelicula->getAll();


// ==========================================
// 7. CARGAR LA VISTA
// ==========================================

require_once 'views/peliculas.php';