<?php
declare(strict_types=1);

/**
 * Ejercicio 62: Sistema de usuarios (Principio de Responsabilidad Única - SRP)
 * Conceptos clave:
 * - Cada clase tiene una única razón para cambiar.
 * - Usuario: representa los datos y reglas básicas de la entidad.
 * - RepositorioUsuario: gestiona el almacenamiento en memoria y búsqueda.
 * - NotificadorUsuario: se encarga exclusivamente de emitir notificaciones.
 */
// Responsabilidad única: entidad de dominio Usuario con validaciones básicas
class Usuario
{
    public function __construct(
        private readonly int $id,
        private string $nombre,
        private string $email
    ) {
        $this->setEmail($email);
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setNombre(string $nombre): void
    {
        if (trim($nombre) === '') {
            throw new InvalidArgumentException('El nombre no puede estar vacío.');
        }
        $this->nombre = $nombre;
    }

    public function setEmail(string $email): void
    {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException("Correo inválido: {$email}");
        }
        $this->email = $email;
    }
}

// Responsabilidad única: persistencia y consulta en memoria
class RepositorioUsuario
{
    /** @var array<int, Usuario> */
    private array $usuarios = [];

    public function guardar(Usuario $usuario): void
    {
        $this->usuarios[$usuario->getId()] = $usuario;
    }

    public function buscarPorId(int $id): ?Usuario
    {
        return $this->usuarios[$id] ?? null;
    }

    /** @return Usuario[] */
    public function listarTodos(): array
    {
        return array_values($this->usuarios);
    }
}

// Responsabilidad única: envío de notificaciones al usuario
class NotificadorUsuario
{
    public function enviarBienvenida(Usuario $usuario): string
    {
        return "Correo enviado a {$usuario->getEmail()}: ¡Bienvenido(a), {$usuario->getNombre()}!";
    }

    public function enviarCambioDatos(Usuario $usuario): string
    {
        return "Correo enviado a {$usuario->getEmail()}: Tu perfil ha sido actualizado.";
    }
}

// --- Demostración ---
$repositorio = new RepositorioUsuario();
$notificador = new NotificadorUsuario();

$usuario1 = new Usuario(1, 'Laura Gómez', 'laura.gomez@ejemplo.com');
$usuario2 = new Usuario(2, 'Carlos Ruiz', 'carlos.ruiz@ejemplo.com');

$repositorio->guardar($usuario1);
$repositorio->guardar($usuario2);

echo "<h3>Ejercicio 62: Sistema de Usuarios (SRP)</h3><br>\n";
foreach ($repositorio->listarTodos() as $usuario) {
    echo "Registrado [{$usuario->getId()}]: {$usuario->getNombre()} ({$usuario->getEmail()})<br>\n";
    echo $notificador->enviarBienvenida($usuario) . "<br>\n";
}

$encontrado = $repositorio->buscarPorId(1);
if ($encontrado !== null) {
    $encontrado->setNombre('Laura Gómez Pérez');
    echo $notificador->enviarCambioDatos($encontrado) . "<br>\n";
}
