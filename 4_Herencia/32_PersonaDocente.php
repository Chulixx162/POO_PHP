<?php

declare(strict_types=1);

/**
 * Ejercicio 32: Persona y Docente
 * Reutilización de propiedades y métodos heredados de la clase Persona.
 */
class PersonaBase
{
    // Constructor: inicializa propiedades protegidas de la clase base
    public function __construct(
        protected string $nombre,
        protected string $documento
    ) {
    }

    // Método de instancia heredable
    public function obtenerIdentificacion(): string
    {
        return "{$this->nombre} (Doc: {$this->documento})";
    }
}

// Clase hija que hereda de PersonaBase
class Docente extends PersonaBase
{
    // Constructor: inicializa atributos propios y delega al padre
    public function __construct(
        string $nombre,
        string $documento,
        private string $especialidad,
        private int $horasSemanales
    ) {
        // Llamada al constructor padre con parent::
        parent::__construct($nombre, $documento);
    }

    // Reutiliza obtenerIdentificacion() de la clase padre
    public function dictarClase(string $tema): string
    {
        return "El docente {$this->obtenerIdentificacion()} dicta '{$tema}' ({$this->especialidad}, {$this->horasSemanales}h/semana).";
    }
}

// Pruebas de reutilización
$docente = new Docente('Andrés Motta', '1020304050', 'Programación Orientada a Objetos', 20);

echo 'Identificación: ' . $docente->obtenerIdentificacion() . "<br>\n";
echo $docente->dictarClase('Herencia en PHP 8.3') . "<br>\n";
