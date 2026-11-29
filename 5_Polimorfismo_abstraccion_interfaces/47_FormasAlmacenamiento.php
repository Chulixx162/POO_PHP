<?php

declare(strict_types=1);

/**
 * Ejercicio 47: Formas de almacenamiento
 * Patrón: Abstracción.
 * La clase abstracta Almacenamiento define operaciones comunes (guardar, leer)
 * y delega los detalles de persistencia a Local, Nube y Memoria.
 */

// Clase base abstracta
abstract class Almacenamiento
{
    public function __construct(
        protected string $destino
    ) {
    }

    abstract public function guardar(string $nombreArchivo, string $contenido): bool;

    abstract public function leer(string $nombreArchivo): ?string;

    public function describir(): string
    {
        return static::class . " en [{$this->destino}]";
    }
}

// Implementación concreta
class AlmacenamientoLocal extends Almacenamiento
{
    /** @var array<string, string> Simulación de disco local */
    private array $archivos = [];

    public function guardar(string $nombreArchivo, string $contenido): bool
    {
        $this->archivos[$nombreArchivo] = $contenido;
        return true;
    }

    public function leer(string $nombreArchivo): ?string
    {
        return $this->archivos[$nombreArchivo] ?? null;
    }
}

// Implementación concreta
class AlmacenamientoNube extends Almacenamiento
{
    /** @var array<string, string> Simulación de bucket S3/Cloud */
    private array $objetos = [];

    public function guardar(string $nombreArchivo, string $contenido): bool
    {
        $this->objetos[$nombreArchivo] = "[CLOUD-SYNC] " . $contenido;
        return true;
    }

    public function leer(string $nombreArchivo): ?string
    {
        return $this->objetos[$nombreArchivo] ?? null;
    }
}

// Implementación concreta
class AlmacenamientoMemoria extends Almacenamiento
{
    /** @var array<string, string> */
    private array $cache = [];

    public function guardar(string $nombreArchivo, string $contenido): bool
    {
        $this->cache[$nombreArchivo] = $contenido;
        return true;
    }

    public function leer(string $nombreArchivo): ?string
    {
        return $this->cache[$nombreArchivo] ?? null;
    }
}

// Pruebas e instanciación
/** @var Almacenamiento[] $repositorios */
$repositorios = [
    new AlmacenamientoLocal('/var/www/uploads'),
    new AlmacenamientoNube('s3://mi-bucket-prod'),
    new AlmacenamientoMemoria('RAM-Cache'),
];

foreach ($repositorios as $repo) {
    $repo->guardar('config.txt', 'modo=produccion');
    $contenido = $repo->leer('config.txt') ?? 'No encontrado';
    echo "{$repo->describir()} -> Leído: {$contenido}<br>\n";
}
