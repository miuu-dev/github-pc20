<?php
session_start();

require_once __DIR__ . '/../app/controller/ProductoController.php';
require_once __DIR__ . '/../app/controller/CarritoController.php';

$accion = $_GET['accion'] ?? 'catalogo';

$productoController = new ProductoController();
$carritoController = new CarritoController();

switch ($accion) {
    case 'catalogo':
        $productoController->index();
        break;

    case 'carrito':
        $carritoController->index();
        break;

    case 'insertar':
        $carritoController->insertar();
        break;

    case 'quitar':
        $carritoController->quitar();
        break;

    case 'cambiar':
        $carritoController->cambiar();
        break;

    case 'vaciar':
        $carritoController->vaciar();
        break;

    default:
        header('Location: index.php?accion=catalogo');
        exit;
}
