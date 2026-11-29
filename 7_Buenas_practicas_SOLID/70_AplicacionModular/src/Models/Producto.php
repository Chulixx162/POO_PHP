<?php
declare(strict_types=1);

namespace App\Models;

use InvalidArgumentException;

/**
 * Modelo Producto perteneciente al módulo App\Models.
 */
// Responsabilidad única: entidad inmutable con validación en constructor
class Producto
{
    public function __construct(
        private readonly string $codigo,
        private readonly string $nombre,
        private readonly float $precioBase
    ) {
        if ($precioBase < 0) {
            throw new InvalidArgumentException('El precio base no puede ser negativo.');
        }
    }

    public function getCodigo(): string
    {
        return $this->codigo;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function getPrecioBase(): float
    {
        return $this->precioBase;
    }
}
