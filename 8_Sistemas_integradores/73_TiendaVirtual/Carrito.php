<?php
declare(strict_types=1);

/**
 * Carrito de compras compuesto por objetos ItemCarrito.
 */
class Carrito
{
    /** @var array<string, ItemCarrito> */
    private array $items = [];

    public function agregarProducto(Producto $producto, int $cantidad): void
    {
        $sku = $producto->getSku();
        $cantidadTotal = isset($this->items[$sku])
            ? $this->items[$sku]->getCantidad() + $cantidad
            : $cantidad;

        // Reglas de negocio / validaciones de stock disponible
        if ($cantidadTotal > $producto->getStock()) {
            throw new RuntimeException("Stock insuficiente para '{$producto->getNombre()}'.");
        }

        if (isset($this->items[$sku])) {
            $this->items[$sku]->aumentarCantidad($cantidad);
        } else {
            $this->items[$sku] = new ItemCarrito($producto, $cantidad);
        }
    }

    /** @return ItemCarrito[] */
    public function getItems(): array
    {
        return array_values($this->items);
    }

    public function calcularSubtotal(): float
    {
        $total = 0.0;
        foreach ($this->items as $item) {
            $total += $item->calcularSubtotal();
        }

        return $total;
    }

    public function estaVacio(): bool
    {
        return $this->items === [];
    }
}
