<?php
declare(strict_types=1);

require_once __DIR__ . '/../core/Database.php';

class Incidencia {
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConexion();
    }

    public static function listarPorUsuario(int $usuario_id): array {
        $pdo = Database::getConexion();
        $stmt = $pdo->prepare('select id, titulo, aula, prioridad, estado, fecha_creacion from incidencias where usuario_id = :usuario_id order by fecha_creacion desc');
        $stmt->execute([':usuario_id' => $usuario_id]);

        return $stmt->fetchAll();
    }
}