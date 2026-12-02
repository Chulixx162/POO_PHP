<?php

class AutoLavado{
    private string $propietario = " ";
    private string $placaVehiculo = " ";
    public string $jornada;
    
    public function setPropietario (string $nombre): void {
        $this->propietario=$nombre;
    } 
    public function getPropietario(): string{
        return $this->propietario;
    }
    public function setPlacaVehiculo (string $placa): void {
        $this->placaVehiculo=$placa;
    } 
    public function getPlacaVehiculo(): string{
        return $this->placaVehiculo;
    }
}
$Vehiculo = new AutoLavado();
$Vehiculo->setPropietario("caballero");
$Vehiculo->setPlacaVehiculo("ABC123");
$Vehiculo->jornada="diurna";

echo $Vehiculo->getPropietario() ."<br>";
echo $Vehiculo->getPlacaVehiculo() ."<br>";
echo $Vehiculo->jornada ."<br>";

?>