<?php
require_once __DIR__ . '/../core/Conexion.php';
class Estado {
    public const ESTADOS = ['activo', 'suspendido'];

    public function __construct(
        private ?int $id,
        private string $titulo,
        private string $descripcion,
        private string $estado = 'activo',
        private ?string $fechaCreacion = null
    ) { 
        $this->setEstado($estado);
    }

    // getter: solo lectura
    public function getId(): int {
        return $this->id;
    }

    public function getTitulo(): string {
        return $this->titulo;
    }

    public function getDescripcion(): string {
        return $this->descripcion;
    }

    public function getFechaCreacion(): ?string {
        return $this->fechaCreacion;
    }

    public function getEstado(): string {
        return $this->estado;
    }

    // setter: el único camino para cambiar la prioridad, y comprueba que es válida
    public function setEstado(string $estado): void {
        if (!in_array($estado, self::ESTADOS, true)) {
            throw new InvalidArgumentException("Estado no válido: $estado");
        }
        $this->estado = $estado;
    }

    // método con lógica de negocio: la vista no tiene que saber la regla
    public function estaActivo(): bool {
        return $this->estado === 'activo';
    }
}