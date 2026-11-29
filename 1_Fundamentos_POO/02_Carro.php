<?php
    namespace ejercicio2;

    class Carro{
        //Declarar propiedades o Atributos
        
        public string $color;
        public string $marca;
        public string $modelo;
        public string $placa;

        //Métodos
        // 1. Presentar el carro
        // 2. Arrancar
        // 3. Frenar
        // 4. Volar

        public function presentar(string $color, string $marca, string $modelo, string $placa): string
        {
            return "Este es un {$marca}, modelo {$modelo}, con un color {$color}, y la placa es: {$placa}";
        }
        
        public function arrancar(string $marca): string
        {
            return "El carro de marca {$marca} ha arrancado";
        }

        public function frenar(string $marca): string
        {
            return "El carro de marca {$marca} ha frenado";
        }

         public function volar(string $marca): string
        {
            return "El carro de marca {$marca} ha volado";
        }


        // sin retornar valores
        public function presentarNuevo(string $color, string $marca, string $modelo, string $placa): void
        {
            echo "Este es un {$marca}, modelo {$modelo}, con un color {$color}, y la placa es: {$placa}  <br>";
        }
    }

    // crear el objeto o la intancia
    $carro1 = new Carro();
    $carro2 = new Carro();

    // asignar los valores a el objeto #1
    $carro1->color = "rojo";
    $carro1->marca = "Toyota";
    $carro1->modelo = "fortuner";
    $carro1->placa = "ABC123";
    $carro1->marca = "BYD";

    //Carro2
    $carro2->color = "azul";
    $carro2->marca = "Honda";
    $carro2->modelo = "Civic";
    $carro2->placa = "XYZ789";


    $carro1->presentarNuevo($carro1->color, $carro1->marca, $carro1->modelo, $carro1->placa) ;

    echo "<br>";

    //Pasar las propiedades a el metodo presentar 
    echo $carro1->presentar($carro1->color, $carro1->marca, $carro1->modelo, $carro1->placa) . "<br>";
    echo $carro2->presentar($carro2->color, $carro2->marca, $carro2->modelo, $carro2->placa) . "<br>";
    echo $carro1->arrancar($carro1->marca) . "<br>";
    echo $carro2->arrancar($carro2->marca) . "<br>";
    echo $carro1->frenar($carro1->marca) . "<br>";
    echo $carro2->frenar($carro2->marca) . "<br>";
    echo $carro1->volar($carro1->marca) . "<br>";
    echo $carro2->volar($carro2->marca) . "<br>";


?>