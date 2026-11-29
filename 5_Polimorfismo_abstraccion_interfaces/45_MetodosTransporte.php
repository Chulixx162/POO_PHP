<?php

declare(strict_types=1);

/**
 * Ejercicio 45: Métodos de transporte
 * Patrón: Polimorfismo.
 * Avion, Barco y Tren implementan la misma interfaz Transporte para calcular
 * el tiempo estimado y el costo de un viaje según la distancia en kilómetros.
 */

// Contrato (interfaz) común
interface Transporte
{
    public function obtenerTipo(): string;

    public function calcularTiempoHoras(float $distanciaKm): float;

    public function calcularCosto(float $distanciaKm): float;
}

// Implementación concreta
class Avion implements Transporte
{
    public function __construct(
        private float $velocidadPromedioKmH = 850.0,
        private float $tarifaPorKm = 0.45
    ) {
    }

    public function obtenerTipo(): string
    {
        return 'Avión';
    }

    public function calcularTiempoHoras(float $distanciaKm): float
    {
        return ($distanciaKm / $this->velocidadPromedioKmH) + 1.5; // Incluye embarque
    }

    public function calcularCosto(float $distanciaKm): float
    {
        return ($distanciaKm * $this->tarifaPorKm) + 80.0; // Tasa aeroportuaria
    }
}

// Implementación concreta
class Barco implements Transporte
{
    public function __construct(
        private float $velocidadPromedioKmH = 40.0,
        private float $tarifaPorKm = 0.20
    ) {
    }

    public function obtenerTipo(): string
    {
        return 'Barco';
    }

    public function calcularTiempoHoras(float $distanciaKm): float
    {
        return $distanciaKm / $this->velocidadPromedioKmH;
    }

    public function calcularCosto(float $distanciaKm): float
    {
        return ($distanciaKm * $this->tarifaPorKm) + 35.0; // Tarifa portuaria
    }
}

// Implementación concreta
class Tren implements Transporte
{
    public function __construct(
        private float $velocidadPromedioKmH = 180.0,
        private float $tarifaPorKm = 0.25
    ) {
    }

    public function obtenerTipo(): string
    {
        return 'Tren';
    }

    public function calcularTiempoHoras(float $distanciaKm): float
    {
        return $distanciaKm / $this->velocidadPromedioKmH;
    }

    public function calcularCosto(float $distanciaKm): float
    {
        return $distanciaKm * $this->tarifaPorKm;
    }
}

// Pruebas e instanciación
$distancia = 600.0;
/** @var Transporte[] $transportes */
$transportes = [new Avion(), new Barco(), new Tren()];

echo "Cotización para viaje de {$distancia} km:<br>\n";
foreach ($transportes as $transporte) {
    $tiempo = number_format($transporte->calcularTiempoHoras($distancia), 2);
    $costo = number_format($transporte->calcularCosto($distancia), 2);
    echo "{$transporte->obtenerTipo()} -> Tiempo: {$tiempo} h | Costo: \${$costo}<br>\n";
}
