<?php
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Usuario.php';

class AuthController {
    # propiedad privada que almacena la instancia del modelo Usuario para acceder a la bdd
    private Usuario $usuarioModel;

    /**
     * constructor del controlador
     * recibe la conexión PDO desde el enrutador (index.php) e instancia el modelo Usuario
     * para que todos los métodos de este controlador puedan realizar consultas
     * @param PDO $conn conexión activa a la bdd
     */
    public function __construct(PDO $conn)
    {
        $this->usuarioModel = new Usuario($conn);
    }

    /**
     * validación de los datos a meter en el registro.php mostrando los errores en caso de que los haya
     * en caso contrario, se asigna los valores a su lugar para poder meterlo directamente a la base de datos
     * @return void
     */
    public function registro() {
        // Array para acumular posibles errores de validación y mostrarlos en la vista
        $errores = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // recogemos y limpiamos los datos del formulario
            $email = trim($_POST['email'] ?? '');
            $nombre = trim($_POST['nombre'] ?? '');
            $password = $_POST['password'] ?? '';
            $confirm_password = $_POST['confirm_password'] ?? '';

            // validamos
            if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errores[] = 'El email no es válido';
            } elseif ($this->usuarioModel->existeEmail($email)) {
                # comprobamos que el email no está registrado
                $errores[] = 'Este email ya está registrado';
            }

            if (empty($nombre)) {
                $errores[] = 'El nombre no es válido';
            }

            if (empty($password) || strlen($password) < 6) {
                $errores[] = 'La contraseña no es válida';
            }

            if (empty($confirm_password)) {
                $errores[] = 'No puede estar vacío el campo para confirmar la contraseña';
            } elseif ($confirm_password !== $password) {
                $errores[] = 'Las contraseñas no coinciden';
            }

            # si no hay errores, asignamos propiedades al modelo y lo guardarmos
            if (empty($errores)) {
                $this->usuarioModel->nombre = $nombre;
                $this->usuarioModel->email = $email;
                $this->usuarioModel->password = $password;

                if ($this->usuarioModel->crear()) {
                    header("Location: index.php?action=login");
                    exit;
                } else {
                    $errores[] = 'Error al registrar el usuario en la base de datos';
                }
            }
        }

        # FALTA LA VISTA
    }

    /**
     * gestión de inicio de sesión y verificación de credenciales con POST
     * @return void
     */
    public function login() {
        // Array para acumular posibles errores de validación y mostrarlos en la vista
        $errores = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // recogemos y limpiamos los datos del formulario
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            // validamos
            if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errores[] = 'El email no es válido';
            }

            if (empty($password) || strlen($password) < 6) {
                $errores[] = 'La contraseña no es válida';
            }

            # si no hay errores, asignamos propiedades al modelo y lo guardarmos
            if (empty($errores)) {
                # buscamos al usuario por su email, que es único
                $usuario = $this->usuarioModel->buscarPorEmail($email);
                
                # comprobamos que el usuario existe y que la contraseña coincide con el hash
                if ($usuario && password_verify($password, $usuario['password'])) {
                    # guardamos los datos necesarios en la sesión
                    $_SESSION['usuario_id'] = $usuario['id'];
                    $_SESSION['usuario_nombre'] = $usuario['nombre'];
                    $_SESSION['usuario_email'] = $_SESSION['email'];

                    # redirigimos al listado principal de libros
                    header("Location: index.php?action=listar");
                    exit;
                } else {
                    $errores[] = 'Email o contraseña incorrectos';
                }
            }
        }

        # FALTA LA VISTA
    }

    /**
     * cierra la sesión del usuario y redirige al login
     * @return never
     */
    public function logout() {
        # aseguramos que la sesión esté iniciada
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        # vaciamos las variables que se encuentran dentro de $_SESSION[]
        $_SESSION = [];

        # destruimos la sesión
        session_destroy();

        # redirigimos a login
        header("Location: index.php?action=login");
        exit;
    }
}
