<?php
declare(strict_types=1);

/**
 * Ejercicio 74: Sistema de Restaurante
 */
// Carga de dependencias
require_once __DIR__ . '/EstadoPedido.php';
require_once __DIR__ . '/Plato.php';
require_once __DIR__ . '/Mesa.php';
require_once __DIR__ . '/PedidoRestaurante.php';

// Flujo principal de demostración: comanda, mesa y transición de estados
$bandeja = new Plato('P01', 'Bandeja Paisa', 38000, 'Fuerte');
$limonada = new Plato('B02', 'Limonada de Coco', 12000, 'Bebida');

$mesa4 = new Mesa(4, 4);
$pedido = new PedidoRestaurante('CMD-104', $mesa4);
$pedido->agregarPlato($bandeja, 2);
$pedido->agregarPlato($limonada, 2);

echo "<h3>Ejercicio 74: Sistema de Restaurante</h3><br>\n";
echo $pedido->obtenerDetalle() . "<br>\n";
echo "Mesa {$mesa4->getNumero()} ocupada: " . ($mesa4->estaOcupada() ? 'Sí' : 'No') . "<br>\n";

$pedido->avanzarEstado(EstadoPedido::EN_PREPARACION);
echo "<br>Estado actualizado: {$pedido->getEstado()->value}<br>\n";

$pedido->avanzarEstado(EstadoPedido::LISTO);
echo "Estado actualizado: {$pedido->getEstado()->value}<br>\n";

$pedido->avanzarEstado(EstadoPedido::ENTREGADO);
echo "Estado actualizado: {$pedido->getEstado()->value}<br>\n";
echo "Mesa {$mesa4->getNumero()} ocupada tras entrega: " . ($mesa4->estaOcupada() ? 'Sí' : 'No') . "<br>\n";
