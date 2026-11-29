<?php
declare(strict_types=1);

namespace ProyectosApp\Models;

/**
 * Integrante del equipo de proyecto.
 */
class Integrante
{
    public function __construct(
        private readonly string $id,
        private readonly string $nombre,
        private readonly string $rol
    ) {
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function getRol(): string
    {
        return $this->rol;
    }
}
