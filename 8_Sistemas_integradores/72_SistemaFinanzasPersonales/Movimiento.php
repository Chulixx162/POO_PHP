<?php
declare(strict_types=1);

/**
 * Representa un ingreso o gasto individual.
 */
class Movimiento
{
    public function __construct(
        private readonly TipoMovimiento $tipo,
        private readonly string $categoria,
        private readonly string $descripcion,
        private readonly float $monto,
        private readonly string $fecha
    ) {
        if ($monto <= 0) {
            throw new InvalidArgumentException('El monto del movimiento debe ser positivo.');
        }
    }

    public function getTipo(): TipoMovimiento
    {
        return $this->tipo;
    }

    public function getCategoria(): string
    {
        return $this->categoria;
    }

    public function getDescripcion(): string
    {
        return $this->descripcion;
    }

    public function getMonto(): float
    {
        return $this->monto;
    }

    public function getFecha(): string
    {
        return $this->fecha;
    }
}
