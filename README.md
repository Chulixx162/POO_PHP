# Guía Teórica de POO en PHP 8.3

Material de referencia teórica que acompaña la ruta práctica de ejercicios en [`POO_PHP.md`](POO_PHP.md). Cada sección resume los conceptos clave del módulo correspondiente con ejemplos breves en PHP 8.3.

---

## Índice

1. [Introducción y bases en PHP 8.3](#introducción-y-bases-en-php-83)
   - [Los 4 pilares de la POO](#los-4-pilares-de-la-poo)
   - [Tipos de datos en PHP 8.3](#tipos-de-datos-en-php-83)
   - [Tipado estricto (`declare(strict_types=1);`)](#tipado-estricto-declarestrict_types1)
2. [Módulo 1 · Fundamentos de POO](#módulo-1--fundamentos-de-poo)
3. [Módulo 2 · Encapsulamiento y modificadores de acceso](#módulo-2--encapsulamiento-y-modificadores-de-acceso)
4. [Módulo 3 · Constructores, destructores y métodos](#módulo-3--constructores-destructores-y-métodos)
5. [Módulo 4 · Herencia](#módulo-4--herencia)
6. [Módulo 5 · Polimorfismo, abstracción e interfaces](#módulo-5--polimorfismo-abstracción-e-interfaces)
7. [Módulo 6 · Relaciones entre clases](#módulo-6--relaciones-entre-clases)
8. [Módulo 7 · Buenas prácticas y principios SOLID](#módulo-7--buenas-prácticas-y-principios-solid)
9. [Módulo 8 · Arquitectura de sistemas integradores](#módulo-8--arquitectura-de-sistemas-integradores)

---

## Introducción y bases en PHP 8.3

La **Programación Orientada a Objetos (POO)** organiza el software alrededor de **objetos** que combinan **datos** (propiedades/atributos) y **comportamiento** (métodos), en lugar de funciones sueltas y variables globales.

### Los 4 pilares de la POO

| Pilar | En qué consiste | Para qué sirve |
| --- | --- | --- |
| **Abstracción** | Modelar solo los atributos y comportamientos esenciales de una entidad del mundo real | Reducir la complejidad y enfocarse en lo importante |
| **Encapsulamiento** | Proteger el estado interno del objeto y exponer solo métodos controlados | Evitar datos inválidos y ocultar detalles internos |
| **Herencia** | Crear clases nuevas basadas en otras existentes (`extends`) | Reutilizar código y construir jerarquías lógicas |
| **Polimorfismo** | Permitir que clases distintas respondan al mismo método de forma diferente | Escribir código flexible que trabaje con abstracciones |

### Tipos de datos en PHP 8.3

En PHP moderno se tipan tanto las **propiedades** de una clase como los **parámetros** y el **valor de retorno** de sus métodos:

| Categoría | Tipo | Descripción / Ejemplo |
| --- | --- | --- |
| **Escalares** | `int`, `float`, `string`, `bool` | Enteros (`10`), decimales (`19.99`), texto (`'Hola'`), booleanos (`true`/`false`) |
| **Compuestos** | `array`, `object`, `callable`, `iterable` | Listas/mapas (`['a', 'b']`), instancias de clases, funciones ejecutables |
| **Especiales** | `null`, `mixed`, `void`, `never` | Ausencia de valor (`null`), cualquier tipo (`mixed`), sin retorno (`void`), nunca retorna porque lanza excepción o termina (`never`) |
| **Propios / Clase** | `Persona`, `self`, `static`, `parent` | Instancia de una clase concreta o referencia a la propia clase |
| **Nullables** | `?string`, `?int` | Acepta ese tipo **o** `null` (equivale a `string|null`) |
| **Tipos unión** | `int|float`, `float|string` | Acepta más de un tipo posible (por ejemplo retornar `float` o mensaje `string` de error) |

> **¿Qué significa `: void` en un método?**
> Indica que el método **ejecuta una acción pero no devuelve ningún valor** (por ejemplo imprimir en pantalla, guardar en una lista o cambiar el estado de una propiedad). Un método `void` puede usar `return;` vacío para salir antes, pero **no** puede hacer `return $algo;`.

### Tipado estricto (`declare(strict_types=1);`)

Por defecto, PHP convierte tipos automáticamente (por ejemplo, `"5"` a `5` si un parámetro espera `int`). Al colocar `declare(strict_types=1);` al inicio del archivo:

- PHP exige que los argumentos y valores de retorno coincidan exactamente con el tipo declarado; de lo contrario lanza un `TypeError`.
- Solo afecta las llamadas hechas desde ese archivo.
- Única excepción permitida: pasar un `int` donde se espera `float`.

```php
<?php
declare(strict_types=1);

function sumar(int $a, int $b): int
{
    return $a + $b;
}

sumar(5, 3);   // Correcto: 8
// sumar("5", 3); // TypeError en modo estricto
```

### Cómo ejecutar los ejercicios con Docker

El proyecto incluye [`docker-compose.yml`](docker-compose.yml) con Apache y PHP 8.3:

```bash
docker compose up -d
```

Luego abre en el navegador `http://localhost:8081/` y navega a cualquier carpeta o archivo `.php`.

---

## Módulo 1 · Fundamentos de POO

Carpeta: [`1_Fundamentos_POO/`](1_Fundamentos_POO/)

### Cómo crear una clase

Una clase se declara con la palabra reservada `class` seguida del nombre en `PascalCase` (ej. `Persona`, `CuentaBancaria`). Dentro de sus llaves `{ ... }` van:
1. **Constantes** (`const`) — opcionales.
2. **Propiedades / Atributos** — variables con modificador de acceso y tipo.
3. **Métodos** — funciones que operan sobre el objeto.

```php
class Persona
{
    // Propiedades tipadas (se recomienda darles un valor inicial o usar constructor)
    public string $nombre = '';
    public int $edad = 0;

    // Método con retorno string
    public function saludar(): string
    {
        return "Hola, soy {$this->nombre} y tengo {$this->edad} años.";
    }
}
```

### Cómo instanciar una clase (`new`)

**Instanciar** es crear un objeto real a partir de una clase usando la palabra clave `new`. Puedes crear tantos objetos como necesites de la misma clase; cada uno ocupa su propio espacio y guarda sus propios valores:

```php
$persona1 = new Persona(); // Primera instancia
$persona2 = new Persona(); // Segunda instancia independiente

$persona1->nombre = 'Ana';
$persona2->nombre = 'Luis';
```

- **Referencias en PHP**: si haces `$persona3 = $persona1;`, ambas variables apuntan al **mismo** objeto en memoria. Si quieres una copia independiente usa `$persona3 = clone $persona1;`.
- **Comprobar tipo**: `$persona1 instanceof Persona` devuelve `true`.

### El operador `->` vs. `::`

- **`->` (operador de objeto)**: se usa para acceder a **propiedades y métodos de una instancia** (`$persona1->nombre`, `$persona1->saludar()`, `$this->edad`).
  > **Ojo**: al usar `->`, el nombre de la propiedad **no lleva `$`** (`$this->nombre`, nunca `$this->$nombre`).
- **`::` (operador de resolución de ámbito)**: se usa para acceder a miembros de la **clase** sin necesidad de instancia, como constantes, propiedades/métodos `static` o llamadas a la clase padre (`self::CONTADOR`, `parent::calcularSalario()`, `Config::VERSION`).

### Teoría de los métodos en PHP

Un **método** es una función que vive dentro de una clase. Su firma completa sigue esta estructura:

```php
[visibilidad] [static] function nombreMetodo(Tipo $param1, Tipo $param2 = valorDefecto): TipoRetorno
```

Aspectos clave sobre los métodos:
- **Parámetros obligatorios vs. opcionales**: los parámetros con valor por defecto (ej. `float $descuento = 0.0`) son opcionales y deben ir **después** de los obligatorios.
- **Argumentos nombrados (PHP 8+)**: puedes pasar argumentos indicando su nombre, sin importar el orden: `crearUsuario(email: 'a@b.com', nombre: 'Ana')`.
- **Métodos que retornan valor (`return`)**: devuelven un resultado para que quien llama lo guarde en una variable, lo opere o lo imprima (`return $this->base * $this->altura;`).
- **Métodos `void`**: realizan una acción directa (imprimir, modificar una propiedad, validar) y no devuelven nada (`public function apagar(): void`).
- **`$this`**: dentro de cualquier método de instancia, `$this` representa al **objeto concreto** que está ejecutando ese método en ese momento.

```php
class Rectangulo
{
    public float $base = 0.0;
    public float $altura = 0.0;

    // Retorna un float calculado con los atributos de esta instancia
    public function calcularArea(): float
    {
        return $this->base * $this->altura;
    }

    // Método void: solo modifica el estado interno, no retorna nada
    public function escalar(float $factor): void
    {
        $this->base *= $factor;
        $this->altura *= $factor;
    }
}

$rect = new Rectangulo();
$rect->base = 10.0;
$rect->altura = 5.0;
$rect->escalar(2);
echo $rect->calcularArea(); // 200
```

---

## Módulo 2 · Encapsulamiento y modificadores de acceso

Carpeta: [`2_Encapsulamiento_modificadores_acceso/`](2_Encapsulamiento_modificadores_acceso/)

### ¿Qué es el encapsulamiento?

Consiste en **ocultar los detalles internos** de un objeto y controlar cómo se leen o modifican sus datos. Así se evita que el estado quede en valores inválidos (por ejemplo, un saldo negativo o una edad de `-5`).

### Modificadores de acceso (`public`, `protected`, `private`, `readonly`)

| Modificador | Desde la propia clase | Desde clases hijas | Desde fuera de la clase | Cuándo usarlo |
| --- | :---: | :---: | :---: | --- |
| `public` | Sí | Sí | Sí | Interfaz pública de la clase (métodos que el exterior debe usar) |
| `protected` | Sí | Sí | No | Datos o métodos auxiliares que las clases hijas necesitan heredar/sobrescribir |
| `private` | Sí | No | No | Estado interno sensible (saldo, contraseña, validaciones internas) |

- **`readonly` (PHP 8.1+)**: una propiedad `readonly` solo puede asignarse **una vez** (normalmente en el constructor) y después no puede modificarse, ni siquiera desde dentro de la clase. Ejemplo: `public readonly string $codigo;`.
- **Regla práctica**: haz las **propiedades `private` o `protected`** por defecto y expón solo los **métodos `public`** necesarios para interactuar con el objeto de forma segura.

### Getters, setters y validación

- **Getter**: método público que devuelve el valor de una propiedad privada (`getSaldo()`, `isActivo()`).
- **Setter**: método público que valida y actualiza una propiedad privada (`setPrecio(float $precio)`).

```php
class ProductoPrecio
{
    private float $precio = 0.0;

    public function setPrecio(float $precio): void
    {
        if ($precio <= 0) {
            throw new InvalidArgumentException('El precio debe ser mayor que cero.');
        }
        $this->precio = $precio;
    }

    public function getPrecio(): float
    {
        return $this->precio;
    }
}
```

---

## Módulo 3 · Constructores, destructores y métodos

Carpeta: [`3_Constructores_destructores_metodos/`](3_Constructores_destructores_metodos/)

### `__construct()` y `__destruct()`

- **`__construct()`**: se ejecuta automáticamente al instanciar la clase con `new`. Sirve para inicializar el objeto en un estado válido desde el primer momento.
- **Promoción de propiedades (PHP 8+)**: permite declarar e inicializar propiedades directamente en los parámetros del constructor.
- **`__destruct()`**: se ejecuta cuando el objeto es destruido o deja de tener referencias (`unset($obj)` o al terminar el script). Útil para liberar recursos o registrar cierres.

```php
class Persona
{
    // Constructor property promotion
    public function __construct(
        private string $nombre,
        private int $edad
    ) {
    }

    public function __destruct()
    {
        // Limpieza o registro al finalizar la instancia
    }
}
```

### Miembros de instancia vs. `static` y `const`

- **De instancia**: pertenecen a cada objeto por separado (se acceden con `$this->` o `$objeto->`).
- **Estáticos (`static`)**: pertenecen a la **clase** y se comparten entre todas las instancias. Se acceden con `self::` dentro de la clase o `NombreClase::` desde fuera. No tienen acceso a `$this`.
- **Constantes de clase (`const`)**: valores inmutables asociados a la clase (por ejemplo `const IVA = 0.19;`). Se acceden con `self::IVA` o `Factura::IVA`.

```php
class GeneradorId
{
    private static int $contador = 0;
    public const PREFIJO = 'USR';

    public static function siguiente(): string
    {
        self::$contador++;
        return sprintf('%s-%04d', self::PREFIJO, self::$contador);
    }
}

echo GeneradorId::siguiente(); // USR-0001
```

---

## Módulo 4 · Herencia

Carpeta: [`4_Herencia/`](4_Herencia/)

### `extends` y reutilización

La herencia permite crear una clase nueva (**subclase o hija**) a partir de otra (**superclase o padre**) usando `extends`. En PHP solo existe **herencia simple** (una clase solo puede heredar directamente de una clase padre).

La clase hija hereda las propiedades y métodos `public` y `protected` del padre.

### `parent::` y sobrescritura de métodos

- **Sobrescritura**: la clase hija redefine un método del padre para especializar su comportamiento manteniendo la misma firma compatible. En PHP 8.3 puede marcarse con el atributo `#[\Override]`.
- **`parent::`**: permite llamar al constructor o a un método original de la clase padre desde la clase hija.

```php
class Empleado
{
    public function __construct(
        protected string $nombre,
        protected float $salarioBase
    ) {
    }

    public function calcularSalario(): float
    {
        return $this->salarioBase;
    }
}

class Gerente extends Empleado
{
    public function __construct(
        string $nombre,
        float $salarioBase,
        private float $bono
    ) {
        parent::__construct($nombre, $salarioBase);
    }

    public function calcularSalario(): float
    {
        return parent::calcularSalario() + $this->bono;
    }
}
```

---

## Módulo 5 · Polimorfismo, abstracción e interfaces

Carpeta: [`5_Polimorfismo_abstraccion_interfaces/`](5_Polimorfismo_abstraccion_interfaces/)

### Polimorfismo

Es la capacidad de que **objetos de distintas clases respondan al mismo mensaje (método)** de formas diferentes, permitiendo que un código trabaje con una abstracción sin importar la clase concreta que reciba.

### Clases abstractas (`abstract`)

- No se pueden instanciar directamente (`new MetodoPago()` da error).
- Pueden tener propiedades, métodos concretos (con implementación) y **métodos abstractos** (sin cuerpo, que las hijas están obligadas a implementar).
- Representan una relación **"es un"** con lógica compartida.

### Interfaces (`interface` / `implements`)

- Definen un **contrato puro**: qué métodos debe tener una clase, sin implementar estado ni lógica de instancia.
- Una clase puede implementar **múltiples interfaces** a la vez (`implements Notificable, Exportable`).

### ¿Cuándo usar clase abstracta vs. interfaz?

| Criterio | Clase abstracta (`abstract class`) | Interfaz (`interface`) |
| --- | --- | --- |
| Instanciación directa | No | No |
| Propiedades de estado | Sí | No (solo constantes) |
| Métodos con código | Sí | No (solo firmas) |
| Herencia múltiple | No (solo un `extends`) | Sí (varios `implements`) |
| Uso ideal | Compartir código base común | Definir capacidades o contratos entre clases no relacionadas |

```php
interface Notificable
{
    public function enviar(string $mensaje): string;
}

class EmailNotificacion implements Notificable
{
    public function enviar(string $mensaje): string
    {
        return "Email enviado: {$mensaje}";
    }
}

function notificar(Notificable $canal, string $texto): void
{
    echo $canal->enviar($texto); // Polimorfismo
}
```

---

## Módulo 6 · Relaciones entre clases

Carpeta: [`6_Relaciones_clases/`](6_Relaciones_clases/)

En aplicaciones reales, los objetos colaboran entre sí mediante distintos tipos de relación:

| Relación | Significado | Ciclo de vida | Ejemplo |
| --- | --- | --- | --- |
| **Asociación** | Un objeto conoce y usa a otro | Independiente | `Pedido` asociado a un `Cliente` |
| **Agregación** | Un objeto contiene a otros ("tiene un") | Independiente (si se destruye el contenedor, los hijos siguen existiendo) | `Equipo` y `Jugador` |
| **Composición** | Un objeto está formado por otros ("es parte de") | Dependiente (el contenedor crea y destruye sus partes) | `Computador` con `Procesador`, `Biblioteca` con sus registros internos |
| **Dependencia** | Un objeto usa temporalmente a otro (por parámetro o variable local) | Puntual | `Factura` que usa un `CalculadorImpuestos` en un método |

### Multiplicidad y colaboración

- **Uno a muchos (`1:N`)**: un `Curso` contiene una colección (array) de `Estudiante`, o un `Carrito` contiene varios `ItemCarrito`.
- Cada clase debe encargarse de su propia responsabilidad y delegar en las demás lo que les corresponde.

---

## Módulo 7 · Buenas prácticas y principios SOLID

Carpeta: [`7_Buenas_practicas_SOLID/`](7_Buenas_practicas_SOLID/)

### Principios SOLID

1. **S — Responsabilidad Única (SRP)**: una clase debe tener una sola razón para cambiar (separar entidad de persistencia, cálculo de presentación, etc.).
2. **O — Abierto/Cerrado (OCP)**: el código debe estar abierto para extenderse (nuevas implementaciones de una interfaz) pero cerrado para modificarse.
3. **L — Sustitución de Liskov (LSP)**: una subclase debe poder reemplazar a su clase padre sin romper el comportamiento esperado ni lanzar errores inesperados.
4. **I — Segregación de Interfaces (ISP)**: es mejor tener varias interfaces pequeñas y específicas (`Imprimible`, `Escaneable`) que una interfaz enorme que obligue a implementar métodos vacíos.
5. **D — Inversión de Dependencias (DIP)**: las clases de alto nivel no deben depender de implementaciones concretas, sino de abstracciones (interfaces) inyectadas por constructor.

### Bajo acoplamiento y alta cohesión

- **Alta cohesión**: todo dentro de una clase está estrechamente relacionado con su propósito.
- **Bajo acoplamiento**: las clases dependen de contratos e interfaces, no de detalles internos de otras clases, facilitando cambios y pruebas.

### Manejo de excepciones

Permite separar el flujo normal del manejo de errores recuperables:

```php
try {
    if ($monto <= 0) {
        throw new InvalidArgumentException('El monto debe ser positivo.');
    }
} catch (InvalidArgumentException $e) {
    echo 'Error: ' . $e->getMessage();
} finally {
    // Se ejecuta siempre, haya o no excepción
}
```

### Namespaces y Autoloading (PSR-4)

- **`namespace`**: agrupa clases en espacios lógicos para evitar colisiones de nombres (por ejemplo `namespace App\Models;`).
- **`use`**: importa una clase de otro namespace para usar su nombre corto.
- **Autoloading (`spl_autoload_register`)**: carga automáticamente el archivo `.php` correspondiente cuando se referencia una clase por primera vez, siguiendo la estructura de carpetas PSR-4 (como en [`70_AplicacionModular/`](7_Buenas_practicas_SOLID/70_AplicacionModular/)). En proyectos reales esto lo gestiona **Composer** (`vendor/autoload.php`).

---

## Módulo 8 · Arquitectura de sistemas integradores

Carpeta: [`8_Sistemas_integradores/`](8_Sistemas_integradores/)

En este módulo se combinan todos los conceptos anteriores en mini-aplicaciones organizadas por capas y responsabilidades:

- **Enums (`enum`)**: representan estados cerrados y seguros (por ejemplo `EstadoPedido`, `EstadoTicket`, `EstadoTarea`).
- **Modelos / Entidades**: encapsulan datos y validaciones básicas de negocio.
- **Interfaces y clases abstractas**: desacoplan reglas variables (descuentos, reportes, atención de soporte, mantenimientos).
- **Servicios / Gestores**: coordinan flujos completos entre múltiples objetos (`Biblioteca`, `GestorFinanzas`, `MesaAyuda`, `Proyecto`).
- **Excepciones de dominio**: comunican errores de negocio claros sin romper el encapsulamiento.
