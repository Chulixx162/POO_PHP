<?php
declare(strict_types=1);

/**
 * Ejercicio 73: Tienda Virtual
 */
// Carga de dependencias
require_once __DIR__ . '/Producto.php';
require_once __DIR__ . '/Cliente.php';
require_once __DIR__ . '/ItemCarrito.php';
require_once __DIR__ . '/Carrito.php';
require_once __DIR__ . '/DescuentoInterface.php';
require_once __DIR__ . '/Pedido.php';

// Flujo principal de demostración: catálogo, carrito y pedido con descuento
$laptop = new Producto('SKU-10', 'Portátil Pro 14', 3800000, 5);
$mouse = new Producto('SKU-20', 'Mouse Inalámbrico', 95000, 12);

$cliente = new Cliente('CLI-01', 'Daniela Rojas', 'daniela@correo.com');

$carrito = new Carrito();
$carrito->agregarProducto($laptop, 1);
$carrito->agregarProducto($mouse, 2);

$pedido = new Pedido('PED-2026-001', $cliente, $carrito, new DescuentoPorcentaje(10));

echo "<h3>Ejercicio 73: Tienda Virtual</h3><br>\n";
echo $pedido->generarResumen() . "<br>\n";
echo "<br>Stock restante de {$laptop->getNombre()}: {$laptop->getStock()}<br>\n";
echo "Stock restante de {$mouse->getNombre()}: {$mouse->getStock()}<br>\n";
