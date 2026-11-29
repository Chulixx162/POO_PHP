<?php

declare(strict_types=1);

/**
 * Ejercicio 25: Factura
 * Métodos que colaboran entre sí para gestionar ítems y calcular totales.
 */
class Factura
{
    // Propiedad de instancia para almacenar los ítems
    /** @var array<int, array{descripcion: string, cantidad: int, precioUnitario: float}> */
    private array $items = [];

    // Constructor: inicializa la factura con número, cliente e IVA
    public function __construct(
        private string $numeroFactura,
        private string $cliente,
        private float $porcentajeIva = 0.19
    ) {
    }

    // Agrega un ítem a la factura
    public function agregarItem(string $descripcion, int $cantidad, float $precioUnitario): void
    {
        if ($cantidad <= 0 || $precioUnitario < 0) {
            throw new InvalidArgumentException('Cantidad debe ser mayor a 0 y precio no negativo.');
        }

        $this->items[] = [
            'descripcion' => $descripcion,
            'cantidad' => $cantidad,
            'precioUnitario' => $precioUnitario,
        ];
    }

    // Suma el valor de todos los ítems antes de impuestos
    public function calcularSubtotal(): float
    {
        $subtotal = 0.0;
        foreach ($this->items as $item) {
            $subtotal += $item['cantidad'] * $item['precioUnitario'];
        }
        return round($subtotal, 2);
    }

    // Calcula el IVA usando el subtotal obtenido de otro método
    public function calcularIVA(): float
    {
        return round($this->calcularSubtotal() * $this->porcentajeIva, 2);
    }

    // Calcula el total sumando subtotal e IVA
    public function calcularTotal(): float
    {
        return round($this->calcularSubtotal() + $this->calcularIVA(), 2);
    }

    // Imprime el detalle completo de la factura
    public function imprimirDetalle(): void
    {
        echo "=== Factura {$this->numeroFactura} | Cliente: {$this->cliente} ===<br>\n";
        foreach ($this->items as $item) {
            $totalItem = $item['cantidad'] * $item['precioUnitario'];
            echo sprintf(
                "- %s (x%d) @ $%.2f = $%.2f<br>\n",
                $item['descripcion'],
                $item['cantidad'],
                $item['precioUnitario'],
                $totalItem
            );
        }
        echo sprintf("Subtotal: $%.2f<br>\n", $this->calcularSubtotal());
        echo sprintf("IVA (%.0f%%): $%.2f<br>\n", $this->porcentajeIva * 100, $this->calcularIVA());
        echo sprintf("Total: $%.2f<br>\n", $this->calcularTotal());
    }
}

// Pruebas de la factura
$factura = new Factura('FAC-001', 'Ana Martínez');
$factura->agregarItem('Monitor 24"', 1, 650.00);
$factura->agregarItem('Mouse Inalámbrico', 2, 45.00);
$factura->imprimirDetalle();
