<?php
declare(strict_types=1);

/**
 * Representa un curso con docente titular, estudiantes inscritos y calificaciones.
 */
class Curso
{
    // Entidades y estado académico del curso
    /** @var array<string, Estudiante> */
    private array $estudiantes = [];

    /** @var Calificacion[] */
    private array $calificaciones = [];

    public function __construct(
        private readonly string $codigo,
        private readonly string $nombre,
        private readonly Docente $docente
    ) {
    }

    public function matricularEstudiante(Estudiante $estudiante): void
    {
        $this->estudiantes[$estudiante->getCodigo()] = $estudiante;
    }

    public function registrarCalificacion(Estudiante $estudiante, string $evaluacion, float $nota): void
    {
        // Reglas de negocio / validaciones de matrícula previa
        if (!isset($this->estudiantes[$estudiante->getCodigo()])) {
            throw new RuntimeException("El estudiante {$estudiante->getNombre()} no está matriculado en {$this->nombre}.");
        }

        $this->calificaciones[] = new Calificacion($estudiante, $evaluacion, $nota);
    }

    public function calcularPromedioEstudiante(string $codigoEstudiante): float
    {
        $notas = [];
        foreach ($this->calificaciones as $calificacion) {
            if ($calificacion->getEstudiante()->getCodigo() === $codigoEstudiante) {
                $notas[] = $calificacion->getNota();
            }
        }

        if ($notas === []) {
            return 0.0;
        }

        return array_sum($notas) / count($notas);
    }

    /** @return string[] */
    public function generarActa(): array
    {
        $acta = ["<strong>Curso [{$this->codigo}] {$this->nombre}</strong> | Docente: {$this->docente->getNombre()} ({$this->docente->getEspecialidad()})"];
        foreach ($this->estudiantes as $estudiante) {
            $promedio = $this->calcularPromedioEstudiante($estudiante->getCodigo());
            $estado = $promedio >= 3.0 ? 'Aprobado' : 'Reprobado';
            $acta[] = sprintf(
                "- %s (%s): Promedio %.2f -> %s",
                $estudiante->getNombre(),
                $estudiante->getPrograma(),
                $promedio,
                $estado
            );
        }

        return $acta;
    }
}
