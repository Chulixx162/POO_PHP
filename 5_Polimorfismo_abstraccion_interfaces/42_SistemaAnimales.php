<?php

declare(strict_types=1);

/**
 * Ejercicio 42: Sistema de animales
 * Patrón: Polimorfismo mediante sobrescritura de métodos.
 * Las subclases Perro, Gato y Vaca sobrescriben el método hacerSonido() de Animal
 * para responder de manera específica al recorrer una colección polimórfica.
 */

// Clase base
class Animal
{
    public function __construct(
        protected string $nombre,
        protected string $especie = 'Animal'
    ) {
    }

    public function obtenerNombre(): string
    {
        return $this->nombre;
    }

    public function hacerSonido(): string
    {
        return 'Sonido genérico de animal';
    }

    public function presentarse(): string
    {
        return "{$this->nombre} ({$this->especie}) dice: {$this->hacerSonido()}";
    }
}

// Implementación concreta
class Perro extends Animal
{
    public function __construct(string $nombre)
    {
        parent::__construct($nombre, 'Perro');
    }

    public function hacerSonido(): string
    {
        return '¡Guau, guau!';
    }
}

// Implementación concreta
class Gato extends Animal
{
    public function __construct(string $nombre)
    {
        parent::__construct($nombre, 'Gato');
    }

    public function hacerSonido(): string
    {
        return '¡Miau!';
    }
}

// Implementación concreta
class Vaca extends Animal
{
    public function __construct(string $nombre)
    {
        parent::__construct($nombre, 'Vaca');
    }

    public function hacerSonido(): string
    {
        return '¡Muuu!';
    }
}

// Pruebas e instanciación
/** @var Animal[] $animales */
$animales = [
    new Perro('Rex'),
    new Gato('Michi'),
    new Vaca('Lola'),
    new Animal('Criatura'),
];

foreach ($animales as $animal) {
    echo $animal->presentarse() . "<br>\n";
}
