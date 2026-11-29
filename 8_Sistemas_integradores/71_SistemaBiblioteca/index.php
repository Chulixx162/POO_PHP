<?php
declare(strict_types=1);

/**
 * Ejercicio 71: Sistema de Biblioteca
 */
// Carga de dependencias del sistema
require_once __DIR__ . '/Autor.php';
require_once __DIR__ . '/Libro.php';
require_once __DIR__ . '/UsuarioBiblioteca.php';
require_once __DIR__ . '/Prestamo.php';
require_once __DIR__ . '/Biblioteca.php';

// Flujo principal de demostración: registro, préstamo y devolución
$biblioteca = new Biblioteca();

$autor1 = new Autor('Gabriel García Márquez', 'Colombiana');
$autor2 = new Autor('Robert C. Martin', 'Estadounidense');

$libro1 = new Libro('978-01', 'Cien años de soledad', $autor1, 2);
$libro2 = new Libro('978-02', 'Clean Code', $autor2, 1);

$biblioteca->registrarLibro($libro1);
$biblioteca->registrarLibro($libro2);

$usuario = new UsuarioBiblioteca('U01', 'Valeria Morales', 2);
$biblioteca->registrarUsuario($usuario);

echo "<h3>Ejercicio 71: Sistema de Biblioteca</h3><br>\n";

$p1 = $biblioteca->prestarLibro('978-01', 'U01', '2026-11-01');
$p2 = $biblioteca->prestarLibro('978-02', 'U01', '2026-11-02');

echo "Préstamos realizados:<br>\n";
foreach ($biblioteca->listarPrestamos() as $prestamo) {
    echo $prestamo->obtenerResumen() . "<br>\n";
}

echo "Copias disponibles de '{$libro2->getTitulo()}': {$libro2->getCopiasDisponibles()}<br>\n";

$biblioteca->devolverLibro($p2->getCodigo(), '2026-11-10');
echo "<br>Después de devolver {$p2->getCodigo()}:<br>\n";
echo $p2->obtenerResumen() . "<br>\n";
echo "Copias disponibles de '{$libro2->getTitulo()}': {$libro2->getCopiasDisponibles()}<br>\n";
