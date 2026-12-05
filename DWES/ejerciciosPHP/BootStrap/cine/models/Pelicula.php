<?php

class Pelicula {

    private PDO $conexion;

    // Recibimos la conexión de Database (Singleton)
    public function __construct(PDO $conexion) {
        $this->conexion = $conexion;
    }

    // Obtener todas las películas
    public function getAll(): array {

        $sql = "SELECT * FROM peliculas ORDER BY id ASC";

        $consulta = $this->conexion->prepare($sql);
        $consulta->execute();

        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    // Obtener una película por su ID
    public function getById(int $id): array|false {

        $sql = "SELECT * FROM peliculas WHERE id = :id";

        $consulta = $this->conexion->prepare($sql);
        $consulta->bindValue(':id', $id, PDO::PARAM_INT);
        $consulta->execute();

        return $consulta->fetch(PDO::FETCH_ASSOC);
    }

    // Añadir una película
    public function create(string $nombre, string $imagen): bool {

        $sql = "INSERT INTO peliculas (nombre, imagen)
                VALUES (:nombre, :imagen)";

        $consulta = $this->conexion->prepare($sql);

        return $consulta->execute([
            ':nombre' => $nombre,
            ':imagen' => $imagen
        ]);
    }

    // Actualizar una película
    public function update(int $id, string $nombre, string $imagen): bool {

        $sql = "UPDATE peliculas
                SET nombre = :nombre, imagen = :imagen
                WHERE id = :id";

        $consulta = $this->conexion->prepare($sql);

        return $consulta->execute([
            ':id' => $id,
            ':nombre' => $nombre,
            ':imagen' => $imagen
        ]);
    }

    // Eliminar una película
    public function delete(int $id): bool {

        $sql = "DELETE FROM peliculas WHERE id = :id";

        $consulta = $this->conexion->prepare($sql);

        return $consulta->execute([
            ':id' => $id
        ]);
    }
}