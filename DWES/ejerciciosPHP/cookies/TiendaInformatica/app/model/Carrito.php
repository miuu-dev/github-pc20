<?php
class Carrito {
    // constructor de la clase carrito
    public function __construct()
    {
        if(session_start() === PHP_SESSION_ACTIVE) {
            session_start();
        }

        if (!isset($_SESSION['carrito']) || !is_array($_SESSION['carrito'])) {
            $_SESSION['carrito'] = [];
        }
    }

    // métodos
    public function insertar(int $id, int $cantidad = 1): void {
        // validar que la cantidad sea un entero
        $cantidadValida = filter_var($cantidad, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1]
        ]);
    
        if ($cantidadValida === false) {
            return;
        }

        // comprobar que el producto existe en la bbdd
        $producto = Producto::getById($id);
        if ($producto === null) {
            return;
        }

        $cantidadDisponible = $producto->getStock();
        if ($cantidadDisponible <= 0) {
            return;
        }

        $cantidadActual = $_SESSION['carrito'][$id] ?? 0;
        $nuevaCantidad = $cantidadActual + $cantidadValida;

        // no superar el stock disponible
        if ($nuevaCantidad > $cantidadDisponible) {
            $nuevaCantidad = $cantidadDisponible;
        }

        $_SESSION['carrito'][$id] = $nuevaCantidad;
    }
}