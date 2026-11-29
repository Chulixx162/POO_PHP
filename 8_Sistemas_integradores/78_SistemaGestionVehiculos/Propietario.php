<?php
declare(strict_types=1);

/**
 * Representa al propietario de uno o más vehículos.
 */
class Propietario
{
    public function __construct(
        private readonly string $documento,
        private readonly string $nombre,
        private readonly string $telefono
    ) {
    }

    public function getDocumento(): string
    {
        return $this->documento;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function getTelefono(): string
    {
        return $this->telefono;
    }
}
