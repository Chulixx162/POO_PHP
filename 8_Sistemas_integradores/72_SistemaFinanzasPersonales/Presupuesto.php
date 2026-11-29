<?php
declare(strict_types=1);

/**
 * Controla el tope máximo de gasto para una categoría.
 */
class Presupuesto
{
    public function __construct(
        private readonly string $categoria,
        private readonly float $limiteMensual
    ) {
        // Reglas de negocio / validaciones del límite mensual
        if ($limiteMensual <= 0) {
            throw new InvalidArgumentException('El límite del presupuesto debe ser mayor a cero.');
        }
    }

    public function getCategoria(): string
    {
        return $this->categoria;
    }

    public function getLimiteMensual(): float
    {
        return $this->limiteMensual;
    }

    public function excedido(float $gastoAcumulado): bool
    {
        return $gastoAcumulado > $this->limiteMensual;
    }
}
