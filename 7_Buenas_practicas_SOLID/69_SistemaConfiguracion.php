<?php
declare(strict_types=1);

/**
 * Ejercicio 69: Sistema de configuración (Organización de clases, Singleton/Inmutabilidad y tipado)
 * Conceptos clave:
 * - Proveedor de configuración centralizado (patrón Singleton controlado) con valores tipados.
 * - Validación de claves y valores por defecto seguros.
 * - Bloqueo de clonación y deserialización para mantener una única instancia consistente.
 */
// Patrón Singleton controlado para configuración global tipada
final class ConfiguracionSistema
{
    private static ?self $instancia = null;

    /** @var array<string, string|int|bool> */
    private array $parametros = [];

    private function __construct()
    {
        $this->parametros = [
            'app_nombre' => 'Sistema Académico POO',
            'entorno' => 'produccion',
            'puerto' => 8081,
            'modo_debug' => false,
        ];
    }

    // Bloqueo de clonación y deserialización para preservar instancia única
    private function __clone(): void
    {
    }

    public function __wakeup(): void
    {
        throw new LogicException('No se permite deserializar ConfiguracionSistema.');
    }

    public static function obtenerInstancia(): self
    {
        if (self::$instancia === null) {
            self::$instancia = new self();
        }

        return self::$instancia;
    }

    // Acceso tipado con validación y valores por defecto
    public function establecer(string $clave, string|int|bool $valor): void
    {
        if (trim($clave) === '') {
            throw new InvalidArgumentException('La clave de configuración no puede estar vacía.');
        }

        $this->parametros[$clave] = $valor;
    }

    public function obtenerString(string $clave, string $porDefecto = ''): string
    {
        $valor = $this->parametros[$clave] ?? $porDefecto;
        return (string) $valor;
    }

    public function obtenerInt(string $clave, int $porDefecto = 0): int
    {
        $valor = $this->parametros[$clave] ?? $porDefecto;
        if (!is_int($valor) && !is_numeric($valor)) {
            throw new UnexpectedValueException("El parámetro '{$clave}' no es un entero válido.");
        }

        return (int) $valor;
    }

    public function obtenerBool(string $clave, bool $porDefecto = false): bool
    {
        $valor = $this->parametros[$clave] ?? $porDefecto;
        return (bool) $valor;
    }
}

// --- Demostración ---
$configA = ConfiguracionSistema::obtenerInstancia();
$configB = ConfiguracionSistema::obtenerInstancia();

$configA->establecer('entorno', 'desarrollo');
$configA->establecer('modo_debug', true);

echo "<h3>Ejercicio 69: Sistema de Configuración</h3><br>\n";
echo "Misma instancia: " . ($configA === $configB ? 'Sí' : 'No') . "<br>\n";
echo "App: " . $configB->obtenerString('app_nombre') . "<br>\n";
echo "Entorno: " . $configB->obtenerString('entorno') . "<br>\n";
echo "Puerto: " . $configB->obtenerInt('puerto') . "<br>\n";
echo "Debug activo: " . ($configB->obtenerBool('modo_debug') ? 'Sí' : 'No') . "<br>\n";
