<?php
declare(strict_types=1);

/**
 * Representa un departamento de la empresa.
 */
class Departamento
{
    public function __construct(
        private readonly string $codigo,
        private readonly string $nombre
    ) {
    }

    public function getCodigo(): string
    {
        return $this->codigo;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }
}
