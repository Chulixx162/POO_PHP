<?php
declare(strict_types=1);

/**
 * Ejercicio 63: Sistema de notificaciones (Principio Abierto/Cerrado - OCP)
 * Conceptos clave:
 * - Abierto para extensión, cerrado para modificación.
 * - GestorNotificaciones depende de CanalNotificacionInterface y no necesita
 *   modificarse cuando se agregan nuevos canales (Email, SMS, Push, Slack).
 */
// Abstracción que permite extender canales sin modificar el gestor (OCP)
interface CanalNotificacionInterface
{
    public function enviar(string $destinatario, string $mensaje): string;
}

// Implementaciones concretas extensibles del contrato de notificación
class CanalEmail implements CanalNotificacionInterface
{
    public function enviar(string $destinatario, string $mensaje): string
    {
        return "[EMAIL -> {$destinatario}]: {$mensaje}";
    }
}

class CanalSMS implements CanalNotificacionInterface
{
    public function enviar(string $destinatario, string $mensaje): string
    {
        return "[SMS -> {$destinatario}]: {$mensaje}";
    }
}

class CanalPush implements CanalNotificacionInterface
{
    public function enviar(string $destinatario, string $mensaje): string
    {
        return "[PUSH -> {$destinatario}]: {$mensaje}";
    }
}

// Nuevo canal agregado sin tocar GestorNotificaciones
class CanalSlack implements CanalNotificacionInterface
{
    public function enviar(string $destinatario, string $mensaje): string
    {
        return "[SLACK #{$destinatario}]: {$mensaje}";
    }
}

// Clase cerrada a modificación: depende solo de la interfaz de canal
class GestorNotificaciones
{
    /** @var CanalNotificacionInterface[] */
    private array $canales = [];

    public function agregarCanal(CanalNotificacionInterface $canal): void
    {
        $this->canales[] = $canal;
    }

    /** @return string[] */
    public function notificarATodos(string $destinatario, string $mensaje): array
    {
        $resultados = [];
        foreach ($this->canales as $canal) {
            $resultados[] = $canal->enviar($destinatario, $mensaje);
        }

        return $resultados;
    }
}

// --- Demostración ---
$gestor = new GestorNotificaciones();
$gestor->agregarCanal(new CanalEmail());
$gestor->agregarCanal(new CanalSMS());
$gestor->agregarCanal(new CanalPush());
$gestor->agregarCanal(new CanalSlack());

echo "<h3>Ejercicio 63: Sistema de Notificaciones (OCP)</h3><br>\n";
$envios = $gestor->notificarATodos('soporte-equipo', 'El servidor de producción fue actualizado.');
foreach ($envios as $registro) {
    echo $registro . "<br>\n";
}
