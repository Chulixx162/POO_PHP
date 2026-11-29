<?php

declare(strict_types=1);

/**
 * Ejercicio 58: Computador y componentes
 * Relación: Composición.
 * Un Computador está compuesto por sus partes esenciales (Procesador, MemoriaRAM, DiscoDuro),
 * las cuales se crean internamente al construir el equipo y forman parte integral de él.
 */

// Clase componente (composición)
class Procesador
{
    public function __construct(
        private string $modelo,
        private float $frecuenciaGHz
    ) {
    }

    public function describir(): string
    {
        return "CPU {$this->modelo} ({$this->frecuenciaGHz} GHz)";
    }
}

// Clase componente (composición)
class MemoriaRAM
{
    public function __construct(
        private int $capacidadGB,
        private string $tipo
    ) {
    }

    public function describir(): string
    {
        return "RAM {$this->capacidadGB} GB {$this->tipo}";
    }
}

// Clase componente (composición)
class DiscoDuro
{
    public function __construct(
        private int $capacidadGB,
        private string $tecnologia
    ) {
    }

    public function describir(): string
    {
        return "Almacenamiento {$this->capacidadGB} GB {$this->tecnologia}";
    }
}

// Clase contenedora (composición de Procesador, MemoriaRAM y DiscoDuro)
class Computador
{
    private Procesador $procesador;
    private MemoriaRAM $memoriaRam;
    private DiscoDuro $discoDuro;

    public function __construct(
        private string $marca,
        string $modeloCpu,
        float $ghz,
        int $ramGb,
        string $tipoRam,
        int $discoGb,
        string $tipoDisco
    ) {
        // Composición: los componentes nacen dentro del Computador
        $this->procesador = new Procesador($modeloCpu, $ghz);
        $this->memoriaRam = new MemoriaRAM($ramGb, $tipoRam);
        $this->discoDuro = new DiscoDuro($discoGb, $tipoDisco);
    }

    public function mostrarEspecificaciones(): void
    {
        echo "Computador {$this->marca}:<br>\n";
        echo "- {$this->procesador->describir()}<br>\n";
        echo "- {$this->memoriaRam->describir()}<br>\n";
        echo "- {$this->discoDuro->describir()}<br>\n";
    }
}

// Pruebas e instanciación
$pc = new Computador('WorkStation X1', 'Ryzen 7 7800X', 4.5, 32, 'DDR5', 1000, 'NVMe SSD');
$pc->mostrarEspecificaciones();
