<?php
declare(strict_types=1);

/**
 * Subclase Motocicleta.
 */
class Motocicleta extends Vehiculo
{
    public function __construct(
        string $placa,
        string $marca,
        int $anio,
        Propietario $propietario,
        int $kilometraje,
        private readonly int $cilindraje
    ) {
        parent::__construct($placa, $marca, $anio, $propietario, $kilometraje);
    }

    public function obtenerTipo(): string
    {
        return "Motocicleta ({$this->cilindraje} cc)";
    }

    public function calcularCostoMantenimiento(): float
    {
        return 160000.0;
    }

    public function obtenerChecklistMantenimiento(): string
    {
        return 'Cambio de aceite, tensión de cadena y revisión de kit de arrastre';
    }
}
