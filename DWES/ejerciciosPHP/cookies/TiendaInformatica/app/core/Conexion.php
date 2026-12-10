
<?php
class Conexion {
    private static ?Conexion $instancia = null;
    private PDO $pdo;

    // 1. constructor privado: impide "new Conexion()" desde fuera
    private function __construct()
    {
        $host = "db";
        $user = "root";
        $pwd = "itssm1uu07_@PHPmyAdmin";
        $dbname  = "tienda_informatica";
        $charset = "utf8mb4";

        try {
            $this->pdo = new PDO(
                'mysql:host=' . $host . ";dbname=" . $dbname . ";charset=" . $charset, $user, $pwd, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]
            );
        } catch(PDOException $e) {
            die("Error de conexión: " . $e->getMessage());
        }
    }

    // 2. punto de acceso: crea la instancia solo la 1ra vez
    public static function getInstance(): Conexion {
        if (self::$instancia === null) {
            self::$instancia = new self();
        }

        return self::$instancia;
    }

    // devuelve el objeto PDO para hacer consultas
    public function getPdo(): PDO {
        return $this->pdo;
    }

    // método connect()
    public static function connect(): PDO {
        return self::getInstance()->getPdo();
    }

    // 3. evita que se duplique la instancia
    private function __clone() {}

    public function __wakeup()
    {
        throw new Exception("No se puede deserializar un Singleton");
    }
}