<?php
declare(strict_types=1);

require_once __DIR__ . '/../core/Database.php';

class Usuario {
    public function __construct() {
        $this->pdo = Database::getConexion();
    }

    public static function buscarPorEmail(string $email): ?array {
        $pdo = Database::getConexion();
        $stmt = $pdo->prepare('select id, nombre, email, password from usuarios where email = :email');

        $stmt->execute([':email' => $email]);
        $fila = $stmt->fetch();

        return $fila === false ? null : $fila;
    }
}