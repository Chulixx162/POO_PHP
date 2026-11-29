<?php
declare(strict_types=1);
namespace ejercicio7;

/**
 * Ejercicio 07: Clase Rectangulo
 * Conceptos clave:
 * - Métodos que realizan cálculos matemáticos sobre los atributos de la instancia.
 * - Retorno de valores numéricos y booleanos tipados estrictamente.
 */
class Rectangulo
{
    // Propiedades (estado del objeto)
    public float $base = 0.0;
    public float $altura = 0.0;

    // Métodos de cálculo y verificación
    public function calcularArea(): float
    {
        return $this->base * $this->altura;
    }

    public function calcularPerimetro(): float
    {
        return 2 * ($this->base + $this->altura);
    }

    public function esCuadrado(): bool
    {
        return $this->base > 0 && $this->base === $this->altura;
    }
}

// Creación de instancias y asignación de valores
$rect1 = new Rectangulo();
$rect1->base = 10.0;
$rect1->altura = 5.0;

$rect2 = new Rectangulo();
$rect2->base = 6.0;
$rect2->altura = 6.0;

// Ejecución de pruebas y salida en pantalla
echo "<h3>Operaciones con Rectángulos</h3><br>\n";
echo "Rectángulo 1 (10 x 5) -> Área: {$rect1->calcularArea()}, Perímetro: {$rect1->calcularPerimetro()}, ¿Es cuadrado?: " . ($rect1->esCuadrado() ? 'Sí' : 'No') . "<br>\n";
echo "Rectángulo 2 (6 x 6) -> Área: {$rect2->calcularArea()}, Perímetro: {$rect2->calcularPerimetro()}, ¿Es cuadrado?: " . ($rect2->esCuadrado() ? 'Sí' : 'No') . "<br>\n";
