<?php

declare(strict_types=1);

/**
 * Ejercicio 59: Equipo y jugadores
 * Relación: Agregación.
 * Jugador existe de manera independiente y puede ser fichado o desvinculado
 * de un Equipo sin destruir la instancia del jugador.
 */

// Clase componente independiente (agregación)
class Jugador
{
    public function __construct(
        private string $nombre,
        private string $posicion,
        private int $dorsal
    ) {
    }

    public function obtenerNombre(): string
    {
        return $this->nombre;
    }

    public function describir(): string
    {
        return "#{$this->dorsal} {$this->nombre} ({$this->posicion})";
    }
}

// Clase contenedora (agregación con Jugador)
class Equipo
{
    /** @var array<string, Jugador> */
    private array $plantilla = [];

    public function __construct(
        private string $nombre
    ) {
    }

    public function ficharJugador(Jugador $jugador): void
    {
        $this->plantilla[$jugador->obtenerNombre()] = $jugador;
    }

    public function desvincularJugador(string $nombreJugador): void
    {
        unset($this->plantilla[$nombreJugador]);
    }

    public function mostrarPlantilla(): void
    {
        echo "Plantilla de {$this->nombre}:<br>\n";
        foreach ($this->plantilla as $jugador) {
            echo "- {$jugador->describir()}<br>\n";
        }
    }
}

// Pruebas e instanciación
$j1 = new Jugador('Santiago Morales', 'Delantero', 9);
$j2 = new Jugador('Diego Ospina', 'Mediocampista', 10);
$j3 = new Jugador('Felipe Ríos', 'Portero', 1);

$equipo = new Equipo('Atlético Central');
$equipo->ficharJugador($j1);
$equipo->ficharJugador($j2);
$equipo->ficharJugador($j3);

$equipo->mostrarPlantilla();

$equipo->desvincularJugador('Diego Ospina');
echo "Después de desvincular a {$j2->obtenerNombre()} (el jugador sigue existiendo):<br>\n";
$equipo->mostrarPlantilla();
