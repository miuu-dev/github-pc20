<?php

class Database {

    // Almacena la única instancia
    private static ?Database $instance = null;

    // Almacena la conexión
    private PDO $conexion;

    // Constructor privado
    private function __construct() {

        $host = "db"; // Nombre del servicio MySQL en docker-compose.yml
        $port = "3306";
        $dbname = "cine";
        $user = "root";
        $pwd = "itssm1uu07_@PHPmyAdmin";
        $charset = "utf8mb4";

        $dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset={$charset}";

        $opciones = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {

            // Crear y almacenar la conexión
            $this->conexion = new PDO(
                $dsn,
                $user,
                $pwd,
                $opciones
            );

        } catch (PDOException $e) {

            die("Error de conexión: " . $e->getMessage());

        }
    }

    // Evita clonar la instancia
    private function __clone() {}

    // Evita deserializar la instancia
    public function __wakeup() {
        throw new Exception("No se puede deserializar un Singleton.");
    }

    // Obtiene la única instancia
    public static function getInstance(): Database {

        if (self::$instance === null) {
            self::$instance = new Database();
        }

        return self::$instance;
    }

    // Devuelve la conexión PDO
    public function getConexion(): PDO {
        return $this->conexion;
    }
}