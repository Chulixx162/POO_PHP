<?php

declare(strict_types=1);

/**
 * Ejercicio 21: Persona con constructor
 * Uso de __construct() con promoción de propiedades tipadas en PHP 8.3.
 */
class PersonaConstructor
{
    // Constructor: inicializa las propiedades promocionadas de la persona
    public function __construct(
        private string $nombre,
        private int $edad,
        private string $correo
    ) {
    }

    // Métodos getter de instancia
    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function getEdad(): int
    {
        return $this->edad;
    }

    public function getCorreo(): string
    {
        return $this->correo;
    }

    // Devuelve una presentación formateada de la persona
    public function presentarse(): string
    {
        return "Hola, soy {$this->nombre}, tengo {$this->edad} años y mi correo es {$this->correo}.";
    }
}

// Pruebas de instanciación y métodos
$persona1 = new PersonaConstructor('Laura Gómez', 24, 'laura.gomez@ejemplo.com');
$persona2 = new PersonaConstructor('Carlos Ruiz', 31, 'carlos.ruiz@ejemplo.com');

echo $persona1->presentarse() . "<br>\n";
echo $persona2->presentarse() . "<br>\n";
echo "Nombre persona 1: " . $persona1->getNombre() . "<br>\n";
