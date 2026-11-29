<?php

declare(strict_types=1);

/**
 * Ejercicio 43: Sistema de pagos
 * Patrón: Abstracción y polimorfismo.
 * La clase abstracta MetodoPago define la estructura común y obliga a las subclases
 * a implementar procesarPago(float $monto) con su lógica particular.
 */

// Clase base abstracta
abstract class MetodoPago
{
    public function __construct(
        protected string $titular
    ) {
    }

    abstract public function procesarPago(float $monto): string;

    public function generarComprobante(float $monto): string
    {
        $resultado = $this->procesarPago($monto);
        return "Titular: {$this->titular} | {$resultado}";
    }
}

// Implementación concreta
class TarjetaCredito extends MetodoPago
{
    public function __construct(
        string $titular,
        private string $ultimosDigitos
    ) {
        parent::__construct($titular);
    }

    public function procesarPago(float $monto): string
    {
        $comision = $monto * 0.03;
        $total = $monto + $comision;
        return "Pago con Tarjeta (****{$this->ultimosDigitos}) por \$" . number_format($total, 2) . " (incluye 3% de comisión).";
    }
}

// Implementación concreta
class PayPal extends MetodoPago
{
    public function __construct(
        string $titular,
        private string $correo
    ) {
        parent::__construct($titular);
    }

    public function procesarPago(float $monto): string
    {
        return "Pago vía PayPal ({$this->correo}) aprobado por \$" . number_format($monto, 2) . ".";
    }
}

// Implementación concreta
class Transferencia extends MetodoPago
{
    public function __construct(
        string $titular,
        private string $banco,
        private string $numeroCuenta
    ) {
        parent::__construct($titular);
    }

    public function procesarPago(float $monto): string
    {
        return "Transferencia desde {$this->banco} (Cuenta {$this->numeroCuenta}) por \$" . number_format($monto, 2) . " ejecutada.";
    }
}

// Pruebas e instanciación
/** @var MetodoPago[] $metodos */
$metodos = [
    new TarjetaCredito('Ana Gómez', '4821'),
    new PayPal('Carlos Ruiz', 'carlos@correo.com'),
    new Transferencia('Laura Díaz', 'Banco Central', '001-984512'),
];

foreach ($metodos as $metodo) {
    echo $metodo->generarComprobante(150.00) . "<br>\n";
}
