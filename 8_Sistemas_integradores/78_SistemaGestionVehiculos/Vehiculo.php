<?php
declare(strict_types=1);

/**
 * Clase base abstracta para vehículos con composición de Propietario e historial.
 */
abstract class Vehiculo implements MantenibleInterface
{
    // Entidades y estado del historial de mantenimientos
    /** @var RegistroMantenimiento[] */
    private array $mantenimientos = [];

    public function __construct(
        protected readonly string $placa,
        protected readonly string $marca,
        protected readonly int $anio,
        protected readonly Propietario $propietario,
        protected int $kilometraje = 0
    ) {
    }

    public function getPlaca(): string
    {
        return $this->placa;
    }

    public function getMarca(): string
    {
        return $this->marca;
    }

    public function getAnio(): int
    {
        return $this->anio;
    }

    public function getPropietario(): Propietario
    {
        return $this->propietario;
    }

    public function registrarMantenimiento(RegistroMantenimiento $registro): void
    {
        $this->mantenimientos[] = $registro;
        if ($registro->getKilometraje() > $this->kilometraje) {
            $this->kilometraje = $registro->getKilometraje();
        }
    }

    /** @return RegistroMantenimiento[] */
    public function getMantenimientos(): array
    {
        return $this->mantenimientos;
    }

    abstract public function obtenerTipo(): string;
}
