
<?php

require_once __DIR__ . '/../model/Producto.php';
require_once __DIR__ . '/../model/Carrito.php';

class CarritoController
{
    private Carrito $carrito;

    public function __construct()
    {
        $this->carrito = new Carrito();
    }

    public function index(): void
    {
        $lineas = [];
        $totalCarrito = 0.0;
        $totalUnidades = $this->carrito->contar();

        foreach ($this->carrito->getLineas() as $id => $cantidad) {
            $producto = Producto::getById((int) $id);
            if ($producto !== null) {
                $subtotal = $producto->getPrecio() * $cantidad;
                $totalCarrito += $subtotal;

                $lineas[] = [
                    'producto' => $producto,
                    'cantidad' => $cantidad,
                    'subtotal' => $subtotal,
                ];
            } else {
                // Si el producto ya no existe en BD, se limpia de la sesión
                $this->carrito->eliminar((int) $id);
            }
        }

        require_once __DIR__ . '/../view/carrito.php';
    }

    public function insertar(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
            $id = (int) $_POST['id'];
            $cantidad = isset($_POST['cantidad']) ? (int) $_POST['cantidad'] : 1;
            $this->carrito->insertar($id, $cantidad);
        }

        // Post/Redirect/Get (PRG)
        header('Location: index.php?accion=catalogo');
        exit;
    }

    public function quitar(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
            $id = (int) $_POST['id'];
            $this->carrito->eliminar($id);
        }

        // Post/Redirect/Get (PRG)
        header('Location: index.php?accion=carrito');
        exit;
    }

    public function cambiar(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'], $_POST['cantidad'])) {
            $id = (int) $_POST['id'];
            $cantidad = (int) $_POST['cantidad'];
            $this->carrito->actualizar($id, $cantidad);
        }

        // Post/Redirect/Get (PRG)
        header('Location: index.php?accion=carrito');
        exit;
    }

    public function vaciar(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->carrito->vaciar();
        }

        // Post/Redirect/Get (PRG)
        header('Location: index.php?accion=carrito');
        exit;
    }
}