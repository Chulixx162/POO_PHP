<?php

declare(strict_types=1);

/**
 * Ejercicio 57: Restaurante y pedidos
 * Relación: Colaboración entre objetos.
 * Plato, PedidoMesa, Mesero y Restaurante colaboran entre sí intercambiando mensajes
 * para tomar la orden de una mesa, calcular la cuenta y registrar el servicio.
 */

// Clase componente (asociación con PedidoMesa)
class Plato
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

// Clase contenedora (agregación de Plato)
class PedidoMesa
{
    /** @var Plato[] */
    private array $platos = [];

    public function __construct(
        private int $numeroMesa
    ) {
    }

    public function agregarPlato(Plato $plato): void
    {
        $this->platos[] = $plato;
    }

    public function calcularTotal(): float
    {
        $total = 0.0;
        foreach ($this->platos as $plato) {
            $total += $plato->obtenerPrecio();
        }
        return $total;
    }

    public function obtenerNumeroMesa(): int
    {
        return $this->numeroMesa;
    }

    /** @return Plato[] */
    public function obtenerPlatos(): array
    {
        return $this->platos;
    }
}

// Clase colaboradora (crea instancias de PedidoMesa)
class Mesero
{
    public function __construct(
        private string $nombre
    ) {
    }

    public function tomarPedido(int $mesa, array $platos): PedidoMesa
    {
        $pedido = new PedidoMesa($mesa);
        foreach ($platos as $plato) {
            $pedido->agregarPlato($plato);
        }
        return $pedido;
    }

    public function obtenerNombre(): string
    {
        return $this->nombre;
    }
}

// Clase coordinadora (relación de asociación con PedidoMesa y Mesero)
class Restaurante
{
    /** @var PedidoMesa[] */
    private array $pedidosAtendidos = [];

    public function __construct(
        private string $nombre
    ) {
    }

    public function registrarPedido(PedidoMesa $pedido, Mesero $mesero): void
    {
        $this->pedidosAtendidos[] = $pedido;
        $total = number_format($pedido->calcularTotal(), 2);
        echo "[{$this->nombre}] Mesero {$mesero->obtenerNombre()} registró pedido de Mesa #{$pedido->obtenerNumeroMesa()} | Total: \${$total}<br>\n";
    }
}

// Pruebas e instanciación
$restaurante = new Restaurante('Sabores del Sur');
$mesero = new Mesero('Julián');

$plato1 = new Plato('Bandeja Paisa', 14.50);
$plato2 = new Plato('Limonada Natural', 3.25);

$pedidoMesa4 = $mesero->tomarPedido(4, [$plato1, $plato2]);
$restaurante->registrarPedido($pedidoMesa4, $mesero);
