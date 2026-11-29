<?php
declare(strict_types=1);

/**
 * Ejercicio 64: Sistema de empleados (Principio de Sustitución de Liskov - LSP)
 * Conceptos clave:
 * - Cualquier subclase de Empleado puede sustituir a la clase base sin romper
 *   el contrato ni lanzar excepciones inesperadas.
 * - Todas las subclases implementan calcularPagoMensual() devolviendo un float >= 0.
 */
// Contrato base que todas las subclases deben respetar sin alterar expectativas (LSP)
abstract class Empleado
{
    public function __construct(
        protected readonly string $nombre,
        protected readonly string $documento
    ) {
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function getDocumento(): string
    {
        return $this->documento;
    }

    abstract public function calcularPagoMensual(): float;

    abstract public function obtenerTipoContrato(): string;
}

// Subclases sustituibles entre sí bajo la abstracción Empleado
class EmpleadoTiempoCompleto extends Empleado
{
    public function __construct(
        string $nombre,
        string $documento,
        private readonly float $salarioFijo,
        private readonly float $bono = 0.0
    ) {
        parent::__construct($nombre, $documento);
    }

    public function calcularPagoMensual(): float
    {
        return $this->salarioFijo + $this->bono;
    }

    public function obtenerTipoContrato(): string
    {
        return 'Tiempo Completo';
    }
}

class EmpleadoPorHoras extends Empleado
{
    public function __construct(
        string $nombre,
        string $documento,
        private readonly float $valorHora,
        private readonly int $horasTrabajadas
    ) {
        parent::__construct($nombre, $documento);
    }

    public function calcularPagoMensual(): float
    {
        return $this->valorHora * $this->horasTrabajadas;
    }

    public function obtenerTipoContrato(): string
    {
        return 'Por Horas';
    }
}

class Pasante extends Empleado
{
    public function __construct(
        string $nombre,
        string $documento,
        private readonly float $auxilioTransporte
    ) {
        parent::__construct($nombre, $documento);
    }

    // Cumple el contrato sin lanzar excepciones ni retornar valores inválidos
    public function calcularPagoMensual(): float
    {
        return $this->auxilioTransporte;
    }

    public function obtenerTipoContrato(): string
    {
        return 'Pasantía';
    }
}

// Consumidor polimórfico que opera sobre Empleado sin conocer subclases concretas
class ProcesadorNomina
{
    /** @param Empleado[] $empleados */
    public function calcularTotalNomina(array $empleados): float
    {
        $total = 0.0;
        foreach ($empleados as $empleado) {
            $total += $empleado->calcularPagoMensual();
        }

        return $total;
    }

    /** @param Empleado[] $empleados */
    public function imprimirResumen(array $empleados): void
    {
        foreach ($empleados as $empleado) {
            $pago = number_format($empleado->calcularPagoMensual(), 2, '.', ',');
            echo "{$empleado->getNombre()} ({$empleado->obtenerTipoContrato()}): \${$pago}<br>\n";
        }
        $total = number_format($this->calcularTotalNomina($empleados), 2, '.', ',');
        echo "<strong>Total nómina: \${$total}</strong><br>\n";
    }
}

// --- Demostración ---
$empleados = [
    new EmpleadoTiempoCompleto('Ana Martínez', '101010', 3500000, 400000),
    new EmpleadoPorHoras('Luis Torres', '202020', 45000, 80),
    new Pasante('Sofía Castro', '303030', 650000),
];

echo "<h3>Ejercicio 64: Sistema de Empleados (LSP)</h3><br>\n";
$nomina = new ProcesadorNomina();
$nomina->imprimirResumen($empleados);
