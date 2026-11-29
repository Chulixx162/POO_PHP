<?php
declare(strict_types=1);

/**
 * Representa un producto disponible en la tienda virtual.
 */
class Producto
{
    public function __construct(
        private readonly string $sku,
        private readonly string $nombre,
        private readonly float $precio,
        private int $stock
    ) {
        if ($precio < 0 || $stock < 0) {
            throw new InvalidArgumentException('El precio y el stock no pueden ser negativos.');
        }
    }

    public function getSku(): string
    {
        return $this->sku;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function getPrecio(): float
    {
        return $this->precio;
    }

    public function getStock(): int
    {
        return $this->stock;
    }

    public function descontarStock(int $cantidad): void
    {
        if ($cantidad <= 0 || $cantidad > $this->stock) {
            throw new RuntimeException("Stock insuficiente para '{$this->nombre}'.");
        }
        $this->stock -= $cantidad;
    }
}
