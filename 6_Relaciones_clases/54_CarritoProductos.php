<?php

declare(strict_types=1);

/**
 * Ejercicio 54: Carrito y productos
 * Relación: Composición (Carrito -> ItemCarrito) y Asociación (ItemCarrito -> Producto).
 * El Carrito crea y posee sus ItemCarrito internamente; cada ítem referencia
 * un Producto externo para calcular su subtotal y el total general del carrito.
 */

// Clase independiente (asociación con ItemCarrito)
class Producto
{
    public function __construct(
        private string $nombre,
        private float $precioUnitario
    ) {
    }

    public function obtenerNombre(): string
    {
        return $this->nombre;
    }

    public function obtenerPrecioUnitario(): float
    {
        return $this->precioUnitario;
    }
}

// Clase componente (composición con Carrito, asociación con Producto)
class ItemCarrito
{
    public function __construct(
        private Producto $producto,
        private int $cantidad
    ) {
    }

    public function calcularSubtotal(): float
    {
        return $this->producto->obtenerPrecioUnitario() * $this->cantidad;
    }

    public function describir(): string
    {
        $subtotal = number_format($this->calcularSubtotal(), 2);
        return "{$this->producto->obtenerNombre()} x{$this->cantidad} = \${$subtotal}";
    }
}

// Clase contenedora (composición con ItemCarrito)
class Carrito
{
    /** @var ItemCarrito[] */
    private array $items = [];

    /**
     * Composición: el Carrito instancia y gestiona el ItemCarrito internamente.
     */
    public function agregarProducto(Producto $producto, int $cantidad): void
    {
        if ($cantidad <= 0) {
            return;
        }
        $this->items[] = new ItemCarrito($producto, $cantidad);
    }

    public function calcularTotal(): float
    {
        $total = 0.0;
        foreach ($this->items as $item) {
            $total += $item->calcularSubtotal();
        }
        return $total;
    }

    public function mostrarResumen(): void
    {
        echo "Resumen del Carrito:<br>\n";
        foreach ($this->items as $item) {
            echo "- {$item->describir()}<br>\n";
        }
        echo "Total a pagar: \$" . number_format($this->calcularTotal(), 2) . "<br>\n";
    }
}

// Pruebas e instanciación
$laptop = new Producto('Laptop Pro', 1200.00);
$mouse = new Producto('Mouse Inalámbrico', 35.50);

$carrito = new Carrito();
$carrito->agregarProducto($laptop, 1);
$carrito->agregarProducto($mouse, 2);

$carrito->mostrarResumen();
