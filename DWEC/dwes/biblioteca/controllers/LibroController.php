<?php
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Usuario.php';
require_once __DIR__ . '/../models/Libro.php';

class LibroController {
    # propiedad privada que almacena la instancia del modelo Usuario para acceder a la bdd
    private Usuario $usuarioModel;
    # propiedad privada que almacena la instancia del modelo Libro para acceder a la bdd
    private Libro $libroModel;

    /**
     * constructor del controlador
     * recibe la conexión PDO desde el enrutador (index.php) e instancia el modelo Libro
     * para que todos los métodos de este controlador puedan realizar consultas
     * @param PDO $conn conexión activa a la bdd
     */
    public function __construct(PDO $conn) {
        $this->libroModel = new Libro($conn);
        $this->usuarioModel = new Usuario($conn); # se usará por el método transferir
    }

    public function crear() {
        # array para acumular los errores de validación
        $errores = [];

        # valores permitidos según el ENUM de la tabla libros de database.sql
        $generosValidos = ['Ficción', 'No Ficción', 'Ciencia', 'Historia', 'Biografía', 'Otro'];

        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $titulo = trim($_POST['titulo'] ?? '');
            $autor = trim($_POST['autor'] ?? '');
            $genero = trim($_POST['genero'] ?? '');
            $anio = trim($_POST['anio'] ?? '');
            $leido = isset($_POST['leido']) ? 1 : 0;

            # validamos
            if (empty($titulo)) {
                $errores[] = 'El campo título no puede estar vacío';
            }

            if (empty($autor)) {
                $errores[] = 'El campo autor no puede estar vacío';
            }

            if (!in_array($genero, $generosValidos)) {
                $errores[] = 'El género elegido no es correcto';
            }

            # no es obligatorio, pero si se pone estas son las condiciones -> tiene que ser numérico, mayor que 0 y ser menor que el año actual
            if ($anio !== '' && (!is_numeric($anio) || (int)$anio < 0 ||(int)$anio > (int)date('Y'))) {
                $errores[] = 'El año de publicación no es válido';
            }

            # si el array errores[] se cumple, se rellenan las propiedades del modelo y se mete a la bbdd
            if (empty($errores)) {
                $this->libroModel->titulo = $titulo;
                $this->libroModel->autor = $autor;
                $this->libroModel->genero = $genero;
                $this->libroModel->anio = $anio;
                $this->libroModel->leido = $leido;

                if ($this->libroModel->crear()) {
                    header("Location: index.php?action=listar");
                    exit;
                } else {
                    $errores[] = 'Error al guardar el libro en la base de datos'; 
                }
            }
        }

        # FALTA LA VISTA
    }

    /**
     * listar todos los libros
     * @return void
     */
    public function listar() {
        # obtenemos el id del usuario logueado desde la sesión
        $uid = (int)$_SESSION['usuario_id'];

        $libros = $this->libroModel->listar($uid);

        # FALTA AL VISTA
    }

    /**
     * edita los libros de un libro que pertenece al usuario logueado
     * por GET busca el libro para precarga el formulario; por POST valida y luego hace el UPDATE
     * @return void
     */
    public function editar() {
        # obtenemos el id del usuario logueado
        $uid = (int)$_SESSION['usuario_id'];

        # recogemos el id del libro a editar
        $id = isset($_GET['id']);

        $libro = $this->libroModel->buscarPorId($id, $uid);

        // Si el libro no existe o es de otro usuario, redirigimos al listado
        if (!$libro) {
            header("Location: index.php?action=listar");
            exit;
        }

        # array para acumular los errores de validación
        $errores = [];

        # valores permitidos según el ENUM de la tabla libros de database.sql
        $generosValidos = ['Ficción', 'No Ficción', 'Ciencia', 'Historia', 'Biografía', 'Otro'];

        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $titulo = trim($_POST['titulo'] ?? '');
            $autor = trim($_POST['autor'] ?? '');
            $genero = trim($_POST['genero'] ?? '');
            $anio = trim($_POST['anio'] ?? '');
            $leido = isset($_POST['leido']) ? 1 : 0;

            # validamos
            if (empty($titulo)) {
                $errores[] = 'El campo título no puede estar vacío';
            }

            if (empty($autor)) {
                $errores[] = 'El campo autor no puede estar vacío';
            }

            if (!in_array($genero, $generosValidos)) {
                $errores[] = 'El género elegido no es correcto';
            }

            # no es obligatorio, pero si se pone estas son las condiciones -> tiene que ser numérico, mayor que 0 y ser menor que el año actual
            if ($anio !== '' && (!is_numeric($anio) || (int)$anio < 0 ||(int)$anio > (int)date('Y'))) {
                $errores[] = 'El año de publicación no es válido';
            }

            # si el array errores[] se cumple, se rellenan las propiedades del modelo y se mete a la bbdd
            if (empty($errores)) {
                $this->libroModel->titulo = $titulo;
                $this->libroModel->autor = $autor;
                $this->libroModel->genero = $genero;
                $this->libroModel->anio = $anio;
                $this->libroModel->leido = $leido;

                if ($this->libroModel->crear()) {
                    header("Location: index.php?action=listar");
                    exit;
                } else {
                    $errores[] = 'Error al editar el libro'; 
                }
            }
        }

        # FALTA AL VISTA
    }

    /**
     * elimina un libro perteneciente al usuario logueado y redirige al listado
     * @return never
     */
    public function eliminar() {
        # obtenemos el id del usuario logueado
        $uid = (int)$_SESSION['usuario_id'];

        # recogemos el id del libro a editar
        $id = isset($_GET['id']);

        # si hay un id válido, intenamos eliminarlo
        if($id > 0) {
            $this->libroModel->eliminar($id, $uid);
        }

        # se redirige siempre al lista tras la operación
        header("Location: index.php?action=listar");
        exit;
    }

    public function transferir() {
        # obtenemos el id del usuario logueado
        $uid = (int)$_SESSION['usuario_id'];

        # recogemos el id del libro a editar
        $id = isset($_GET['id']);

        # comprobamos que el libro exista
        $libro = $this->libroModel->buscarPorId($id);
        if(!$libro) {
            header("Location: index.php?action=listar");
            exit;
        }

        # obtenemos los demás usuarios del sistema
        $usuarios = $this->usuarioModel->obtenerTodos();
        $errores = [];

        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            # id del nuevo usuario que recibirá el libro
            $nuid = isset($_POST['new_user_id']);

            # validamos para que no se lo pase a si mismo
            if ($nuid <= 0 || $nuid === $nuid) {
                $errores[] = 'Debes seleccionar un usuario destinatario válido';
            } elseif (!$this->usuarioModel->buscarPorId($nuid)) {
                $errores[] = 'El usuario destinatario no existe';
            }

            # si no hay errores, actualizamos el propietario en la base de datos
            if (empty(($errores))) {
                if ($this->libroModel->transferirLogueado($id, $uid, $nuid)) {
                    header("Location: index.php?action=listar");
                    exit;
                } else {
                    $errores[] = 'No se pudo completar la transferencia del libro';
                }
            }
        }

        # FALTA LA VISTA
    }
}