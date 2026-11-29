<?php

declare(strict_types=1);

/**
 * Ejercicio 41: Figuras geométricas
 * Patrón: Polimorfismo.
 * Todas las figuras comparten el contrato calcularArea(), permitiendo que una
 * misma función procese un arreglo heterogéneo de figuras sin conocer su tipo concreto.
 */

// Contrato (interfaz) común
interface FiguraGeometrica
{
    public function obtenerNombre(): string;

    public function calcularArea(): float;
}

// Implementación concreta
class Circulo implements FiguraGeometrica
{
    public function __construct(
        private float $radio
    ) {
    }

    public function obtenerNombre(): string
    {
        return "Círculo (radio {$this->radio})";
    }

    public function calcularArea(): float
    {
        return M_PI * ($this->radio ** 2);
    }
}

// Implementación concreta
class Rectangulo implements FiguraGeometrica
{
    public function __construct(
        private float $base,
        private float $altura
    ) {
    }

    public function obtenerNombre(): string
    {
        return "Rectángulo ({$this->base} x {$this->altura})";
    }

    public function calcularArea(): float
    {
        return $this->base * $this->altura;
    }
}

// Implementación concreta
class Triangulo implements FiguraGeometrica
{
    public function __construct(
        private float $base,
        private float $altura
    ) {
    }

    public function obtenerNombre(): string
    {
        return "Triángulo (base {$this->base}, altura {$this->altura})";
    }

    public function calcularArea(): float
    {
        return ($this->base * $this->altura) / 2;
    }
}

/**
 * Procesa polimórficamente un arreglo de figuras geométricas.
 *
 * @param FiguraGeometrica[] $figuras
 */
// Función polimórfica que acepta cualquier subtipo
function procesarFiguras(array $figuras): void
{
    $areaTotal = 0.0;

    foreach ($figuras as $figura) {
        $area = $figura->calcularArea();
        $areaTotal += $area;
        echo "{$figura->obtenerNombre()} -> Área: " . number_format($area, 2) . "<br>\n";
    }

    echo "Área total acumulada: " . number_format($areaTotal, 2) . "<br>\n";
}

// Pruebas e instanciación
$figuras = [
    new Circulo(5.0),
    new Rectangulo(4.0, 6.0),
    new Triangulo(8.0, 3.5),
];

procesarFiguras($figuras);
