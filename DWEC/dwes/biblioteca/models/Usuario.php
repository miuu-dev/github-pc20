<?php
class Usuario {
    # variables para la conexión con la base de datos y la tabla
    private PDO $conn;
    private string $tabla = 'usuarios';

    # variables de la clase Usuario
    public $id;
    public $email;
    public $nombre;
    public $password;
    public $fecha_registro;

    # constructor para realizar la conexión
    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * creación de usuario + hash de la contraseña con password_hash
     * @return bool true si se insertó correctamente
     */
    public function crear() {
        $sql = "insert into " . $this->tabla . " (email, nombre, password) VALUES (:email, :nombre, :pwd)";
        $stmt = $this->conn->prepare($sql);
        $hash = password_hash($this->password, PASSWORD_DEFAULT);

        # las unimos 
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':nombre', $this->nombre);
        $stmt->bindParam(':pwd', $hash);

        # lo ejecutamos y lo devolvemos
        return $stmt->execute();
    }

    /**
     * se usa en el login poder obtener el hash de password_verify y el id el que guarda la sesión
     * @param mixed $email devuelve el email buscado si existe
     */
    public function buscarPorEmail($email) {
        $sql = "select * from " . $this->tabla . " where email = :email";
        $stmt = $this->conn->prepare($sql);

        $stmt->bindParam(':email', $email);
        $stmt->execute();

        return $stmt->fetch();        
    }

    /**
     * se usa en el registro para saber si ya ha sido registrado o no, así evitamos duplicados
     * @param mixed $email
     * @return void
     */
    public function existeEmail($email) {
        $sql = "select count(*) from " . $this->tabla . " where email = :email";
        $stmt = $this->conn->prepare($sql);

        $stmt->bindParam(':email', $email);
        $stmt->execute();

        return $stmt->fetchColumn() > 0;
    }

    /**
     * devuelve todos los usuarios excepto el indicado
     * (para poder elegir al destinatario en al transferencia de un libro)
     * @param mixed $id_user
     * @return array
     */
    public function listarOtros($id_user) {
        $sql = "select * from " . $this->tabla . " where id != :uid";
        $stmt = $this->conn->prepare($sql);

        $stmt->bindParam(':uid', $id_user, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * buscar un usuario por su id
     * @param mixed $id id del usuario
     */
    public function buscarPorId($id) {
        $sql = "select * from " . $this->tabla . " where id = :id";
        $stmt = $this->conn->prepare($sql);

        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch();  
    }
}