<?php
declare(strict_types=1);

/**
 * Registro histórico de un mantenimiento realizado a un vehículo.
 */
class RegistroMantenimiento
{
    public function __construct(
        private readonly string $fecha,
        private readonly int $kilometraje,
        private readonly string $descripcion,
        private readonly float $costo
    ) {
    }

    public function getKilometraje(): int
    {
        return $this->kilometraje;
    }

    public function obtenerResumen(): string
    {
        return sprintf(
            "[%s | %d km] %s (\$%s)",
            $this->fecha,
            $this->kilometraje,
            $this->descripcion,
            number_format($this->costo, 2, '.', ',')
        );
    }
}
