<?php
require_once __DIR__ . '/../models/Usuario.php';
require_once __DIR__ . '/../models/Libro.php';

/**
 * Controlador API REST de backend puro para gestionar el recurso 'libros'
 * (CRUD completo + endpoint de transferencia libre sin autenticación).
 */
class LibroAPIController {
    private Libro $libroModel;
    private Usuario $usuarioModel;
    private array $generosPermitidos = ['Ficción', 'No Ficción', 'Ciencia', 'Historia', 'Biografía', 'Otro'];

    /**
     * Constructor del controlador API.
     *
     * @param PDO $conn Conexión activa a la base de datos
     */
    public function __construct($conn) {
        $this->libroModel = new Libro($conn);
        $this->usuarioModel = new Usuario($conn);
    }

    /**
     * método auxiliar para enviar respuetas json con su código http
     * @param mixed $codigo código http (200, 201, 400)
     * @param mixed $datos daots o mensaje a devolver en formato json
     * @return void
     */
    public function respuesta($codigo, $datos) {
        http_response_code($codigo);
        echo json_encode($datos, JSON_UNESCAPED_UNICODE);
    }

    /**
     *  lista todos los libros registrados en el sistema
     * ENDPOINT: GET /api/api.php/libros
     * @return void
     */
    public function index() {
        $libros = $this->libroModel->listar();
        $this->respuesta(200, $libros);
    }

    /**
     * mostrar un libro en específico
     * ENDPOINT: GET /api/api.php/libros/{id}
     * @param mixed $id id del libro
     * @return void
     */
    public function mostrar($id) {
        $libro = $this->libroModel->buscarPorId($id);

        if (!$libro) {
            $this->respuesta(404, ['error' => 'Libro no encontrado']);
        }

        $this->respuesta(200, $libro);
    }

    /**
     * crea un nuevo libro a aprtir de los datos JSON recibidos en el cuerpo
     * ENDPOINT: POST /api/api.php/libros
     * @return void
     */
    public function crear() {
        # decodifiacmos el json recibido en la petición
        $datos = json_decode(file_get_contents('php://input'), true);

        if (!$datos) {
            $this->respuesta(404, ['error' => 'JSON inválido o vacío']);
        }

        # recogemos los datos y los limpiamos
        $titulo = trim($datos['titulo'] ?? '');
        $autor = trim($datos['autor'] ?? '');
        $genero = trim($datos['genero'] ?? '');
        $anio = $datos['anio'] ?? ($datos['año_publicacion'] ?? null);
        $leido = !empty($datos['leido']) ? 1 : 0;
        $uid = isset($datos['usuario_id']) ? (int)$datos['usuario_id'] : 0;

        # validamos todo
        if ($uid <= 0 || !$this->usuarioModel->buscarPorId($uid)) {
            $this->respuesta(400, ['error' => 'El usuario_id es obligatorio y debe existir']);
        }

        if (empty($titulo) || empty($autor) || !in_array($genero, $this->generosPermitidos)) {
            $this->respuesta(400, ['error' => 'Faltan los campos obligatorios o el género no es válido']);
        }

        # asignamos los valores a las propiedades
        $this->libroModel->titulo = $titulo;
        $this->libroModel->autor = $autor;
        $this->libroModel->genero = $genero;
        $this->libroModel->anio = ($anio === null || $anio === '') ? null : (int)$anio;
        $this->libroModel->leido = $leido;
        $this->libroModel->uid = $uid;

        if ($this->libroModel->crear()) {
            $this->respuesta(201, ['mensaje' => 'Libro creado correctamente']);
        } else {
            $this->respuesta(500, ['error' => 'Error al guardar el libro en la base de datos']);
        }
    }

    /**
     * actualizar los datos de un libro por su id
     * ENDPOINT: UPDATE /api/api.php/libros/{id}
     * @param mixed $id id del libro a actualizar
     * @return void
     */
    public function actualizar($id) {
        # comprobamos que exista el libro
        if (!$this->libroModel->buscarPorId($id)) {
            $this->respuesta(404, ['error' => 'Libro no encontrado']);
        }

        # decodifiacmos el json recibido en la petición
        $datos = json_decode(file_get_contents('php://input'), true);

        if (!$datos) {
            $this->respuesta(400, ['error' => 'JSON inválido o vacío']);
        }

        # recogemos los datos y los limpiamos
        $titulo = trim($datos['titulo'] ?? '');
        $autor = trim($datos['autor'] ?? '');
        $genero = trim($datos['genero'] ?? '');
        $anio = $datos['anio'] ?? ($datos['año_publicacion'] ?? null);
        $leido = !empty($datos['leido']) ? 1 : 0;

        # valiadmos
        if (empty($titulo) || empty($autor) || !in_array($genero, $this->generosPermitidos)) {
            $this->respuesta(400, ['error' => 'Faltan los campos obligatorios o el género no es válido']);
        }

        # asignamos los valores a las propiedades
        $this->libroModel->titulo = $titulo;
        $this->libroModel->autor = $autor;
        $this->libroModel->genero = $genero;
        $this->libroModel->anio = ($anio === null || $anio === '') ? null : (int)$anio;
        $this->libroModel->leido = $leido;

        if ($this->libroModel->editar()) {
            $this->respuesta(201, ['mensaje' => 'Libro actualizado correctamente']);
        } else {
            $this->respuesta(500, ['error' => 'Error al guardar el libro en la base de datos']);
        }
    }

    /**
     * eliminar un libro por su id
     * @param mixed $id id del libro a eliminar
     * @return void
     */
    public function eliminar($id) {
        if ($this->libroModel->eliminar($id)) {
            $this->respuesta(201, ['mensaje' => 'Libro eliminado correctamente']);
        } else {
            $this->respuesta(500, ['error' => 'Error al eliminar el libro']);
        }
    }

    /**
     * transfiere cualquier libro a otro usuario del sistema
     * ENDPOINT: PUT /api/api.php/libros/{id}/transferir
     * @param mixed $id id del libro a transferir
     * @return void
     */
    public function transferir($id) {
        # comprobamos que exista el libro
        if (!$this->libroModel->buscarPorId($id)) {
            $this->respuesta(404, ['error' => 'Libro no encontrado']);
        }

        # decodifiacmos el json recibido en la petición
        $datos = json_decode(file_get_contents('php://input'), true);   
        $nuid = isset($datos['nuevo_usuario_id']) ? (int)$datos['nuevo_usuario_id'] : 0;

        if ($nuid <= 0 || !$this->usuarioModel->buscarPorId($nuid)) {
            $this->respuesta(400, ['error' => 'El usuario seleccionado no es válido o no existe']);
        }

        # ejecutamos la transferencia
        $this->libroModel->transferirSinLog($id, $nuid);

        $this->respuesta(200, [
            'mensaje' => 'Libro transferido correctamente',
            'libro_id' => $id,
            'nuevo_usuario_id' => $nuid
        ]);
    }
}