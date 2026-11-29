<?php
declare(strict_types=1);

/**
 * Autoloader PSR-4 simple para el espacio de nombres App\.
 */
// Autoloader PSR-4: traduce namespaces App\ a rutas físicas en src/
spl_autoload_register(function (string $clase): void {
    $prefijo = 'App\\';
    $directorioBase = __DIR__ . '/src/';

    if (!str_starts_with($clase, $prefijo)) {
        return;
    }

    $claseRelativa = substr($clase, strlen($prefijo));
    $archivo = $directorioBase . str_replace('\\', '/', $claseRelativa) . '.php';

    if (file_exists($archivo)) {
        require_once $archivo;
    }
});
