<?php

declare(strict_types=1);

/**
 * Ejercicio 31: Persona y Estudiante
 * Herencia básica en PHP 8.3 usando la palabra clave extends.
 */
class Persona
{
    // Constructor: inicializa propiedades protegidas heredables
    public function __construct(
        protected string $nombre,
        protected int $edad
    ) {
    }

    // Método de instancia de la clase padre
    public function saludar(): string
    {
        return "Hola, mi nombre es {$this->nombre} y tengo {$this->edad} años.";
    }
}

// Clase hija que hereda de Persona
class Estudiante extends Persona
{
    // Constructor: delega datos base al padre e inicializa los propios
    public function __construct(
        string $nombre,
        int $edad,
        private string $programa,
        private string $ficha
    ) {
        // Llamada al constructor padre con parent::
        parent::__construct($nombre, $edad);
    }

    // Método propio de la clase hija
    public function estudiar(): string
    {
        return "{$this->nombre} está estudiando {$this->programa} (Ficha: {$this->ficha}).";
    }
}

// Pruebas de herencia básica
$persona = new Persona('Marta Díaz', 40);
$estudiante = new Estudiante('Sofía Torres', 20, 'Análisis y Desarrollo de Software', '2847510');

echo $persona->saludar() . "<br>\n";
echo $estudiante->saludar() . "<br>\n";
echo $estudiante->estudiar() . "<br>\n";
