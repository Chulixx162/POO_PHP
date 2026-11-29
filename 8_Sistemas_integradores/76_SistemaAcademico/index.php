<?php
declare(strict_types=1);

/**
 * Ejercicio 76: Sistema Académico
 */
// Carga de dependencias
require_once __DIR__ . '/PersonaAcademica.php';
require_once __DIR__ . '/Docente.php';
require_once __DIR__ . '/Estudiante.php';
require_once __DIR__ . '/Calificacion.php';
require_once __DIR__ . '/Curso.php';

// Flujo principal de demostración: matrícula, calificaciones y acta final
$docente = new Docente('DOC-01', 'Ing. Fernando Motta', 'fmotta@sena.edu.co', 'Arquitectura de Software');
$curso = new Curso('ADSO-801', 'Programación Orientada a Objetos', $docente);

$est1 = new Estudiante('EST-101', 'Camila Herrera', 'camila@correo.com', 'ADSO');
$est2 = new Estudiante('EST-102', 'Mateo Vargas', 'mateo@correo.com', 'ADSO');

$curso->matricularEstudiante($est1);
$curso->matricularEstudiante($est2);

$curso->registrarCalificacion($est1, 'Parcial 1', 4.5);
$curso->registrarCalificacion($est1, 'Proyecto Final', 4.8);
$curso->registrarCalificacion($est2, 'Parcial 1', 2.8);
$curso->registrarCalificacion($est2, 'Proyecto Final', 2.9);

echo "<h3>Ejercicio 76: Sistema Académico</h3><br>\n";
foreach ($curso->generarActa() as $linea) {
    echo $linea . "<br>\n";
}
