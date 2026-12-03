<?php
class Libro {
    private PDO $conn;
    private $tabla = 'libros';

    # valores de la clase Libro
    public $id;
    public $titulo;
    public $autor;
    public $genero;
    public $anio;
    public $leido;
    public $uid;
    public $fecha_creacion;

    # constructor para poder realizar la conexión
    public function __construct($db) {
        $this->conn = $db;
    }

    # métodos para usarlos en LibroController y LibroAPIController
    
    # -------------------------------
    #         CRUD COMPLETO
    # -------------------------------
    
    /**
     * creación del libro indicando que los datos a meter en uid y leido han de ser números enteros
     * @return bool
     */
    public function crear() {
        $sql = "insert into " . $this->tabla . " (titulo, autor, genero, `año_publicacion`, leido, usuario_id) 
                                            values (:titulo, :autor, :genero, :anio, :leido, :uid)";
        $stmt = $this->conn->prepare($sql);

        $stmt->bindParam(':titulo', $this->titulo);
        $stmt->bindParam(':autor', $this->autor);
        $stmt->bindParam(':genero', $this->genero);
        $stmt->bindParam(':anio', $this->anio);
        $stmt->bindParam(':leido', $this->leido, PDO::PARAM_INT); // 1 o 0
        $stmt->bindParam(':uid', $this->uid, PDO::PARAM_INT);

        return $stmt->execute();
    }

    /**
     * lista libros
     * con $uid: solo los libros de ese usuario (MVC, usuario logueado)
     * sin $uid: todos los libros sin estar logueado (API REST)
     * @param mixed $uid id del usuario logueado, o null para listar todos
     * @return array
     */
    public function listar(?int $uid = null) {
        if($uid !== null) {
            $sql = "select * from " . $this->tabla . " where usuario_id = :uid";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':uid', $uid, PDO::PARAM_INT);
            $stmt->execute();
        } else {
            $sql = "select * from " . $this->tabla;
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
        }

        return $stmt->fetchAll();
    } 

    /**
     * editar los datos de un libro
     * con $uid: solo si el libro pertenece al usuario (MVC)
     * sin $uid: no tiene por qué pertenecer a x usuario (API REST)
     * @param mixed $uid id del usuario logueado
     * @return bool
     */
    public function editar(?int $uid = null) {
        if ($uid === null) {
            $sql = "update " . $this->tabla . " set titulo = :titulo, autor = :autor, genero = :genero, `año_publicacion` = :anio, leido = :leido where id = :id";
            $stmt = $this->conn->prepare($sql);
        } else {
            $sql = "update " . $this->tabla . " set titulo = :titulo, autor = :autor, genero = :genero, `año_publicacion` = :anio, leido = :leido where id = :id and usuario_id = :uid";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':uid', $uid, PDO::PARAM_INT); 
        }
        
        // va fuera del if porque sirve para ambos
        $stmt->bindParam(':id', $this->id, PDO::PARAM_INT);
        $stmt->bindParam(':titulo', $this->titulo);
        $stmt->bindParam(':autor', $this->autor);
        $stmt->bindParam(':genero', $this->genero);
        $stmt->bindParam(':anio', $this->anio);
        $stmt->bindParam(':leido', $this->leido, PDO::PARAM_INT); // 1 o 0

        $stmt->execute();

        return $stmt->rowCount() > 0;
    }

    /**
     * eliminamos todos los datos del libro seleccionado
     * con $uid: solo si es del usuario logueado (MVC)
     * sin $uid: no tiene por qué estar logueado (API REST)
     * @param mixed $id id del libro
     * @param mixed $uid id del usuario logueado
     * @return bool true si se eliminó correctamente, false si no
     */
    public function eliminar($id, ?int $uid = null) {
        if ($uid === null) {
            $sql = "delete from " . $this->tabla . " where id = :id";
            $stmt = $this->conn->prepare($sql);
        } else {
            $sql = "delete from " . $this->tabla . " where id = :id and usuario_id = :uid";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':uid', $uid, PDO::PARAM_INT);
        }
        
        // va fuera del if porque sirve para ambos
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        $stmt->execute();

        return $stmt->rowCount() > 0;
    }

    # -----------------------------
    #       MÉTODOS EXTRAS
    # -----------------------------
    /**
     * devuelve todos los datos de un libro en específico, pero puede ser del usuario logueado o no
     * @param mixed $id
     * @param mixed $uid
     * @return array
     */
    public function buscarPorId($id, ?int $uid = null) {
        if($uid === null) {
            $sql = "select * from " . $this->tabla . " where id = :id";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
        } else {
            $sql = "select * from " . $this->tabla . " where id = :id and usuario_id = :uid";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->bindParam(':uid', $uid, PDO::PARAM_INT);
            $stmt->execute();
        }

        return $stmt->fetch();
    }

    /**
     * transferir un libro a otro usuario siempre y cuando ese libro pertenezca al usuario logueado
     * (MVC)
     * @param mixed $id id del libro
     * @param mixed $nuid id del nuevo usuario (new usuario id)
     * @param mixed $uid id del usuario logueado
     * @return bool true si se realizaron cambios correctamente, false si no
     */
    public function transferirLogueado($id, $nuid, $uid) {
        $sql = "update " . $this->tabla . " set usuario_id = :nuid where id = :id and usuario_id = :uid";
        $stmt = $this->conn->prepare($sql);

        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':nuid', $nuid, PDO::PARAM_INT);
        $stmt->bindParam(':uid', $uid, PDO::PARAM_INT);

        $stmt->execute();

        return $stmt->rowCount() > 0;
    }

    /**
     * transferir un libro a otro usuario incluso si no está logueado el usuario actual
     * (API REST) -> ENDPOINT: PUT /api/api.php/libros/{id}/transferir
     * @param mixed $id id del libro
     * @param mixed $nuid id del nuevo usuario (new usuario id)
     * @return bool true si se realizó correctamente, false si no
     */
    public function transferirSinLog($id, $nuid) {
        $sql = "update " . $this->tabla . " set usuario_id = :nuid where id = :id";
        $stmt = $this->conn->prepare($sql);

        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':nuid', $nuid, PDO::PARAM_INT);

        $stmt->execute();

        return $stmt->rowCount() > 0;
    }
}