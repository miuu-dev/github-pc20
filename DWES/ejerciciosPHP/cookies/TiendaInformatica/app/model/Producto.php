<?php
require_once __DIR__ . "/../core/Conexion.php";

class Producto
{
    public const CATEGORIAS = ['perifericos', 'almacenamiento', 'equipos'];

    private ?int $id;
    private string $nombre;
    private string $categoria;
    private float $precio;
    private int $stock;

    public function __construct(
        ?int $id,
        string $nombre,
        string $categoria,
        float $precio,
        int $stock
    ) {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->categoria = $categoria;
        $this->precio = $precio;
        $this->stock = $stock;
    }

    // getters
    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function getCategoria(): string
    {
        return $this->categoria;
    }

    public function getPrecio(): float
    {
        return $this->precio;
    }

    public function getStock(): int
    {
        return $this->stock;
    }

    // métodos estáticos
    public static function getAll(): array
    {
        $pdo = Conexion::connect();
        $stmt = $pdo->query("SELECT id, nombre, categoria, precio, stock FROM productos");

        $productos = [];
        foreach ($stmt->fetchAll() as $fila) {
            $productos[] = new Producto(
                (int) $fila['id'],
                $fila['nombre'],
                $fila['categoria'],
                (float) $fila['precio'],
                (int) $fila['stock'],
            );
        }

        return $productos;
    }

    public static function getByCategoria(string $categoria): array
    {
        if (!in_array($categoria, self::CATEGORIAS, true)) {
            return [];
        }

        $pdo = Conexion::connect();
        $stmt = $pdo->prepare("select id, nombre, categoria, precio, stock from productos where categoria = :categoria");
        $stmt->execute([':categoria' => $categoria]);

        $productos = [];
        foreach ($stmt->fetchAll() as $fila) {
            $productos[] = new Producto(
                (int) $fila['id'],
                $fila['nombre'],
                $fila['categoria'],
                (float) $fila['precio'],
                (int) $fila['stock']
            );
        }

        return $productos;
    }

    public static function getById(int $id): ?Producto {
        $pdo = Conexion::connect();
        $stmt = $pdo->prepare("select id, nombre, categoria, precio, stock from productos where id = :id");
        $stmt->execute([':id' => $id]);

        $fila = $stmt->fetch();

        if (!$fila) {
            return null;
        }

        return new Producto(
            (int) $fila['id'],
            $fila['nombre'],
            $fila['categoria'],
            (float) $fila['precio'],
            (int) $fila['stock']
        );
    }
}
