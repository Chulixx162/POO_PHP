<?php
declare(strict_types=1);

/**
 * Subclase Automóvil.
 */
class Automovil extends Vehiculo
{
    public function __construct(
        string $placa,
        string $marca,
        int $anio,
        Propietario $propietario,
        int $kilometraje,
        private readonly int $puertas
    ) {
        parent::__construct($placa, $marca, $anio, $propietario, $kilometraje);
    }

    public function obtenerTipo(): string
    {
        return "Automóvil ({$this->puertas} puertas)";
    }

    public function calcularCostoMantenimiento(): float
    {
        return 380000.0;
    }

    public function obtenerChecklistMantenimiento(): string
    {
        return 'Cambio de aceite, alineación, balanceo y revisión de frenos';
    }
}
