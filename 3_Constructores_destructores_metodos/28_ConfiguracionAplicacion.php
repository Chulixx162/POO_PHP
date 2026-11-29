<?php

declare(strict_types=1);

/**
 * Ejercicio 28: Configuración de aplicación
 * Constantes de clase tipadas (PHP 8.3) para versión, entorno, moneda y parámetros globales.
 */
class ConfiguracionAplicacion
{
    // Constantes de configuración global
    public const string NOMBRE_APP = 'Sistema Académico SENA';
    public const string VERSION = '2.4.0';
    public const string ENTORNO = 'produccion';
    public const string MONEDA = 'COP';
    public const int MAX_INTENTOS_LOGIN = 3;

    // Método de instancia que resume las constantes de la clase
    public function obtenerResumenConfiguracion(): string
    {
        return sprintf(
            '%s v%s | Entorno: %s | Moneda: %s | Máx. intentos login: %d',
            self::NOMBRE_APP,
            self::VERSION,
            self::ENTORNO,
            self::MONEDA,
            self::MAX_INTENTOS_LOGIN
        );
    }
}

// Acceso directo a constantes de clase e instanciación
echo 'Aplicación: ' . ConfiguracionAplicacion::NOMBRE_APP . "<br>\n";
echo 'Versión: ' . ConfiguracionAplicacion::VERSION . "<br>\n";
echo 'Moneda: ' . ConfiguracionAplicacion::MONEDA . "<br>\n";

$config = new ConfiguracionAplicacion();
echo $config->obtenerResumenConfiguracion() . "<br>\n";
