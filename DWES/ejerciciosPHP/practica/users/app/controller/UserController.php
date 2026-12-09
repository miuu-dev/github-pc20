<?php
require_once __DIR__ . "/../models/User.php";

class UserController {
    private Usuario $modelo;

    public function __construct() {
        $this->modelo = new Usuario();
    }

    public function listar(): void {
        $usuarios = $this->modelo->obtenerTodos();
        require __DIR__ . "/../views/user/listar.php";
    }

    public function crear(): void {
        $error = null;

        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = trim($_POST['nombre'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $pwd = $_POST['pwd'] ?? '';

            if ($nombre === '' ||!filter_var($email, FILTER_VALIDATE_EMAIL) || $pwd === '') {
                $error = "Rellena todos los campos";
            } else if ($this->modelo->existeEmail($email)) {
                $error = "Este email ya existe en la base de datos";
            } else {
                $this->modelo->crearUsuario($nombre, $email, $pwd);
                header("Location: index.php?accion=listar");
                exit;
            }
        }

        require __DIR__ . "/../views/user/crear.php";
    }
}