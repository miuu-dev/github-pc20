<?php
session_start();

require_once __DIR__ . '/../app/controller/UserController.php';

$accion = $_GET['accion'] ?? 'login';

$userController = new UserController();

switch ($accion) {
    case '/':
        $userController->login();
        break;

    case 'login':
        $userController->login();
        break;

    case 'listado':
        $userController->listado();
        break;

    case 'logout':
        $userController->logout();
        break;

    default:
        header('Location: index.php?accion=login');
        exit;
}
