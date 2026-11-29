<?php
declare(strict_types=1);

/**
 * Empleado de planta con salario base, bonificación y deducciones de ley.
 */
class EmpleadoPlanta extends EmpleadoAbstracto
{
    public function __construct(
        string $id,
        string $nombre,
        string $cargo,
        Departamento $departamento,
        private readonly float $salarioBase,
        private readonly float $bonificacion = 0.0
    ) {
        parent::__construct($id, $nombre, $cargo, $departamento);
    }

    public function calcularSalarioNeto(): float
    {
        $deducciones = $this->salarioBase * 0.08;
        return ($this->salarioBase - $deducciones) + $this->bonificacion;
    }

    public function obtenerModalidad(): string
    {
        return 'Planta';
    }
}
