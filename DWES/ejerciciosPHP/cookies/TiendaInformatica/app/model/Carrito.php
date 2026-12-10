<?php
require_once __DIR__ .'/Producto.php';

class Carrito {
    // constructor de la clase carrito
    public function __construct()
    {
        if(session_status() === PHP_SESSION_ACTIVE) {
            session_start();
        }

        if (!isset($_SESSION['carrito']) || !is_array($_SESSION['carrito'])) {
            $_SESSION['carrito'] = [];
        }
    }

    // métodos
    // añadir al carrito
    public function insertar(int $id, int $cantidad = 1): void {
        // validar que la cantidad sea un entero
        $cantidadValida = filter_var($cantidad, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1]
        ]);
    
        if ($cantidadValida === false || $cantidad <= 0) {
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

    // eliminar del carrito
    public function eliminar(int $id): void {
        unset($_SESSION['carrito'][$id]);
    }

    // actualizar la cantidad
    public function actualizar(int $id, int $cantidad): void {
        // validar que sea un numero entero
        $cantidadValida = filter_var($cantidad, FILTER_VALIDATE_INT);

        // si es 0 o menor, elimina la línea completa
        if ($cantidadValida <= 0) {
            $this->eliminar($id);
            return;
        }

        // comprobar que el producto existe en bbdd y respetar su stock
        $producto = Producto::getById($id);
        if ($producto === null || $producto->getStock() <= 0) {
            $this->eliminar($id);
            return;
        }

        if ($cantidadValida > $producto->getStock()) {
            $cantidadValida = $producto->getStock();
        }

        $_SESSION['carrito'][$id] = $cantidadValida;
    }

    // vacía el carrito por completo
    public function vaciar(): void {
        $_SESSION['carrito'] = [];
    }

    // devuelve el arrat asociatvo
    public function getLineas(): array {
        return $_SESSION['carrito'];
    }

    public function contar(): int {
        return array_sum($_SESSION['carrito']);
    }
}