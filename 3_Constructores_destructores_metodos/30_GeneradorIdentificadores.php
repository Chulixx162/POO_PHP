<?php

declare(strict_types=1);

/**
 * Ejercicio 30: Generador de identificadores
 * Propiedades y métodos estáticos para generar IDs secuenciales con prefijo (ej. USR-0001).
 */
class GeneradorIdentificadores
{
    // Propiedad estática compartida para llevar los contadores por prefijo
    /** @var array<string, int> */
    private static array $secuencias = [];

    // Genera el siguiente identificador formateado para un prefijo dado
    public static function generar(string $prefijo = 'ID', int $longitud = 4): string
    {
        $prefijoLimpio = strtoupper(trim($prefijo));
        if ($prefijoLimpio === '') {
            throw new InvalidArgumentException('El prefijo no puede estar vacío.');
        }

        if (!isset(self::$secuencias[$prefijoLimpio])) {
            self::$secuencias[$prefijoLimpio] = 0;
        }

        self::$secuencias[$prefijoLimpio]++;
        $numeroFormateado = str_pad((string) self::$secuencias[$prefijoLimpio], $longitud, '0', STR_PAD_LEFT);

        return "{$prefijoLimpio}-{$numeroFormateado}";
    }

    // Reinicia el contador de un prefijo específico
    public static function reiniciar(string $prefijo): void
    {
        $prefijoLimpio = strtoupper(trim($prefijo));
        self::$secuencias[$prefijoLimpio] = 0;
    }
}

// Pruebas de generación secuencial de IDs
echo GeneradorIdentificadores::generar('USR') . "<br>\n";
echo GeneradorIdentificadores::generar('USR') . "<br>\n";
echo GeneradorIdentificadores::generar('FAC') . "<br>\n";
echo GeneradorIdentificadores::generar('USR') . "<br>\n";

GeneradorIdentificadores::reiniciar('USR');
echo 'Después de reiniciar USR: ' . GeneradorIdentificadores::generar('USR') . "<br>\n";
