<?php

declare(strict_types=1);

/**
 * Ejercicio 49: Descuentos por cliente
 * Patrón: Polimorfismo.
 * Cada tipo de cliente (Regular, VIP, Corporativo) implementa su propia política
 * de descuento heredando de una base común para calcular el precio final.
 */

// Clase base abstracta
abstract class ClienteBase
{
    public function __construct(
        protected string $nombre
    ) {
    }

    abstract public function obtenerPorcentajeDescuento(): float;

    public function calcularPrecioFinal(float $precioOriginal): float
    {
        $descuento = $precioOriginal * $this->obtenerPorcentajeDescuento();
        return $precioOriginal - $descuento;
    }

    public function obtenerNombre(): string
    {
        return $this->nombre;
    }
}

// Implementación concreta
class ClienteRegular extends ClienteBase
{
    public function obtenerPorcentajeDescuento(): float
    {
        return 0.05; // 5%
    }
}

// Implementación concreta
class ClienteVIP extends ClienteBase
{
    public function obtenerPorcentajeDescuento(): float
    {
        return 0.20; // 20%
    }
}

// Implementación concreta
class ClienteCorporativo extends ClienteBase
{
    public function obtenerPorcentajeDescuento(): float
    {
        return 0.30; // 30%
    }
}

// Pruebas e instanciación
$montoCompra = 500.00;
/** @var ClienteBase[] $clientes */
$clientes = [
    new ClienteRegular('Juan Pérez'),
    new ClienteVIP('Sofía Martínez'),
    new ClienteCorporativo('TechCorp S.A.'),
];

echo "Precio base de la compra: \$" . number_format($montoCompra, 2) . "<br>\n";
foreach ($clientes as $cliente) {
    $pct = $cliente->obtenerPorcentajeDescuento() * 100;
    $final = number_format($cliente->calcularPrecioFinal($montoCompra), 2);
    $tipo = get_class($cliente);
    echo "{$cliente->obtenerNombre()} ({$tipo} - {$pct}% dto.) -> Total a pagar: \${$final}<br>\n";
}
