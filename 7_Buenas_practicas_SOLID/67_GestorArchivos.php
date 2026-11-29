<?php
declare(strict_types=1);

/**
 * Ejercicio 67: Gestor de archivos (Modularidad y cohesión)
 * Conceptos clave:
 * - Clases pequeñas y cohesivas para validar, formatear y almacenar archivos virtuales
 *   en memoria sin efectos secundarios peligrosos sobre el disco real.
 * - Composición entre ValidadorArchivo, FormateadorContenido y RepositorioArchivosMemoria.
 */
// Entidad de dominio que representa un archivo virtual en memoria
class ArchivoVirtual
{
    public function __construct(
        private readonly string $nombre,
        private readonly string $extension,
        private string $contenido
    ) {
    }

    public function getNombreCompleto(): string
    {
        return "{$this->nombre}.{$this->extension}";
    }

    public function getExtension(): string
    {
        return $this->extension;
    }

    public function getContenido(): string
    {
        return $this->contenido;
    }

    public function getTamanoBytes(): int
    {
        return strlen($this->contenido);
    }

    public function actualizarContenido(string $nuevoContenido): void
    {
        $this->contenido = $nuevoContenido;
    }
}

// Responsabilidad única: validación de nombres y extensiones permitidas
class ValidadorArchivo
{
    /** @var string[] */
    private array $extensionesPermitidas = ['txt', 'md', 'json', 'csv'];

    public function validarNombre(string $nombre): bool
    {
        return preg_match('/^[a-zA-Z0-9_-]+$/', $nombre) === 1;
    }

    public function validarExtension(string $extension): bool
    {
        return in_array(strtolower($extension), $this->extensionesPermitidas, true);
    }
}

// Responsabilidad única: normalización y resumen de contenido
class FormateadorContenido
{
    public function limpiarEspacios(string $contenido): string
    {
        return trim(preg_replace('/\s+/', ' ', $contenido) ?? $contenido);
    }

    public function resumir(ArchivoVirtual $archivo): string
    {
        return sprintf(
            '%s (%d bytes): "%s"',
            $archivo->getNombreCompleto(),
            $archivo->getTamanoBytes(),
            $archivo->getContenido()
        );
    }
}

// Inyección de dependencias por constructor y gestión en memoria
class GestorArchivosMemoria
{
    /** @var array<string, ArchivoVirtual> */
    private array $almacen = [];

    public function __construct(
        private readonly ValidadorArchivo $validador,
        private readonly FormateadorContenido $formateador
    ) {
    }

    public function guardar(string $nombre, string $extension, string $contenido): ArchivoVirtual
    {
        if (!$this->validador->validarNombre($nombre)) {
            throw new InvalidArgumentException("Nombre de archivo inválido: {$nombre}");
        }
        if (!$this->validador->validarExtension($extension)) {
            throw new InvalidArgumentException("Extensión no permitida: {$extension}");
        }

        $contenidoLimpio = $this->formateador->limpiarEspacios($contenido);
        $archivo = new ArchivoVirtual($nombre, strtolower($extension), $contenidoLimpio);
        $this->almacen[$archivo->getNombreCompleto()] = $archivo;

        return $archivo;
    }

    public function leer(string $nombreCompleto): ?ArchivoVirtual
    {
        return $this->almacen[$nombreCompleto] ?? null;
    }

    /** @return string[] */
    public function listarResumenes(): array
    {
        $resumenes = [];
        foreach ($this->almacen as $archivo) {
            $resumenes[] = $this->formateador->resumir($archivo);
        }

        return $resumenes;
    }
}

// --- Demostración ---
$gestor = new GestorArchivosMemoria(new ValidadorArchivo(), new FormateadorContenido());

echo "<h3>Ejercicio 67: Gestor de Archivos Modular</h3><br>\n";
$gestor->guardar('notas_poo', 'md', '   Apuntes sobre   SOLID y modularidad en PHP 8.3   ');
$gestor->guardar('usuarios', 'csv', 'id,nombre,rol');

foreach ($gestor->listarResumenes() as $linea) {
    echo $linea . "<br>\n";
}

try {
    $gestor->guardar('script_malo', 'exe', 'binario');
} catch (InvalidArgumentException $e) {
    echo "Validación capturada: {$e->getMessage()}<br>\n";
}
