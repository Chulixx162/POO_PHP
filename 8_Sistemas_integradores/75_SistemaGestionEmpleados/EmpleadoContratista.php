<?php
declare(strict_types=1);

/**
 * Empleado contratista pagado por horas ejecutadas.
 */
class EmpleadoContratista extends EmpleadoAbstracto
{
    public function __construct(
        string $id,
        string $nombre,
        string $cargo,
        Departamento $departamento,
        private readonly float $tarifaHora,
        private readonly int $horasMes
    ) {
        parent::__construct($id, $nombre, $cargo, $departamento);
    }

    public function calcularSalarioNeto(): float
    {
        return $this->tarifaHora * $this->horasMes;
    }

    public function obtenerModalidad(): string
    {
        return 'Contratista';
    }
}
