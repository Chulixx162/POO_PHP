<?php

declare(strict_types=1);

/**
 * Ejercicio 22: Producto inicializado
 * Parámetros del constructor con valores por defecto y validación inicial.
 */
class ProductoInicializado
{
    // Propiedades privadas de la clase
    private string $nombre;
    private float $precio;
    private int $stock;
    private bool $activo;

    // Constructor: inicializa y valida los datos del producto
    public function __construct(
        string $nombre,
        float $precio = 0.0,
        int $stock = 0,
        bool $activo = true
    ) {
        if (trim($nombre) === '') {
            throw new InvalidArgumentException('El nombre del producto no puede estar vacío.');
        }
        if ($precio < 0) {
            throw new InvalidArgumentException('El precio no puede ser negativo.');
        }
        if ($stock < 0) {
            throw new InvalidArgumentException('El stock no puede ser negativo.');
        }

        $this->nombre = trim($nombre);
        $this->precio = $precio;
        $this->stock = $stock;
        $this->activo = $activo;
    }

    // Método de instancia para obtener el resumen del producto
    public function obtenerResumen(): string
    {
        $estado = $this->activo ? 'Activo' : 'Inactivo';
        return sprintf(
            'Producto: %s | Precio: $%.2f | Stock: %d | Estado: %s',
            $this->nombre,
            $this->precio,
            $this->stock,
            $estado
        );
    }
}

// Pruebas con valores completos y por defecto
$producto1 = new ProductoInicializado('Teclado Mecánico', 185.50, 15);
$producto2 = new ProductoInicializado('Cable USB-C');

echo $producto1->obtenerResumen() . "<br>\n";
echo $producto2->obtenerResumen() . "<br>\n";

// Prueba de validación inicial
try {
    $productoInvalido = new ProductoInicializado('Mouse', -20.0);
} catch (InvalidArgumentException $e) {
    echo 'Error capturado: ' . $e->getMessage() . "<br>\n";
}
