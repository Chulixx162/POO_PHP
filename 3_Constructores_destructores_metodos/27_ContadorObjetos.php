<?php

declare(strict_types=1);

/**
 * Ejercicio 27: Contador de objetos
 * Propiedades estáticas para contabilizar instancias creadas y actualmente activas.
 */
class ContadorObjetos
{
    // Propiedades estáticas compartidas entre todas las instancias
    private static int $instanciasCreadas = 0;
    private static int $instanciasActivas = 0;

    // Constructor: incrementa los contadores al crear el objeto
    public function __construct(
        private string $etiqueta
    ) {
        self::$instanciasCreadas++;
        self::$instanciasActivas++;
    }

    // Destructor: decrementa las instancias activas al liberar el objeto
    public function __destruct()
    {
        self::$instanciasActivas--;
    }

    // Método de instancia
    public function getEtiqueta(): string
    {
        return $this->etiqueta;
    }

    // Métodos estáticos de consulta
    public static function getInstanciasCreadas(): int
    {
        return self::$instanciasCreadas;
    }

    public static function getInstanciasActivas(): int
    {
        return self::$instanciasActivas;
    }
}

// Pruebas de conteo de instancias
$obj1 = new ContadorObjetos('Conexión A');
$obj2 = new ContadorObjetos('Conexión B');
$obj3 = new ContadorObjetos('Conexión C');

echo 'Instancias creadas: ' . ContadorObjetos::getInstanciasCreadas() . "<br>\n";
echo 'Instancias activas: ' . ContadorObjetos::getInstanciasActivas() . "<br>\n";

unset($obj2);
echo "Tras eliminar {$obj1->getEtiqueta()}? No, se eliminó Conexión B.<br>\n";
echo 'Instancias creadas: ' . ContadorObjetos::getInstanciasCreadas() . "<br>\n";
echo 'Instancias activas: ' . ContadorObjetos::getInstanciasActivas() . "<br>\n";
