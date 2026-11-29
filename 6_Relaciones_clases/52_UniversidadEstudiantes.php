<?php

declare(strict_types=1);

/**
 * Ejercicio 52: Universidad y estudiantes
 * Relación: Asociación.
 * Estudiante existe de manera independiente y se asocia a una Universidad,
 * pudiendo interactuar con ella sin que la universidad controle su ciclo de vida.
 */

// Clase independiente (asociación)
class Estudiante
{
    public function __construct(
        private string $codigo,
        private string $nombre,
        private string $carrera
    ) {
    }

    public function obtenerCodigo(): string
    {
        return $this->codigo;
    }

    public function obtenerNombre(): string
    {
        return $this->nombre;
    }

    public function obtenerCarrera(): string
    {
        return $this->carrera;
    }
}

// Clase contenedora (relación de asociación con Estudiante)
class Universidad
{
    /** @var Estudiante[] */
    private array $estudiantes = [];

    public function __construct(
        private string $nombre
    ) {
    }

    public function matricular(Estudiante $estudiante): void
    {
        $this->estudiantes[$estudiante->obtenerCodigo()] = $estudiante;
    }

    public function listarEstudiantes(): void
    {
        echo "Estudiantes asociados a {$this->nombre}:<br>\n";
        foreach ($this->estudiantes as $est) {
            echo "- [{$est->obtenerCodigo()}] {$est->obtenerNombre()} ({$est->obtenerCarrera()})<br>\n";
        }
    }
}

// Pruebas e instanciación
$est1 = new Estudiante('E001', 'Laura Méndez', 'Ingeniería de Software');
$est2 = new Estudiante('E002', 'Andrés Torres', 'Ciencia de Datos');

$universidad = new Universidad('Universidad Nacional');
$universidad->matricular($est1);
$universidad->matricular($est2);

$universidad->listarEstudiantes();
