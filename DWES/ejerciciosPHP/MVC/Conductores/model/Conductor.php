<?php
require_once __DIR__ . '/../core/Conexion.php';

class Conductor
{
    // ---- VARIABLES ----
    public int $id;
    public string $nombre;
    public int $puntos;
    public string $ciudad;
    public int $multas;
    public string $estado;
    public string $creado;
    public string $modificado;
    public static $tabla = "conductores";
    public const ESTADOS = ['activo', 'suspendido'];

    // ---- CONSTRUCTOR ----
    public function __construct(int $id, string $nombre, int $puntos, string $ciudad, int $multas, string $estado, string $creado, string $modificado)
    {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->puntos = $puntos;
        $this->ciudad = $ciudad;
        $this->multas = $multas;
        $this->estado = $estado;
        $this->creado = $creado;
        $this->modificado = $modificado;
    }

    // ---- GETTERS ----
    public function getId(): int
    {
        return $this->id;
    }
    public function getNombre(): string
    {
        return $this->nombre;
    }
    public function getPuntos(): int
    {
        return $this->puntos;
    }
    public function getCiudad(): string
    {
        return $this->ciudad;
    }
    public function getEstado(): string
    {
        return $this->estado;
    }
    public function getMultas(): int
    {
        return $this->multas;
    }
    public function getCreado(): string
    {
        return $this->creado;
    }
    public function getModificado(): string
    {
        return $this->modificado;
    }

    // ---- SETTERS ----
    public function setId(int $miId)
    {
        $this->id = $miId;
        return $this;
    }
    public function setNombre(string $miNombre)
    {
        $this->nombre = $miNombre;
        return $this;
    }
    public function setPuntos(int $misPuntos)
    {
        $this->puntos = $misPuntos;
        return $this;
    }
    public function setCiudad(string $miCiudad)
    {
        $this->ciudad = $miCiudad;
        return $this;
    }
    public function setEstado(string $miEstado)
    {
        $this->estado = $miEstado;
        return $this;
    }
    public function setMultas(int $misMultas)
    {
        $this->multas = $misMultas;
        return $this;
    }
    public function setFechaCreacion(string $miFechaCreacion)
    {
        $this->creado = $miFechaCreacion;
        return $this;
    }
    public function setFechaModificacion(string $miFechaModificacion)
    {
        $this->modificado = $miFechaModificacion;
        return $this;
    }

    // ---- FUNCIONES ----

    // Crear un objeto Conductor a partir de una fila de la base de datos
    private static function desdeFila(array $c): Conductor
    {
        return new Conductor(
            (int)$c['id'],
            $c['nombre'],
            (int)$c['puntos'],
            $c['ciudad'],
            (int)$c['multas'],
            $c['estado'],
            $c['creado'],
            $c['modificado']
        );
    }

    // Obtener todos los conductores de la base de datos
    public static function getAll(): array
    {
        $conductores = [];
        $pdo = new Conexion();
        $t = self::$tabla;
        try {
            $db = $pdo->connect();
            $resultado = $db->query("SELECT * FROM {$t}");

            while ($c = $resultado->fetch(PDO::FETCH_ASSOC)) {
                $conductores[] = self::desdeFila($c);
            }
        } catch (PDOException $e) {
            die("Ha sucedido un error en la base de datos: " . $e->getMessage());
        }
        return $conductores;
    }

    // Obtener conductores filtrados por estado ('activo', 'suspendido' o '' para todos)
    public static function getByEstado(string $estado): array
    {
        if ($estado === '') {
            return self::getAll();
        }

        $conductores = [];
        $pdo = new Conexion();
        $t = self::$tabla;
        try {
            $db = $pdo->connect();
            $stmt = $db->prepare("SELECT * FROM {$t} WHERE estado = :estado");
            $stmt->execute([':estado' => $estado]);

            while ($c = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $conductores[] = self::desdeFila($c);
            }
        } catch (PDOException $e) {
            die("Ha sucedido un error en la base de datos: " . $e->getMessage());
        }
        return $conductores;
    }

    // Conseguir un conductor por su ID (devuelve null si no existe)
    public static function getConductor(int $id): ?Conductor
    {
        $conductor = null;
        $pdo = new Conexion();
        $t = self::$tabla;
        try {
            $db = $pdo->connect();
            $stmt = $db->prepare("SELECT * FROM {$t} WHERE id = :id");
            $stmt->execute([':id' => $id]);

            if ($c = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $conductor = self::desdeFila($c);
            }
        } catch (PDOException $e) {
            die("Ha sucedido un error en la base de datos: " . $e->getMessage());
        }
        return $conductor;
    }

    // Borrar un conductor por su ID (devuelve true si se borró)
    public static function borrarConductor(int $id): bool
    {
        $pdo = new Conexion();
        $t = self::$tabla;
        try {
            $db = $pdo->connect();
            $stmt = $db->prepare("DELETE FROM {$t} WHERE id = :id");
            $stmt->execute([':id' => $id]);

            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            die("Ha sucedido un error en la base de datos: " . $e->getMessage());
        }
    }

    // Insertar nuevo conductor
    public function insertarConductor(): bool
    {
        $pdo = new Conexion();
        $t = self::$tabla;
        try {
            $db = $pdo->connect();
            $sql_insert = "INSERT INTO {$t} (nombre, puntos, ciudad, multas, estado, creado, modificado)
                           VALUES (:nombre, :puntos, :ciudad, :multas, :estado, NOW(), NOW())";
            $stmt = $db->prepare($sql_insert);
            $stmt->execute([
                ':nombre' => $this->nombre,
                ':puntos' => $this->puntos,
                ':ciudad' => $this->ciudad,
                ':multas' => $this->multas,
                ':estado' => $this->estado,
            ]);

            $this->id = (int)$db->lastInsertId();
            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            die("Ha sucedido un error en la base de datos: " . $e->getMessage());
        }
    }

    // Actualizar conductor
    public function actualizarConductor(int $id): bool
    {
        $pdo = new Conexion();
        $t = self::$tabla;
        try {
            $db = $pdo->connect();
            $sql_update = "UPDATE {$t} SET nombre = :nombre, puntos = :puntos, ciudad = :ciudad,
                           multas = :multas, estado = :estado, modificado = NOW() WHERE id = :id";
            $stmt = $db->prepare($sql_update);
            $stmt->execute([
                ':nombre' => $this->nombre,
                ':puntos' => $this->puntos,
                ':ciudad' => $this->ciudad,
                ':multas' => $this->multas,
                ':estado' => $this->estado,
                ':id'     => $id
            ]);

            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            die("Ha sucedido un error en la base de datos: " . $e->getMessage());
        }
    }
}