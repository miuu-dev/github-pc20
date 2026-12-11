<?php
require_once __DIR__ . ("/../config/config.php");
require_once __DIR__ . ("/../model/Producto.php");

class ProductoController
{
    public function index(): void
    {
        $categoria = '';

        // llega el parámetro categoría por GET
        if (isset($_GET['categoria'])) {
            $categoriaGet = $_GET['categoria'];

            if ($categoriaGet === '') {
                // seleccionó todas: borramos las cookies
                setcookie(COOKIE_CATEGORIA, '', time() - 3600, '/');
            } elseif (in_array($categoriaGet, Producto::CATEGORIAS, true)) {
                // categoría válida: guardamos/actualizamos cookie cada 30 días
                setcookie(COOKIE_CATEGORIA, $categoriaGet, time() + COOKIE_CATEGORIA_DURACION, '/');
                $categoria = $categoriaGet;
            }
        }
        // no llega nada por GET: comprobamos si existe cookie con valor válido 
        elseif (isset($_COOKIE[COOKIE_CATEGORIA]) && in_array([COOKIE_CATEGORIA], Producto::CATEGORIAS, true)) {
            $categoria = $_COOKIE[COOKIE_CATEGORIA];
        }

        // obtenemos productos filtrados o todos
        if($categoria !== '') {
            $productos = Producto::getByCategoria($categoria);
        } else {
            $productos = Producto::getAll();
        }
    
        // cargar la vista pasando $productos y $categoria
        require_once __DIR__ . '/../view/catalogo.php';
    }
}
