<?php

declare(strict_types=1);

/**
 * Ejercicio 36: Cuenta y CuentaAhorros
 * Especialización de una cuenta bancaria agregando tasa de interés y aplicarInteres().
 */
class Cuenta
{
    // Constructor: inicializa titular y saldo con validación
    public function __construct(
        protected string $titular,
        protected float $saldo = 0.0
    ) {
        if ($saldo < 0) {
            throw new InvalidArgumentException('El saldo inicial no puede ser negativo.');
        }
    }

    // Métodos de operación de la cuenta
    public function depositar(float $monto): void
    {
        if ($monto <= 0) {
            throw new InvalidArgumentException('El monto a depositar debe ser positivo.');
        }
        $this->saldo += $monto;
    }

    public function retirar(float $monto): bool
    {
        if ($monto <= 0 || $monto > $this->saldo) {
            return false;
        }
        $this->saldo -= $monto;
        return true;
    }

    public function getSaldo(): float
    {
        return round($this->saldo, 2);
    }

    public function obtenerResumen(): string
    {
        return sprintf('Titular: %s | Saldo: $%.2f', $this->titular, $this->getSaldo());
    }
}

// Clase hija que hereda de Cuenta
class CuentaAhorros extends Cuenta
{
    // Constructor: llama al constructor padre y define tasa de interés
    public function __construct(
        string $titular,
        float $saldo = 0.0,
        private float $tasaInteres = 0.05
    ) {
        parent::__construct($titular, $saldo);
    }

    // Calcula y abona el interés generado al saldo actual
    public function aplicarInteres(): float
    {
        $interes = round($this->saldo * $this->tasaInteres, 2);
        $this->saldo += $interes;
        return $interes;
    }
}

// Pruebas de Cuenta y CuentaAhorros
$cuentaAhorros = new CuentaAhorros('Lucía Vargas', 1000.0, 0.04);
echo 'Inicial -> ' . $cuentaAhorros->obtenerResumen() . "<br>\n";

$cuentaAhorros->depositar(500.0);
$interesGanado = $cuentaAhorros->aplicarInteres();

echo "Interés aplicado: \${$interesGanado}<br>\n";
echo 'Final -> ' . $cuentaAhorros->obtenerResumen() . "<br>\n";
