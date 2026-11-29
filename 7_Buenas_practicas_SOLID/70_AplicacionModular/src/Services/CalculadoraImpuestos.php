<?php
declare(strict_types=1);

namespace App\Services;

use App\Models\Producto;
use InvalidArgumentException;

/**
 * Servicio para calcular impuestos sobre productos.
 */
// Responsabilidad única: lógica de cálculo de IVA y precio final
class CalculadoraImpuestos
{
    public function __construct(
        private readonly float $porcentajeIva = 19.0
    ) {
        if ($porcentajeIva < 0) {
            throw new InvalidArgumentException('El porcentaje de IVA no puede ser negativo.');
        }
    }

    public function calcularIva(Producto $producto): float
    {
        return $producto->getPrecioBase() * ($this->porcentajeIva / 100);
    }

    public function calcularPrecioFinal(Producto $producto): float
    {
        return $producto->getPrecioBase() + $this->calcularIva($producto);
    }

    public function getPorcentajeIva(): float
    {
        return $this->porcentajeIva;
    }
}
