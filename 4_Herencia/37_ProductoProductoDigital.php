<?php

declare(strict_types=1);

/**
 * Ejercicio 37: Producto y ProductoDigital
 * Herencia de propiedades agregando pesoMB, enlaceDescarga y costo de envío cero.
 */
class Producto
{
    // Constructor: inicializa nombre, precio y costo de envío
    public function __construct(
        protected string $nombre,
        protected float $precio,
        protected float $costoEnvio = 15.0
    ) {
    }

    // Métodos de instancia del producto base
    public function calcularPrecioFinal(): float
    {
        return round($this->precio + $this->costoEnvio, 2);
    }

    public function obtenerInfo(): string
    {
        return sprintf(
            '%s | Precio: $%.2f | Envío: $%.2f | Total: $%.2f',
            $this->nombre,
            $this->precio,
            $this->costoEnvio,
            $this->calcularPrecioFinal()
        );
    }
}

// Clase hija que hereda de Producto
class ProductoDigital extends Producto
{
    // Constructor: llama a parent::__construct() con envío en 0
    public function __construct(
        string $nombre,
        float $precio,
        private float $pesoMB,
        private string $enlaceDescarga
    ) {
        // Un producto digital no tiene costo de envío
        parent::__construct($nombre, $precio, 0.0);
    }

    // Sobrescritura del método padre extendiendo su salida con parent::
    #[\Override]
    public function obtenerInfo(): string
    {
        return parent::obtenerInfo() . " | Peso: {$this->pesoMB} MB | Descarga: {$this->enlaceDescarga}";
    }
}

// Pruebas de Producto y ProductoDigital
$libroFisico = new Producto('Libro PHP Moderno', 80.0, 12.0);
$ebook = new ProductoDigital('Guía POO PHP 8.3 (PDF)', 45.0, 18.5, 'https://ejemplo.com/descarga/guia-poo');

echo $libroFisico->obtenerInfo() . "<br>\n";
echo $ebook->obtenerInfo() . "<br>\n";
