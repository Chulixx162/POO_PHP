<?php
declare(strict_types=1);

/**
 * Representa una comanda asociada a una mesa con control de estados.
 */
class PedidoRestaurante
{
    // Entidades y estado de la comanda
    /** @var array<int, array{plato: Plato, cantidad: int}> */
    private array $items = [];
    private EstadoPedido $estado = EstadoPedido::PENDIENTE;

    public function __construct(
        private readonly string $idPedido,
        private readonly Mesa $mesa
    ) {
        $this->mesa->ocupar();
    }

    public function agregarPlato(Plato $plato, int $cantidad = 1): void
    {
        // Reglas de negocio / validaciones de estado y cantidad
        if ($this->estado !== EstadoPedido::PENDIENTE) {
            throw new RuntimeException('Solo se pueden agregar platos mientras el pedido está pendiente.');
        }
        if ($cantidad <= 0) {
            throw new InvalidArgumentException('La cantidad debe ser mayor a cero.');
        }

        $this->items[] = ['plato' => $plato, 'cantidad' => $cantidad];
    }

    public function avanzarEstado(EstadoPedido $nuevoEstado): void
    {
        $this->estado = $nuevoEstado;
        if ($nuevoEstado === EstadoPedido::ENTREGADO) {
            $this->mesa->liberar();
        }
    }

    public function calcularTotal(): float
    {
        $total = 0.0;
        foreach ($this->items as $item) {
            $total += $item['plato']->getPrecio() * $item['cantidad'];
        }

        return $total;
    }

    public function getEstado(): EstadoPedido
    {
        return $this->estado;
    }

    public function obtenerDetalle(): string
    {
        $lineas = ["<strong>Comanda {$this->idPedido}</strong> (Mesa {$this->mesa->getNumero()}) - Estado: {$this->estado->value}"];
        foreach ($this->items as $item) {
            $sub = $item['plato']->getPrecio() * $item['cantidad'];
            $lineas[] = "- {$item['plato']->getNombre()} x{$item['cantidad']} (\$" . number_format($sub, 2, '.', ',') . ')';
        }
        $lineas[] = "Total: \$" . number_format($this->calcularTotal(), 2, '.', ',');

        return implode("<br>\n", $lineas);
    }
}
