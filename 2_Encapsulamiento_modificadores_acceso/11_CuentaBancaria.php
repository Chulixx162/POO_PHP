<?php
declare(strict_types=1);
// Variables y Métodos = camelCase

/**
 * Ejercicio 11: CuentaBancaria
 * Conceptos clave:
 * - Encapsulamiento mediante atributos private para proteger datos sensibles (saldo).
 * - Solo se permite modificar el saldo a través de métodos públicos con validaciones.
 */
class CuentaBancaria
{
    // Atributos privados (encapsulados)
    private string $titular = '';
    private float $saldo = 0.0;

    // Getters y setters
    public function setTitular(string $titular): void
    {
        $this->titular = trim($titular);
    }

    public function getTitular(): string
    {
        return $this->titular;
    }

    // Métodos de operación con validación
    public function depositar(float $monto): string
    {
        if ($monto <= 0) {
            return "Error: El monto a depositar debe ser mayor a 0.";
        }

        $this->saldo += $monto;
        return "Depósito exitoso de $" . number_format($monto, 2) . ". Saldo actual: $" . number_format($this->saldo, 2);
    }

    public function retirar(float $monto): string
    {
        if ($monto <= 0) {
            return "Error: El monto a retirar debe ser mayor a 0.";
        }

        if ($monto > $this->saldo) {
            return "Error: Fondos insuficientes. Saldo disponible: $" . number_format($this->saldo, 2);
        }

        $this->saldo -= $monto;
        return "Retiro exitoso de $" . number_format($monto, 2) . ". Saldo restante: $" . number_format($this->saldo, 2);
    }

    // Método de consulta
    public function consultarSaldo(): float
    {
        return $this->saldo;
    }
}

// Creación de instancia y asignación de valores
$cuenta = new CuentaBancaria();
// $cuenta->titular = 'Andrea Morales';
 $cuenta->setTitular('Andrea Morales');

// Ejecución de pruebas y salida en pantalla
echo "<h3>Cuenta Bancaria de {$cuenta->getTitular()}</h3><br>\n";
echo $cuenta->depositar(500000) . "<br>\n";
echo $cuenta->depositar(-100) . "<br>\n"; // Validación
echo $cuenta->retirar(150000) . "<br>\n";
echo $cuenta->retirar(900000) . "<br>\n"; // Validación fondos insuficientes
echo "Saldo final consultado: $" . number_format($cuenta->consultarSaldo(), 2) . "<br>\n";
