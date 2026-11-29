<?php

declare(strict_types=1);

/**
 * Ejercicio 60: Sistema de ventas
 * Relación: Relaciones múltiples (Asociación y Composición).
 * Venta se asocia con un Cliente y un Vendedor, y se compone de múltiples
 * DetalleVenta que a su vez referencian a Producto para calcular totales.
 */

// Clase independiente (relación de asociación con Venta)
class ClienteVenta
{
    public function __construct(
        private string $nombre,
        private string $documento
    ) {
    }

    public function obtenerNombre(): string
    {
        return $this->nombre;
    }

    public function obtenerDocumento(): string
    {
        return $this->documento;
    }
}

// Clase independiente (relación de asociación con Venta)
class Vendedor
{
    public function __construct(
        private string $nombre,
        private string $codigoEmpleado
    ) {
    }

    public function obtenerNombre(): string
    {
        return $this->nombre;
    }

    public function obtenerCodigo(): string
    {
        return $this->codigoEmpleado;
    }
}

// Clase independiente (relación de asociación con DetalleVenta)
class ProductoVenta
{
    public function __construct(
        private string $nombre,
        private float $precio
    ) {
    }

    public function obtenerNombre(): string
    {
        return $this->nombre;
    }

    public function obtenerPrecio(): float
    {
        return $this->precio;
    }
}

// Clase componente (composición con Venta, asociación con ProductoVenta)
class DetalleVenta
{
    public function __construct(
        private ProductoVenta $producto,
        private int $cantidad
    ) {
    }

    public function calcularSubtotal(): float
    {
        return $this->producto->obtenerPrecio() * $this->cantidad;
    }

    public function describir(): string
    {
        $subtotal = number_format($this->calcularSubtotal(), 2);
        return "{$this->producto->obtenerNombre()} x{$this->cantidad} -> \${$subtotal}";
    }
}

// Clase contenedora (asociación con ClienteVenta y Vendedor; composición con DetalleVenta)
class Venta
{
    /** @var DetalleVenta[] */
    private array $detalles = [];

    public function __construct(
        private int $numeroFactura,
        private ClienteVenta $cliente,
        private Vendedor $vendedor
    ) {
    }

    public function agregarProducto(ProductoVenta $producto, int $cantidad): void
    {
        if ($cantidad <= 0) {
            return;
        }
        $this->detalles[] = new DetalleVenta($producto, $cantidad);
    }

    public function calcularTotal(): float
    {
        $total = 0.0;
        foreach ($this->detalles as $detalle) {
            $total += $detalle->calcularSubtotal();
        }
        return $total;
    }

    public function imprimirFactura(): void
    {
        echo "Factura #{$this->numeroFactura}<br>\n";
        echo "Cliente: {$this->cliente->obtenerNombre()} (Doc: {$this->cliente->obtenerDocumento()})<br>\n";
        echo "Vendedor: {$this->vendedor->obtenerNombre()} (Cód: {$this->vendedor->obtenerCodigo()})<br>\n";
        echo "Detalles:<br>\n";
        foreach ($this->detalles as $detalle) {
            echo "- {$detalle->describir()}<br>\n";
        }
        echo "TOTAL VENTA: \$" . number_format($this->calcularTotal(), 2) . "<br>\n";
    }
}

// Pruebas e instanciación
$cliente = new ClienteVenta('Elena Navarro', 'CC 10203040');
$vendedor = new Vendedor('Roberto Gómez', 'V-09');
$prod1 = new ProductoVenta('Monitor 27"', 320.00);
$prod2 = new ProductoVenta('Teclado Mecánico', 85.00);

$venta = new Venta(10045, $cliente, $vendedor);
$venta->agregarProducto($prod1, 1);
$venta->agregarProducto($prod2, 2);

$venta->imprimirFactura();
