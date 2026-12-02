<?php

declare(strict_types=1);
namespace ejercicio35;

/**
 * Ejercicio 35: Empleado y Gerente
 * Uso de parent::__construct() y parent::calcularSalario() para extender comportamiento.
 */
class Empleado
{
    // Constructor: inicializa nombre y salario base
    public function __construct(
        protected string $nombre,
        protected float $salarioBase
    ) {
    }

    // Método base de cálculo salarial
    public function calcularSalario(): float
    {
        return $this->salarioBase;
    }

    // Método de instancia que usa calcularSalario() polimórficamente
    public function obtenerDetalle(): string
    {
        return sprintf('%s | Salario total: $%.2f', $this->nombre, $this->calcularSalario());
    }
}

// Clase hija que hereda de Empleado
class Gerente extends Empleado
{
    // Constructor: delega al padre con parent:: y agrega bono
    public function __construct(
        string $nombre,
        float $salarioBase,
        private float $bonoGestion
    ) {
        parent::__construct($nombre, $salarioBase);
    }

    // Sobrescritura del método padre sumando el bono con parent::
    #[\Override]
    public function calcularSalario(): float
    {
        return parent::calcularSalario() + $this->bonoGestion;
    }
}

// Pruebas de Empleado y Gerente
$empleado = new Empleado('Pedro Sánchez', 2500000.0);
$gerente = new Gerente('Camila Rojas', 4500000.0, 1200000.0);

echo $empleado->obtenerDetalle() . "<br>\n";
echo $gerente->obtenerDetalle() . "<br>\n";
