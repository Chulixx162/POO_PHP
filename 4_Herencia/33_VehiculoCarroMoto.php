<?php

declare(strict_types=1);

/**
 * Ejercicio 33: Vehículo, Carro y Moto
 * Jerarquía con una clase base y dos subclases con atributos y métodos propios.
 */
class Vehiculo
{
    // Constructor: inicializa los atributos comunes del vehículo
    public function __construct(
        protected string $marca,
        protected string $modelo,
        protected int $anio
    ) {
    }

    // Método común heredado por las subclases
    public function encender(): string
    {
        return "{$this->marca} {$this->modelo} ({$this->anio}) ha encendido.";
    }
}

// Clase hija que hereda de Vehiculo
class Carro extends Vehiculo
{
    // Constructor: llama al constructor padre e inicializa puertas
    public function __construct(
        string $marca,
        string $modelo,
        int $anio,
        private int $numeroPuertas
    ) {
        parent::__construct($marca, $modelo, $anio);
    }

    // Método propio de Carro
    public function abrirBaul(): string
    {
        return "El carro {$this->marca} {$this->modelo} de {$this->numeroPuertas} puertas abrió el baúl.";
    }
}

// Clase hija que hereda de Vehiculo
class Moto extends Vehiculo
{
    // Constructor: llama al constructor padre e inicializa cilindraje
    public function __construct(
        string $marca,
        string $modelo,
        int $anio,
        private int $cilindrajeCc
    ) {
        parent::__construct($marca, $modelo, $anio);
    }

    // Método propio de Moto
    public function hacerCaballito(): string
    {
        return "La moto {$this->marca} {$this->modelo} ({$this->cilindrajeCc}cc) acelera con agilidad.";
    }
}

// Pruebas de la jerarquía de vehículos
$carro = new Carro('Toyota', 'Corolla', 2024, 4);
$moto = new Moto('Yamaha', 'MT-07', 2023, 689);

echo $carro->encender() . "<br>\n";
echo $carro->abrirBaul() . "<br>\n";
echo $moto->encender() . "<br>\n";
echo $moto->hacerCaballito() . "<br>\n";
