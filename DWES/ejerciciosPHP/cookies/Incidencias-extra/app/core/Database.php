<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/config.php';

class Database
{
    private static ?PDO $conexion = null;

    // 1. Constructor privado: impide new Database() desde fuera
    private function __construct() {}

    // 2. Evita que se duplique la instancia
    private function __clone() {}

    // 3. Evita la deserialización
    public function __wakeup()
    {
        throw new Exception('No se puede deserializar un Singleton');
    }

    // 4. Crea la conexión la primera vez y devuelve siempre la misma
    public static function getConexion(): PDO
    {
        if (self::$conexion === null) {
            $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;

            self::$conexion = new PDO($dsn, DB_USER, DB_PWD, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        }

        return self::$conexion;
    }
}