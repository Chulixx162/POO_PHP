<?php

declare(strict_types=1);

/**
 * Ejercicio 44: Notificaciones
 * Patrón: Interfaces.
 * La interfaz Notificable define el contrato enviar() para desacoplar el canal
 * de envío (Email, SMS, Push) del código que dispara las notificaciones.
 */

// Contrato (interfaz) común
interface Notificable
{
    public function enviar(string $destinatario, string $mensaje): string;
}

// Implementación concreta
class EmailNotificacion implements Notificable
{
    public function __construct(
        private string $remitente = 'no-reply@sistema.com'
    ) {
    }

    public function enviar(string $destinatario, string $mensaje): string
    {
        return "[EMAIL] De: {$this->remitente} | Para: {$destinatario} | Mensaje: {$mensaje}";
    }
}

// Implementación concreta
class SMSNotificacion implements Notificable
{
    public function enviar(string $destinatario, string $mensaje): string
    {
        $recorte = mb_substr($mensaje, 0, 160);
        return "[SMS] Teléfono: {$destinatario} | Texto: {$recorte}";
    }
}

// Implementación concreta
class PushNotificacion implements Notificable
{
    public function __construct(
        private string $aplicacion = 'MiApp'
    ) {
    }

    public function enviar(string $destinatario, string $mensaje): string
    {
        return "[PUSH - {$this->aplicacion}] Dispositivo: {$destinatario} | Alerta: {$mensaje}";
    }
}

// Función polimórfica que acepta cualquier subtipo
function despacharAlerta(Notificable $canal, string $destinatario, string $mensaje): void
{
    echo $canal->enviar($destinatario, $mensaje) . "<br>\n";
}

// Pruebas e instanciación
despacharAlerta(new EmailNotificacion(), 'usuario@ejemplo.com', 'Su factura ha sido generada.');
despacharAlerta(new SMSNotificacion(), '+57 300 123 4567', 'Código de verificación: 849201.');
despacharAlerta(new PushNotificacion('TiendaPro'), 'token_dispositivo_abc', 'Tu pedido está en camino.');
