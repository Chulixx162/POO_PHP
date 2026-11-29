<?php

declare(strict_types=1);

/**
 * Ejercicio 38: Usuario y Administrador
 * Acceso directo a propiedades y métodos protected desde la subclase.
 */
class Usuario
{
    // Constructor: inicializa credenciales y estado del usuario
    public function __construct(
        protected string $username,
        protected string $correo,
        protected bool $activo = true
    ) {
    }

    // Método protegido accesible solo desde la clase y sus subclases
    protected function cambiarEstado(bool $estado): void
    {
        $this->activo = $estado;
    }

    // Método público de consulta
    public function obtenerPerfil(): string
    {
        $estadoTexto = $this->activo ? 'Activo' : 'Suspendido';
        return "Usuario: {$this->username} ({$this->correo}) | Estado: {$estadoTexto}";
    }
}

// Clase hija que hereda de Usuario
class Administrador extends Usuario
{
    // Constructor: llama al constructor padre con parent::
    public function __construct(
        string $username,
        string $correo,
        private string $nivelAcceso = 'superadmin'
    ) {
        parent::__construct($username, $correo, true);
    }

    // Accede a propiedades y métodos protected heredados para gestionar otro usuario
    public function suspenderCuentaPropia(): string
    {
        $this->cambiarEstado(false);
        return "El administrador {$this->username} ({$this->nivelAcceso}) ha cambiado su estado a suspendido.";
    }

    public function reactivarCuentaPropia(): string
    {
        $this->cambiarEstado(true);
        return "El administrador {$this->username} ha reactivado su cuenta.";
    }
}

// Pruebas de acceso protected en subclase
$usuario = new Usuario('jrodriguez', 'jrodriguez@ejemplo.com');
$admin = new Administrador('admin_sena', 'admin@ejemplo.com', 'root');

echo $usuario->obtenerPerfil() . "<br>\n";
echo $admin->obtenerPerfil() . "<br>\n";
echo $admin->suspenderCuentaPropia() . "<br>\n";
echo $admin->obtenerPerfil() . "<br>\n";
echo $admin->reactivarCuentaPropia() . "<br>\n";
echo $admin->obtenerPerfil() . "<br>\n";
