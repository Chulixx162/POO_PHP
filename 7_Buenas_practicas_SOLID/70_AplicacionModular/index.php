<?php
declare(strict_types=1);

/**
 * Ejercicio 70: Aplicación modular (Espacios de nombres y autoloading PSR-4)
 */
// Carga de autoloader PSR-4 e importación de clases por namespace
require_once __DIR__ . '/autoload.php';

use App\Models\Producto;
use App\Services\CalculadoraImpuestos;

// Flujo principal: instanciación de modelos y cálculo mediante servicio
$productos = [
    new Producto('PRD-001', 'Teclado Mecánico', 280000),
    new Producto('PRD-002', 'Monitor 27 pulgadas', 1250000),
];

$calculadora = new CalculadoraImpuestos(19.0);

echo "<h3>Ejercicio 70: Aplicación Modular (Namespaces y Autoloading)</h3><br>\n";

foreach ($productos as $producto) {
    $iva = $calculadora->calcularIva($producto);
    $total = $calculadora->calcularPrecioFinal($producto);

    echo sprintf(
        "[%s] %s | Base: \$%s | IVA (%.0f%%): \$%s | Total: \$%s<br>\n",
        $producto->getCodigo(),
        $producto->getNombre(),
        number_format($producto->getPrecioBase(), 2, '.', ','),
        $calculadora->getPorcentajeIva(),
        number_format($iva, 2, '.', ','),
        number_format($total, 2, '.', ',')
    );
}
