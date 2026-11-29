<?php
declare(strict_types=1);

/**
 * Ejercicio 18: PerfilUsuario
 * Conceptos clave:
 * - Diferencia entre modificadores de acceso:
 *   - public: accesible desde cualquier lugar.
 *   - protected: accesible dentro de la clase y sus subclases.
 *   - private: accesible únicamente dentro de la propia clase.
 * - Cambio de contraseña controlado sin exponer el hash/clave privada directamente.
 */
class PerfilUsuario
{
    // Propiedades con distintos niveles de visibilidad
    public string $nombreVisible = '';
    protected string $correoInterno = '';
    private string $passwordHash = '';

    // Métodos de configuración y acceso
    public function configurarCuenta(string $nombreVisible, string $correo, string $passwordInicial): string
    {
        $this->nombreVisible = trim($nombreVisible);
        $this->correoInterno = trim($correo);
        $this->passwordHash = password_hash($passwordInicial, PASSWORD_DEFAULT);

        return "Cuenta configurada para {$this->nombreVisible}.";
    }

    public function getCorreoInterno(): string
    {
        return $this->correoInterno;
    }

    // Métodos de seguridad y validación de contraseña
    public function cambiarPassword(string $passwordActual, string $passwordNueva): string
    {
        if (!password_verify($passwordActual, $this->passwordHash)) {
            return "Error: La contraseña actual es incorrecta.";
        }

        if (strlen($passwordNueva) < 6) {
            return "Error: La nueva contraseña debe tener al menos 6 caracteres.";
        }

        $this->passwordHash = password_hash($passwordNueva, PASSWORD_DEFAULT);
        return "Contraseña actualizada correctamente.";
    }

    public function verificarPassword(string $password): bool
    {
        return password_verify($password, $this->passwordHash);
    }
}

// Subclase para demostrar acceso a propiedad protected vs private
class PerfilAdministrador extends PerfilUsuario
{
    public function mostrarCorreoDesdeSubclase(): string
    {
        // Puede acceder a $this->correoInterno (protected), pero NO a $this->passwordHash (private)
        return "Acceso desde subclase al correo protegido: {$this->correoInterno}";
    }
}

// Creación de instancia
$perfil = new PerfilAdministrador();

// Ejecución de pruebas y salida en pantalla
echo "<h3>Modificadores de Acceso (public, protected, private)</h3><br>\n";
echo $perfil->configurarCuenta('JuanMotta', 'juan@ejemplo.com', 'clave123') . "<br>\n";

// Acceso directo a propiedad public
echo "Nombre visible (public): {$perfil->nombreVisible}<br>\n";
// Acceso controlado a protected desde subclase
echo $perfil->mostrarCorreoDesdeSubclase() . "<br>\n";

// Cambio de contraseña controlado (private)
echo $perfil->cambiarPassword('incorrecta', 'nueva123') . "<br>\n"; // Falla
echo $perfil->cambiarPassword('clave123', '123') . "<br>\n";        // Falla (< 6 chars)
echo $perfil->cambiarPassword('clave123', 'segura2026') . "<br>\n"; // Éxito
echo "¿Nueva clave válida?: " . ($perfil->verificarPassword('segura2026') ? 'Sí' : 'No') . "<br>\n";
