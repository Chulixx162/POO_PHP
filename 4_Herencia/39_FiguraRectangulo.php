<?php

declare(strict_types=1);

/**
 * Ejercicio 39: Figura y Rectángulo
 * Sobrescritura de los métodos calcularArea() y describir().
 */
class Figura
{
    // Constructor: inicializa el color de la figura
    public function __construct(
        protected string $color
    ) {
    }

    // Método base para cálculo de área
    public function calcularArea(): float
    {
        return 0.0;
    }

    // Método base descriptivo
    public function describir(): string
    {
        return "Figura genérica de color {$this->color} con área {$this->calcularArea()}.";
    }
}

// Clase hija que hereda de Figura
class Rectangulo extends Figura
{
    // Constructor: delega color al padre con parent:: e inicializa dimensiones
    public function __construct(
        string $color,
        private float $ancho,
        private float $alto
    ) {
        parent::__construct($color);
    }

    // Sobrescritura del método padre para calcular el área del rectángulo
    #[\Override]
    public function calcularArea(): float
    {
        return round($this->ancho * $this->alto, 2);
    }

    // Sobrescritura del método padre para describir el rectángulo
    #[\Override]
    public function describir(): string
    {
        return "Rectángulo de color {$this->color} ({$this->ancho} x {$this->alto}) con área {$this->calcularArea()}.";
    }
}

// Pruebas de Figura y Rectángulo
$figura = new Figura('gris');
$rectangulo = new Rectangulo('azul', 8.5, 4.0);

echo $figura->describir() . "<br>\n";
echo $rectangulo->describir() . "<br>\n";
echo 'Área del rectángulo: ' . $rectangulo->calcularArea() . "<br>\n";
