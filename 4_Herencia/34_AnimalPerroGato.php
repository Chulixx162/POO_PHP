<?php

declare(strict_types=1);

/**
 * Ejercicio 34: Animal, Perro y Gato
 * Sobrescritura de métodos (override) en subclases.
 */
class Animal
{
    // Constructor: inicializa el nombre del animal
    public function __construct(
        protected string $nombre
    ) {
    }

    // Método base pensado para ser sobrescrito
    public function hacerSonido(): string
    {
        return "{$this->nombre} emite un sonido genérico.";
    }
}

// Clase hija que hereda de Animal
class Perro extends Animal
{
    // Sobrescritura del método padre
    #[\Override]
    public function hacerSonido(): string
    {
        return "{$this->nombre} dice: ¡Guau, guau!";
    }
}

// Clase hija que hereda de Animal
class Gato extends Animal
{
    // Sobrescritura del método padre
    #[\Override]
    public function hacerSonido(): string
    {
        return "{$this->nombre} dice: ¡Miau!";
    }
}

// Pruebas de sobrescritura de métodos
$animal = new Animal('Criatura');
$perro = new Perro('Max');
$gato = new Gato('Luna');

echo $animal->hacerSonido() . "<br>\n";
echo $perro->hacerSonido() . "<br>\n";
echo $gato->hacerSonido() . "<br>\n";
