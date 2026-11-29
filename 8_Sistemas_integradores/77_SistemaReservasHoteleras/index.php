<?php
declare(strict_types=1);

/**
 * Ejercicio 77: Sistema de Reservas Hoteleras
 */
// Carga de dependencias
require_once __DIR__ . '/EstadoHabitacion.php';
require_once __DIR__ . '/Habitacion.php';
require_once __DIR__ . '/Huesped.php';
require_once __DIR__ . '/ReservaHotel.php';
require_once __DIR__ . '/Hotel.php';

// Flujo principal de demostración: habitaciones, reserva y cancelación
$hotel = new Hotel('Hotel Mirador Real');
$hotel->agregarHabitacion(new Habitacion(101, 'Estándar', 180000));
$hotel->agregarHabitacion(new Habitacion(202, 'Suite', 350000));

$huesped = new Huesped('CC-109876', 'Santiago Paredes', '3001234567');

echo "<h3>Ejercicio 77: Sistema de Reservas Hoteleras ({$hotel->getNombre()})</h3><br>\n";

$reserva = $hotel->crearReserva($huesped, 202, 3);
echo $reserva->obtenerResumen() . "<br>\n";
echo "Habitaciones disponibles ahora: " . count($hotel->obtenerDisponibles()) . "<br>\n";

$reserva->cancelar();
echo "<br>Tras cancelar la reserva:<br>\n";
echo $reserva->obtenerResumen() . "<br>\n";
echo "Habitaciones disponibles ahora: " . count($hotel->obtenerDisponibles()) . "<br>\n";
