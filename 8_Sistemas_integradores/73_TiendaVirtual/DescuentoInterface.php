<?php
declare(strict_types=1);

/**
 * Estrategia polimórfica de cálculo de descuentos.
 */
interface DescuentoInterface
{
    public function aplicar(float $subtotal): float;

    public function obtenerDescripcion(): string;
}

class SinDescuento implements DescuentoInterface
{
    public function aplicar(float $subtotal): float
    {
        return $subtotal;
    }

    public function obtenerDescripcion(): string
    {
        return 'Sin descuento';
    }
}

class DescuentoPorcentaje implements DescuentoInterface
{
    public function __construct(
        private readonly float $porcentaje
    ) {
        if ($porcentaje < 0 || $porcentaje > 100) {
            throw new InvalidArgumentException('Porcentaje de descuento inválido.');
        }
    }

    public function aplicar(float $subtotal): float
    {
        return $subtotal * (1 - ($this->porcentaje / 100));
    }

    public function obtenerDescripcion(): string
    {
        return "Descuento del {$this->porcentaje}%";
    }
}
