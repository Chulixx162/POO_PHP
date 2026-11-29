<?php
declare(strict_types=1);

/**
 * Ejercicio 17: EstudianteCalificacion
 * Conceptos clave:
 * - Validación de rango numérico (0.0 a 5.0) en propiedad encapsulada.
 * - Método de evaluación que determina aprobación según umbral académico.
 */
class EstudianteCalificacion
{
    // Constante y atributos privados (encapsulados)
    private const NOTA_APROBATORIA = 3.0;
    private string $nombre = '';
    private float $nota = 0.0;

    // Getters y setters con validación
    public function setNombre(string $nombre): void
    {
        $this->nombre = trim($nombre);
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function setNota(float $nota): string
    {
        if ($nota < 0.0 || $nota > 5.0) {
            return "Error: La nota ({$nota}) debe estar entre 0.0 y 5.0.";
        }

        $this->nota = round($nota, 2);
        return "Nota de {$this->nombre} registrada: {$this->nota}.";
    }

    public function getNota(): float
    {
        return $this->nota;
    }

    // Métodos de evaluación y consulta
    public function aprueba(): bool
    {
        return $this->nota >= self::NOTA_APROBATORIA;
    }

    public function estadoAcademico(): string
    {
        $resultado = $this->aprueba() ? 'APROBADO' : 'REPROBADO';
        return "{$this->nombre} | Nota: {$this->nota} | Estado: {$resultado}";
    }
}

// Creación de instancia y asignación de valores
$est = new EstudianteCalificacion();
$est->setNombre('Valentina Ríos');

// Ejecución de pruebas y salida en pantalla
echo "<h3>Calificación de Estudiante</h3><br>\n";
echo $est->setNota(-1.0) . "<br>\n"; // Inválido
echo $est->setNota(5.5) . "<br>\n";  // Inválido
echo $est->setNota(2.8) . "<br>\n";
echo $est->estadoAcademico() . "<br>\n";
echo $est->setNota(4.2) . "<br>\n";
echo $est->estadoAcademico() . "<br>\n";
