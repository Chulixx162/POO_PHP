<?php
// clase
class Gymnasio{

    //Atributos de la clase
    public string $nombre;
    public float $mensualidad;
    public int $cantMaquinas;
    private int $cantPersonal;
    private int $cantClientes;
    private string $cuentaBancaria;
    public string $ubicacion;

    //Metodos de la clase
    public function hacerPublicidad():string {
        return "Somos el gran gymnasio {$this->nombre}, estamos ubicados en {$this->ubicacion} y manejamos una mensualidad de COP {$this->mensualidad}";
    }
    public function cantidadMaquinas():string {
        return "Contamos con {$this->cantMaquinas} maquinas en total en el gym";
    }
    public function getCuentaBancaria():string {
        return "Nuestra cuenta es {$this->cuentaBancaria} del gymnasio {$this->nombre}";
    }
    public function setCuentaBancaria(string $cuenta):void {
        $this->cuentaBancaria = $cuenta;
    }
    public function getCantClientes():string  {
        return "son: {$this->cantClientes} clientes del gymnasio {$this->nombre}";
    }
    public function setCantClientes( int $clientes):void {
        $this->cantClientes = $clientes;
    }
    public function getCantPersonal():string {
        return "son: {$this->cantPersonal} los del personal del gymnasio {$this->nombre}";
    }
    public function setCantPersonal(int $personal):void {
        $this->cantPersonal = $personal;
    }
}
// crear objetos de la clase
$Gymnasio1 = new Gymnasio();

$Gymnasio1->nombre = "Cabrejo";
$Gymnasio1->mensualidad = 85000;
$Gymnasio1->cantMaquinas = 50;
$Gymnasio1->setCantPersonal(50) ;
$Gymnasio1->setCantClientes(100);
$Gymnasio1->setCuentaBancaria("123-456-789");
$Gymnasio1->ubicacion = "calle 24 A 59 #03";

// mostrar
echo $Gymnasio1->hacerPublicidad() . "<br>"; 
echo $Gymnasio1->cantidadMaquinas() . "<br>";
echo $Gymnasio1->getCuentaBancaria() . "<br>";
echo $Gymnasio1->getCantClientes() . "<br>";
echo $Gymnasio1->getCantPersonal() . "<br>";

?>