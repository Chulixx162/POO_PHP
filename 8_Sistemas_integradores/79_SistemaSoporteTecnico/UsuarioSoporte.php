<?php
declare(strict_types=1);

/**
 * Representa al usuario que reporta una incidencia.
 */
class UsuarioSoporte
{
    public function __construct(
        private readonly string $id,
        private readonly string $nombre,
        private readonly string $area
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

    public function getArea(): string
    {
        return $this->area;
    }
}
