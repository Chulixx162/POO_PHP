<?php
declare(strict_types=1);

/**
 * Ejercicio 16: Inventario
 * Conceptos clave:
 * - Control estricto de cantidades mediante propiedades privadas.
 * - Prevención de stock negativo y alertas basadas en stockMinimo.
 */
class Inventario
{
    // Atributos privados (encapsulados)
    private string $producto = '';
    private int $stock = 0;
    private int $stockMinimo = 5;

    // Getters y setters con validación
    public function setProducto(string $producto): void
    {
        $this->producto = trim($producto);
    }

    public function getProducto(): string
    {
        return $this->producto;
    }

    public function setStockMinimo(int $minimo): string
    {
        if ($minimo < 0) {
            return "Error: El stock mínimo no puede ser negativo.";
        }
        $this->stockMinimo = $minimo;
        return "Stock mínimo configurado en {$this->stockMinimo} unidades.";
    }

    public function getStock(): int
    {
        return $this->stock;
    }

    // Métodos de movimiento de stock con validación
    public function ingresarStock(int $cantidad): string
    {
        if ($cantidad <= 0) {
            return "Error: La cantidad a ingresar debe ser mayor a 0.";
        }

        $this->stock += $cantidad;
        return "Ingreso de {$cantidad} unidades de {$this->producto}. Stock actual: {$this->stock}.";
    }

    public function retirarStock(int $cantidad): string
    {
        if ($cantidad <= 0) {
            return "Error: La cantidad a retirar debe ser mayor a 0.";
        }

        if ($cantidad > $this->stock) {
            return "Error: No se pueden retirar {$cantidad} unidades. Stock disponible: {$this->stock}.";
        }

        $this->stock -= $cantidad;
        $alerta = $this->stock <= $this->stockMinimo ? " [ALERTA: Stock bajo o en el mínimo ({$this->stockMinimo})]" : '';
        return "Retiro de {$cantidad} unidades de {$this->producto}. Stock restante: {$this->stock}.{$alerta}";
    }
}

// Creación de instancia y asignación de valores
$inv = new Inventario();
$inv->setProducto('Discos SSD 1TB');

// Ejecución de pruebas y salida en pantalla
echo "<h3>Control de Inventario: {$inv->getProducto()}</h3><br>\n";
echo $inv->setStockMinimo(4) . "<br>\n";
echo $inv->ingresarStock(10) . "<br>\n";
echo $inv->ingresarStock(-2) . "<br>\n"; // Inválido
echo $inv->retirarStock(15) . "<br>\n"; // Inválido (quedaría negativo)
echo $inv->retirarStock(7) . "<br>\n";  // Válido y dispara alerta de stock mínimo
echo "Stock final: {$inv->getStock()} unidades.<br>\n";
