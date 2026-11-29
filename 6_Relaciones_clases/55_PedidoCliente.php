<?php

declare(strict_types=1);

/**
 * Ejercicio 55: Pedido y cliente
 * Relación: Asociación.
 * Un Pedido está asociado a un Cliente existente para conocer a quién pertenece
 * y a qué dirección o correo debe notificarse.
 */

// Clase independiente (asociación)
class Cliente
{
    public function __construct(
        private string $id,
        private string $nombre,
        private string $correo
    ) {
    }

    public function obtenerId(): string
    {
        return $this->id;
    }

    public function obtenerNombre(): string
    {
        return $this->nombre;
    }

    public function obtenerCorreo(): string
    {
        return $this->correo;
    }
}

// Relación de asociación con Cliente
class Pedido
{
    private string $estado = 'Pendiente';

    public function __construct(
        private int $numeroPedido,
        private Cliente $cliente,
        private float $montoTotal
    ) {
    }

    public function confirmar(): void
    {
        $this->estado = 'Confirmado';
    }

    public function obtenerDetalle(): string
    {
        $monto = number_format($this->montoTotal, 2);
        return "Pedido #{$this->numeroPedido} | Cliente: {$this->cliente->obtenerNombre()} ({$this->cliente->obtenerCorreo()}) | Total: \${$monto} | Estado: {$this->estado}";
    }
}

// Pruebas e instanciación
$cliente = new Cliente('C-104', 'Valentina Rojas', 'valentina@correo.com');
$pedido = new Pedido(5021, $cliente, 249.90);

echo $pedido->obtenerDetalle() . "<br>\n";
$pedido->confirmar();
echo $pedido->obtenerDetalle() . "<br>\n";
