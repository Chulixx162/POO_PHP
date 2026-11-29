<?php
declare(strict_types=1);

/**
 * Ejercicio 13: ProductoPrecio
 * Conceptos clave:
 * - Validación de reglas de negocio dentro de los setters.
 * - Evitar estados inconsistentes (precios negativos o cero, descuentos fuera de rango).
 */
class ProductoPrecio
{
    // Atributos privados (encapsulados)
    private string $nombre = '';
    private float $precio = 0.0;

    // Getters y setters con validación
    public function setNombre(string $nombre): void
    {
        $this->nombre = trim($nombre);
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function setPrecio(float $precio): string
    {
        if ($precio <= 0) {
            return "Error: El precio debe ser mayor a 0. Valor rechazado: {$precio}.";
        }

        $this->precio = $precio;
        return "Precio de '{$this->nombre}' establecido en $" . number_format($this->precio, 2);
    }

    public function getPrecio(): float
    {
        return $this->precio;
    }

    // Método de operación con validación de reglas
    public function aplicarDescuento(float $porcentaje): string
    {
        if ($porcentaje <= 0 || $porcentaje > 90) {
            return "Error: El descuento ({$porcentaje}%) debe estar entre 1% y 90%.";
        }

        if ($this->precio <= 0) {
            return "Error: No se puede aplicar descuento sin un precio válido asignado.";
        }

        $nuevoPrecio = $this->precio * (1 - ($porcentaje / 100));
        $this->precio = round($nuevoPrecio, 2);

        return "Descuento del {$porcentaje}% aplicado. Nuevo precio: $" . number_format($this->precio, 2);
    }
}

// Creación de instancia y asignación de valores
$prod = new ProductoPrecio();
$prod->setNombre('Monitor 27"');

// Ejecución de pruebas y salida en pantalla
echo "<h3>Validación de Precio de Producto</h3><br>\n";
echo $prod->setPrecio(0) . "<br>\n";      // Inválido
echo $prod->setPrecio(-150000) . "<br>\n"; // Inválido
echo $prod->setPrecio(950000) . "<br>\n";  // Válido
echo $prod->aplicarDescuento(95) . "<br>\n"; // Inválido (> 90%)
echo $prod->aplicarDescuento(15) . "<br>\n"; // Válido
echo "Precio final de {$prod->getNombre()}: $" . number_format($prod->getPrecio(), 2) . "<br>\n";
