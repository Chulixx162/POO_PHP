<?php
declare(strict_types=1);

/**
 * Ejercicio 12: UsuarioSistema
 * Conceptos clave:
 * - Uso de métodos Getters y Setters para leer y asignar atributos privados.
 * - Validación de formato de correo y roles permitidos dentro de los setters.
 */
class UsuarioSistema
{
    // Atributos privados (encapsulados)
    private string $username = '';
    private string $email = '';
    private string $rol = 'invitado';
    private bool $activo = true;

    // Getters y setters con validación
    public function getUsername(): string
    {
        return $this->username;
    }

    public function setUsername(string $username): string
    {
        $limpio = trim($username);
        if (strlen($limpio) < 3) {
            return "Error: El username debe tener al menos 3 caracteres.";
        }
        $this->username = $limpio;
        return "Username asignado: {$this->username}";
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): string
    {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return "Error: El email '{$email}' no tiene un formato válido.";
        }
        $this->email = $email;
        return "Email asignado: {$this->email}";
    }

    public function getRol(): string
    {
        return $this->rol;
    }

    public function setRol(string $rol): string
    {
        $rolesPermitidos = ['admin', 'editor', 'usuario', 'invitado'];
        $rolNormalizado = strtolower(trim($rol));

        if (!in_array($rolNormalizado, $rolesPermitidos, true)) {
            return "Error: Rol '{$rol}' no permitido. Use: " . implode(', ', $rolesPermitidos);
        }

        $this->rol = $rolNormalizado;
        return "Rol actualizado a: {$this->rol}";
    }

    public function isActivo(): bool
    {
        return $this->activo;
    }

    public function setActivo(bool $activo): void
    {
        $this->activo = $activo;
    }

    // Método de consulta
    public function resumen(): string
    {
        $estado = $this->activo ? 'Activo' : 'Inactivo';
        return "Usuario: {$this->username} | Email: {$this->email} | Rol: {$this->rol} | Estado: {$estado}";
    }
}

// Creación de instancia
$usuario = new UsuarioSistema();

// Ejecución de pruebas y salida en pantalla
echo "<h3>Gestión de Usuario del Sistema</h3><br>\n";
echo $usuario->setUsername('ab') . "<br>\n"; // Inválido
echo $usuario->setUsername('motta_dev') . "<br>\n";
echo $usuario->setEmail('correo-invalido') . "<br>\n"; // Inválido
echo $usuario->setEmail('motta@ejemplo.com') . "<br>\n";
echo $usuario->setRol('superdios') . "<br>\n"; // Inválido
echo $usuario->setRol('admin') . "<br>\n";
$usuario->setActivo(true);
echo $usuario->resumen() . "<br>\n";
