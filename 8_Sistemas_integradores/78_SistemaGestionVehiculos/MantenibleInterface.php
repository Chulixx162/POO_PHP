<?php
declare(strict_types=1);

/**
 * Contrato para vehículos que requieren mantenimientos periódicos.
 */
interface MantenibleInterface
{
    public function calcularCostoMantenimiento(): float;

    public function obtenerChecklistMantenimiento(): string;
}
