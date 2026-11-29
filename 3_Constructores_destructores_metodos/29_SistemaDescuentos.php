<?php

declare(strict_types=1);

/**
 * Ejercicio 29: Sistema de descuentos
 * Métodos estáticos para calcular descuentos por porcentaje o por código de cupón.
 */
class SistemaDescuentos
{
    // Constante de clase con cupones y porcentajes válidos
    /** @var array<string, float> */
    private const array CUPONES_VALIDOS = [
        'BIENVENIDO10' => 10.0,
        'VIP20' => 20.0,
        'PROMO30' => 30.0,
    ];

    // Calcula el precio final aplicando un porcentaje de descuento
    public static function aplicarPorcentaje(float $precio, float $porcentaje): float
    {
        if ($precio < 0 || $porcentaje < 0 || $porcentaje > 100) {
            throw new InvalidArgumentException('Precio o porcentaje de descuento inválido.');
        }

        $descuento = $precio * ($porcentaje / 100);
        return round($precio - $descuento, 2);
    }

    // Calcula el precio final validando un cupón predefinido
    public static function aplicarCupon(float $precio, string $codigoCupon): float
    {
        $codigo = strtoupper(trim($codigoCupon));

        if (!array_key_exists($codigo, self::CUPONES_VALIDOS)) {
            throw new InvalidArgumentException("El cupón '{$codigoCupon}' no es válido.");
        }

        $porcentaje = self::CUPONES_VALIDOS[$codigo];
        return self::aplicarPorcentaje($precio, $porcentaje);
    }
}

// Pruebas de métodos estáticos (sin necesidad de instanciar, y también probando con instancia)
$precioOriginal = 250000.0;

echo "Precio original: \${$precioOriginal}<br>\n";
echo 'Con 15% de descuento: $' . SistemaDescuentos::aplicarPorcentaje($precioOriginal, 15) . "<br>\n";
echo "Con cupón VIP20: $" . SistemaDescuentos::aplicarCupon($precioOriginal, 'vip20') . "<br>\n";

try {
    SistemaDescuentos::aplicarCupon($precioOriginal, 'INVALIDO');
} catch (InvalidArgumentException $e) {
    echo 'Error de cupón: ' . $e->getMessage() . "<br>\n";
}
