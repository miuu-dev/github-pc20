<?php
declare(strict_types=1);

require_once __DIR__ . '/../model/Usuario.php';
require_once __DIR__ . '/../model/Incidencia.php';

class UserController {
    public function login(): void {
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim((string) ($_POST['email'] ?? ''));
            $pwd = (string) ($_POST['password'] ?? '');

            $user = Usuario::buscarPorEmail($email);

            if ($user !== null && password_verify($pwd, $user['password'])) {
                $this->gestionarCookie($email, isset($_POST['recordar']));

                session_regenerate_id(true);
                $_SESSION['usuario_id'] = (int) $user['id'];
                $_SESSION['nombre'] = (string) $user['nombre'];

                header("Location: index.php?accion=listado");
                exit;
            }

            $error = 'Email o contraseña incorrectos';
        }

        // datos para la vista
        $email = (string) ($_COOKIE[COOKIE_EMAIL] ?? '');
        $recordar = $email !== '';

        require __DIR__ . '/../view/login.php';
    }

    public function listado(): void {
        if(!isset($_SESSION['usuario_id'])) {
            header('Loaction: index.php?accion=login');
            exit;
        }

        $nombre = (string) $_SESSION['nombre'];

        $incidencias = Incidencia::listarPorUsuario((int) $_SESSION['usuario_id']);

        require __DIR__ . '/../view/listado.php';
    }

    public function logout(): void {
        $_SESSION = []; // 1. vacíamos la vista
        setcookie(COOKIE_EMAIL, '', time() - 3600, '/'); // 2. borramos la cookie
        session_destroy(); // 3. destruimos la sesión
        header('Location: index.php?accion=login'); // 4. regirigimos al login
        exit;
    }

    // valor de la cookie, en caso de que exista, para rellenar el campo y marcar la casilla
    public function gestionarCookie(string $email, bool $recordar): void {
        if ($recordar) {
            setcookie(COOKIE_EMAIL, $email, time() + COOKIE_EMAIL_DURACION, '/');
        } ELSE {
            setcookie(COOKIE_EMAIL, $email, time() - 3600, '/');
        }
    }
}