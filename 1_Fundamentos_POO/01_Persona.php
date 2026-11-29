<?php
    namespace ejercicio1;

    // Las clases usan la convención PascalCase
    class Persona{
        // Una clase es una plantilla

        // nombre, apellido, edad, documento (ATRIBUTOS)}

        public string $nombre;
        public string $apellido;
        public int $edad;
        public int $documento;
    }
    
    // Crear un objeto o Instanciar una clase
    $persona1 = new Persona();

    //Asignando valores al objeto
    $persona1->nombre = "Jaime";
    $persona1->apellido = "Ladino";
    $persona1->edad = 18;
    $persona1->documento = 111111;

    //Mostrar Valores del objeto
    echo $persona1->nombre . "<br>";
    echo $persona1->apellido . "<br>";
    echo $persona1->edad . "<br>";
    echo $persona1->documento . "<br>";


?>