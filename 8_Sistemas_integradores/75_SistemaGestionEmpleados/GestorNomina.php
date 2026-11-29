<?php
declare(strict_types=1);

/**
 * Servicio de nómina que depende de la abstracción EmpleadoAbstracto (DIP y OCP).
 */
class GestorNomina
{
    // Entidades y estado de empleados registrados
    /** @var EmpleadoAbstracto[] */
    private array $empleados = [];

    public function agregarEmpleado(EmpleadoAbstracto $empleado): void
    {
        $this->empleados[] = $empleado;
    }

    // Reglas de negocio / cálculo polimórfico del costo total de nómina
    public function calcularCostoTotal(): float
    {
        $total = 0.0;
        foreach ($this->empleados as $empleado) {
            $total += $empleado->calcularSalarioNeto();
        }

        return $total;
    }

    /** @return string[] */
    public function generarReporte(): array
    {
        $reporte = [];
        foreach ($this->empleados as $empleado) {
            $reporte[] = sprintf(
                "[%s] %s - %s (%s | %s): \$%s",
                $empleado->getId(),
                $empleado->getNombre(),
                $empleado->getCargo(),
                $empleado->getDepartamento()->getNombre(),
                $empleado->obtenerModalidad(),
                number_format($empleado->calcularSalarioNeto(), 2, '.', ',')
            );
        }

        return $reporte;
    }
}
