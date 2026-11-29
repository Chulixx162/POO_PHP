<?php
declare(strict_types=1);
namespace ejercicio4;
/**
 * Ejercicio 04: Clase Producto
 * Conceptos clave:
 * - Atributos públicos de un objeto y modificación de su estado mediante métodos.
 * - Uso de $this->propiedad para leer y actualizar el estado de la instancia.
 */
class Producto
{
    // Propiedades (estado del objeto)
    public string $nombre = '';
    public float $precio = 0.0;
    public int $stock = 0;

    // Método de consulta de información
    public function mostrarInfo(): string
    {
        return "Producto: {$this->nombre} | Precio: $" . number_format($this->precio, 2) . " | Stock: {$this->stock} unidades";
    }

    // Métodos de actualización de estado
    public function aplicarDescuento(float $porcentaje): string
    {
        if ($porcentaje <= 0 || $porcentaje >= 100) {
            return "Descuento inválido ({$porcentaje}%). Debe estar entre 1% y 99%.";
        }

        $descuento = $this->precio * ($porcentaje / 100);
        $this->precio -= $descuento;

        return "Descuento del {$porcentaje}% aplicado. Nuevo precio: $" . number_format($this->precio, 2);
    }

    public function actualizarStock(int $cantidad): string
    {
        if ($this->stock + $cantidad < 0) {
            return "No hay suficiente stock para retirar " . abs($cantidad) . " unidades.";
        }

        $this->stock += $cantidad;
        return "Stock actualizado. Nuevo stock de {$this->nombre}: {$this->stock} unidades.";
    }
}

// Creación de instancia y asignación de valores
$producto = new Producto();
$producto->nombre = 'Teclado Mecánico';
$producto->precio = 250000.0;
$producto->stock = 15;

// Ejecución de pruebas y salida en pantalla
echo "<h3>Gestión de Producto</h3><br>\n";
echo $producto->mostrarInfo() . "<br>\n";
echo $producto->aplicarDescuento(10) . "<br>\n";
echo $producto->actualizarStock(5) . "<br>\n";
echo $producto->actualizarStock(-8) . "<br>\n";
echo $producto->actualizarStock(-50) . "<br>\n";
echo $producto->mostrarInfo() . "<br>\n";
