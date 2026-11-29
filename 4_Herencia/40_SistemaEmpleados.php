<?php

declare(strict_types=1);

/**
 * Ejercicio 40: Sistema de empleados
 * Jerarquía de herencia: Empleado -> EmpleadoTiempoCompleto / EmpleadoPorHoras / Contratista.
 */
class EmpleadoBase
{
    // Constructor: inicializa nombre y cargo del empleado base
    public function __construct(
        protected string $nombre,
        protected string $cargo
    ) {
    }

    // Método base de cálculo de pago
    public function calcularPago(): float
    {
        return 0.0;
    }

    // Método común que formatea la colilla usando calcularPago()
    public function generarColilla(): string
    {
        return sprintf('%s (%s) -> Pago: $%.2f', $this->nombre, $this->cargo, $this->calcularPago());
    }
}

// Clase hija que hereda de EmpleadoBase
class EmpleadoTiempoCompleto extends EmpleadoBase
{
    // Constructor: delega al padre con parent:: y agrega salario y auxilio
    public function __construct(
        string $nombre,
        string $cargo,
        private float $salarioMensual,
        private float $auxilioTransporte = 162000.0
    ) {
        parent::__construct($nombre, $cargo);
    }

    // Sobrescritura del método padre
    #[\Override]
    public function calcularPago(): float
    {
        return round($this->salarioMensual + $this->auxilioTransporte, 2);
    }
}

// Clase hija que hereda de EmpleadoBase
class EmpleadoPorHoras extends EmpleadoBase
{
    // Constructor: delega al padre con parent:: y agrega tarifa y horas
    public function __construct(
        string $nombre,
        string $cargo,
        private float $valorHora,
        private int $horasTrabajadas
    ) {
        parent::__construct($nombre, $cargo);
    }

    // Sobrescritura del método padre
    #[\Override]
    public function calcularPago(): float
    {
        return round($this->valorHora * $this->horasTrabajadas, 2);
    }
}

// Clase hija que hereda de EmpleadoBase
class Contratista extends EmpleadoBase
{
    // Constructor: delega al padre con parent:: y agrega contrato y retención
    public function __construct(
        string $nombre,
        string $cargo,
        private float $valorContrato,
        private float $retencionPorcentaje = 0.10
    ) {
        parent::__construct($nombre, $cargo);
    }

    // Sobrescritura del método padre
    #[\Override]
    public function calcularPago(): float
    {
        $retencion = $this->valorContrato * $this->retencionPorcentaje;
        return round($this->valorContrato - $retencion, 2);
    }
}

// Pruebas del sistema de empleados
$nomina = [
    new EmpleadoTiempoCompleto('Elena Castro', 'Desarrolladora Backend', 3800000.0),
    new EmpleadoPorHoras('Mateo Silva', 'Soporte Técnico', 45000.0, 96),
    new Contratista('Valeria Ortiz', 'Consultora UX', 5000000.0, 0.11),
];

foreach ($nomina as $empleado) {
    echo $empleado->generarColilla() . "<br>\n";
}
