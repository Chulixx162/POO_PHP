<?php

declare(strict_types=1);

/**
 * Ejercicio 46: Sistema de autenticación
 * Patrón: Interfaces.
 * La interfaz Autenticable establece el contrato de verificación de credenciales,
 * permitiendo intercambiar estrategias (Password, Token, OAuth) de forma transparente.
 */

// Contrato (interfaz) común
interface Autenticable
{
    public function autenticar(array $credenciales): bool;

    public function obtenerMetodo(): string;
}

// Implementación concreta
class AutenticacionPassword implements Autenticable
{
    /** @var array<string, string> */
    private array $usuarios = [
        'admin' => 'secreto123',
        'maria' => 'clave2026',
    ];

    public function autenticar(array $credenciales): bool
    {
        $usuario = $credenciales['usuario'] ?? '';
        $password = $credenciales['password'] ?? '';

        return isset($this->usuarios[$usuario]) && $this->usuarios[$usuario] === $password;
    }

    public function obtenerMetodo(): string
    {
        return 'Usuario y Contraseña';
    }
}

// Implementación concreta
class AutenticacionToken implements Autenticable
{
    /** @var string[] */
    private array $tokensValidos = [
        'tok_live_998877',
        'tok_test_112233',
    ];

    public function autenticar(array $credenciales): bool
    {
        $token = $credenciales['token'] ?? '';
        return in_array($token, $this->tokensValidos, true);
    }

    public function obtenerMetodo(): string
    {
        return 'Token Bearer';
    }
}

// Implementación concreta
class AutenticacionOAuth implements Autenticable
{
    public function __construct(
        private string $proveedor = 'Google'
    ) {
    }

    public function autenticar(array $credenciales): bool
    {
        $codigoOAuth = $credenciales['oauth_code'] ?? '';
        return $codigoOAuth !== '' && str_starts_with($codigoOAuth, 'oauth_');
    }

    public function obtenerMetodo(): string
    {
        return "OAuth 2.0 ({$this->proveedor})";
    }
}

// Función polimórfica que acepta cualquier subtipo
function probarLogin(Autenticable $estrategia, array $credenciales): void
{
    $estado = $estrategia->autenticar($credenciales) ? 'EXITOSA' : 'FALLIDA';
    echo "Autenticación [{$estrategia->obtenerMetodo()}]: {$estado}<br>\n";
}

// Pruebas e instanciación
probarLogin(new AutenticacionPassword(), ['usuario' => 'admin', 'password' => 'secreto123']);
probarLogin(new AutenticacionToken(), ['token' => 'tok_invalido']);
probarLogin(new AutenticacionOAuth('GitHub'), ['oauth_code' => 'oauth_xyz789']);
