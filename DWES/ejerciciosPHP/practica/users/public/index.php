<?php
require_once __DIR__ . "/../app/controller/UserController.php";

$accion = $_GET['accion'] ?? 'listar';

$userController = new UserController();

switch ($accion) {
    case 'listar':
        $userController->listar();
        break;

    case 'crear':
        $userController->crear();
        break;

    default:
    http_response_code(404);
    echo "Página no encontrada";
}