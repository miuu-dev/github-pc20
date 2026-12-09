<?php
require_once __DIR__ . "/../core/Conexion.php";

class Usuario {
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Conexion::getInstance()->getPdo();
    }

    public function obtenerTodos(): array {
        return $this->pdo->query("SELECT id, nombre, email FROM usuarios")->fetchAll();
    }

    public function existeEmail(string $email): bool {
        $stmt = $this->pdo->prepare("select count(*) from usuarios where email = ? ");
        $stmt->execute([$email]);
        return $stmt->fetchColumn() > 0;
    }

    public function crearUsuario(string $nombre, string $email, string $pwd): bool {
        $stmt = $this->pdo->prepare("insert into usuarios (nombre, email, password) values (?, ?, ?)");
        return $stmt->execute([$nombre, $email, password_hash($pwd, PASSWORD_DEFAULT)]);
    }
}