<?php

declare(strict_types=1);

/**
 * Ejercicio 56: Curso y estudiantes
 * Relación: Uno a muchos (1:N).
 * Un Curso puede tener múltiples Estudiantes inscritos hasta alcanzar su cupo máximo,
 * gestionando las inscripciones y el listado de alumnos.
 */

// Clase independiente (relación 1:N con Curso)
class EstudianteCurso
{
    public function __construct(
        private string $documento,
        private string $nombre
    ) {
    }

    public function obtenerDocumento(): string
    {
        return $this->documento;
    }

    public function obtenerNombre(): string
    {
        return $this->nombre;
    }
}

// Clase contenedora (relación uno a muchos con EstudianteCurso)
class Curso
{
    /** @var EstudianteCurso[] */
    private array $inscritos = [];

    public function __construct(
        private string $nombre,
        private int $cupoMaximo
    ) {
    }

    public function inscribir(EstudianteCurso $estudiante): bool
    {
        if (count($this->inscritos) >= $this->cupoMaximo) {
            return false;
        }
        $this->inscritos[] = $estudiante;
        return true;
    }

    public function listarInscritos(): void
    {
        $total = count($this->inscritos);
        echo "Curso: {$this->nombre} ({$total}/{$this->cupoMaximo} cupos)<br>\n";
        foreach ($this->inscritos as $est) {
            echo "- {$est->obtenerNombre()} (Doc: {$est->obtenerDocumento()})<br>\n";
        }
    }
}

// Pruebas e instanciación
$curso = new Curso('Programación Orientada a Objetos en PHP', 2);
$e1 = new EstudianteCurso('1001', 'Camila Paredes');
$e2 = new EstudianteCurso('1002', 'Mateo Silva');
$e3 = new EstudianteCurso('1003', 'Lucía Vargas');

echo ($curso->inscribir($e1) ? 'Camila inscrita' : 'Sin cupo para Camila') . "<br>\n";
echo ($curso->inscribir($e2) ? 'Mateo inscrito' : 'Sin cupo para Mateo') . "<br>\n";
echo ($curso->inscribir($e3) ? 'Lucía inscrita' : 'Sin cupo para Lucía') . "<br>\n";

$curso->listarInscritos();
