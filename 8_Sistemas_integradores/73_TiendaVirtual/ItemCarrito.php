<?php
declare(strict_types=1);

/**
 * Línea de producto y cantidad dentro del carrito.
 */
class ItemCarrito
{
    public function __construct(
        private readonly Producto $producto,
        private int $cantidad
    ) {
        if ($cantidad <= 0) {
            throw new InvalidArgumentException('La cantidad debe ser mayor a cero.');
        }
    }

    public function getProducto(): Producto
    {
        return $this->producto;
    }

    public function getCantidad(): int
    {
        return $this->cantidad;
    }

    public function aumentarCantidad(int $cantidad): void
    {
        if ($cantidad <= 0) {
            throw new InvalidArgumentException('La cantidad a agregar debe ser positiva.');
        }
        $this->cantidad += $cantidad;
    }

    public function calcularSubtotal(): float
    {
        return $this->producto->getPrecio() * $this->cantidad;
    }
}
