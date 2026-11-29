<?php
declare(strict_types=1);

/**
 * Ejercicio 68: Sistema de registros (Manejo de excepciones)
 * Conceptos clave:
 * - Excepciones personalizadas (RegistroException) para errores de dominio.
 * - Uso de throw, try, catch y finally para garantizar limpieza/cierre del proceso.
 */
// Excepción personalizada de dominio para errores de registro
class RegistroException extends RuntimeException
{
    public function __construct(
        string $mensaje,
        private readonly string $nivel = 'ERROR',
        int $codigo = 0
    ) {
        parent::__construct($mensaje, $codigo);
    }

    public function getNivel(): string
    {
        return $this->nivel;
    }
}

// Servicio de logs con validación de niveles y manejo de excepciones
class SistemaRegistros
{
    /** @var string[] */
    private array $logs = [];

    /** @var string[] */
    private const NIVELES_VALIDOS = ['INFO', 'WARNING', 'ERROR', 'CRITICAL'];

    public function registrar(string $nivel, string $mensaje): void
    {
        $nivelNormalizado = strtoupper(trim($nivel));

        if (!in_array($nivelNormalizado, self::NIVELES_VALIDOS, true)) {
            throw new RegistroException("Nivel de log inválido: '{$nivel}'", 'WARNING', 1001);
        }

        if (trim($mensaje) === '') {
            throw new RegistroException('El mensaje del registro no puede estar vacío.', 'ERROR', 1002);
        }

        $fecha = date('Y-m-d H:i:s');
        $this->logs[] = "[{$fecha}] [{$nivelNormalizado}] {$mensaje}";
    }

    /** @return string[] */
    public function obtenerRegistros(): array
    {
        return $this->logs;
    }
}

// --- Demostración ---
$logger = new SistemaRegistros();
$intentos = [
    ['INFO', 'Aplicación iniciada correctamente.'],
    ['WARNING', 'Uso de memoria al 75%.'],
    ['DEBUG_INVALIDO', 'Esto debe lanzar excepción.'],
    ['ERROR', '   '],
];

echo "<h3>Ejercicio 68: Sistema de Registros (Excepciones)</h3><br>\n";

// Manejo de excepciones con try/catch/finally para garantizar cierre
foreach ($intentos as [$nivel, $mensaje]) {
    try {
        $logger->registrar($nivel, $mensaje);
        echo "Registrado [{$nivel}]: {$mensaje}<br>\n";
    } catch (RegistroException $e) {
        echo "Excepción capturada (Código {$e->getCode()}, Nivel {$e->getNivel()}): {$e->getMessage()}<br>\n";
    } finally {
        echo "-> Intento de registro procesado.<br>\n";
    }
}

echo "<br><strong>Historial almacenado (" . count($logger->obtenerRegistros()) . " entradas):</strong><br>\n";
foreach ($logger->obtenerRegistros() as $linea) {
    echo "{$linea}<br>\n";
}
