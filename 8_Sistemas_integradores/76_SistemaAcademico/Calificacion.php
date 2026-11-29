<?php
declare(strict_types=1);

/**
 * Representa una calificación validada (escala 0.0 a 5.0).
 */
class Calificacion
{
    public function __construct(
        private readonly Estudiante $estudiante,
        private readonly string $evaluacion,
        private readonly float $nota
    ) {
        // Reglas de negocio / validaciones de rango de nota
        if ($nota < 0.0 || $nota > 5.0) {
            throw new InvalidArgumentException('La calificación debe estar entre 0.0 y 5.0.');
        }
    }

    public function getEstudiante(): Estudiante
    {
        return $this->estudiante;
    }

    public function getEvaluacion(): string
    {
        return $this->evaluacion;
    }

    public function getNota(): float
    {
        return $this->nota;
    }
}
