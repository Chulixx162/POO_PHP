<?php

declare(strict_types=1);

/**
 * Ejercicio 26: Registro de sesiones
 * Uso de __destruct() para mostrar cuándo se cierra o destruye una sesión.
 */
class RegistroSesiones
{
    // Propiedades de la sesión
    private string $idSesion;
    private string $usuario;

    // Constructor: inicia la sesión y genera un identificador único
    public function __construct(string $usuario)
    {
        $this->usuario = $usuario;
        $this->idSesion = bin2hex(random_bytes(4));
        echo "Sesión [{$this->idSesion}] iniciada para el usuario '{$this->usuario}'.<br>\n";
    }

    // Método de instancia para registrar una acción
    public function registrarActividad(string $accion): void
    {
        echo "Sesión [{$this->idSesion}] ({$this->usuario}): {$accion}.<br>\n";
    }

    // Se ejecuta automáticamente al hacer unset() o al finalizar el script
    public function __destruct()
    {
        echo "Sesión [{$this->idSesion}] cerrada y destruida para '{$this->usuario}'.<br>\n";
    }
}

// Pruebas del ciclo de vida de la sesión
$sesion1 = new RegistroSesiones('maria.lopez');
$sesion1->registrarActividad('Consultó el catálogo');

// Destrucción explícita con unset()
unset($sesion1);

$sesion2 = new RegistroSesiones('juan.perez');
$sesion2->registrarActividad('Actualizó su perfil');
echo "Fin del flujo principal (la sesión restante se destruirá automáticamente).<br>\n";
