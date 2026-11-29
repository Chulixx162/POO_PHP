<?php
declare(strict_types=1);

/**
 * Autoloader PSR-4 para el sistema de gestión de proyectos.
 */
// Autoloader PSR-4: resuelve namespaces ProyectosApp\ hacia src/
spl_autoload_register(function (string $clase): void {
    $prefijo = 'ProyectosApp\\';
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
