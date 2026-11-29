<?php
declare(strict_types=1);

/**
 * Representa un pedido confirmado a partir de un carrito y un cliente.
 */
class Pedido
{
    // Entidades y estado del pedido confirmado
    /** @var ItemCarrito[] */
    private array $items;
    private float $subtotal;
    private float $totalFinal;

    public function __construct(
        private readonly string $numeroPedido,
        private readonly Cliente $cliente,
        Carrito $carrito,
        private readonly DescuentoInterface $estrategiaDescuento
    ) {
        // Reglas de negocio / validaciones de carrito y descuento de stock
        if ($carrito->estaVacio()) {
            throw new RuntimeException('No se puede generar un pedido con el carrito vacío.');
        }

        $this->items = $carrito->getItems();
        foreach ($this->items as $item) {
            $item->getProducto()->descontarStock($item->getCantidad());
        }

        $this->subtotal = $carrito->calcularSubtotal();
        $this->totalFinal = $this->estrategiaDescuento->aplicar($this->subtotal);
    }

    public function generarResumen(): string
    {
        $lineas = [
            "<strong>Pedido {$this->numeroPedido}</strong> - Cliente: {$this->cliente->getNombre()} ({$this->cliente->getCorreo()})",
        ];

        foreach ($this->items as $item) {
            $lineas[] = sprintf(
                "- %s x%d = \$%s",
                $item->getProducto()->getNombre(),
                $item->getCantidad(),
                number_format($item->calcularSubtotal(), 2, '.', ',')
            );
        }

        $lineas[] = "Subtotal: \$" . number_format($this->subtotal, 2, '.', ',');
        $lineas[] = "Promoción: {$this->estrategiaDescuento->obtenerDescripcion()}";
        $lineas[] = "<strong>Total a pagar: \$" . number_format($this->totalFinal, 2, '.', ',') . "</strong>";

        return implode("<br>\n", $lineas);
    }
}
