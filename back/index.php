<?php 
define("PI",3.1416);
echo PI;

//define("PI",3.1416)
//Las variables en php se declaran con $
$if = "Hola";

$nombre = "Carlos";

$nombre = "Eduardo";

echo $nombre;
echo $nombre;

/*
Variables
1. Tipos escalares: Son los tipos más básicos que representan datos simples.
2. Tipos compuestos: Son estructuras que agrupan varios valores.
3. Tipos especiales: Representan valores o situaciones particulares.
*/

/*
Array indexado:asigna cada valor a una posición numérica automática,
que comienza en 0
Array asociativo:usa claves de texto o nombres para identificar y acceder a sus valores, 
formando pares clave-valor similares a un diccionario
*/
$frutas = ["pera","Manzana"];

$persona =["nombre" => "Juan" ,"edad" =>30];

class Persona
{
    public $nombre;
    public $edad;
}

$oNombre = new Persona ();
$oNombre->nombre = "Juan";
$oNombre->edad=30;
//Para pintar entero el objeto enla pantalla
var_dump($oNombre);
echo "<br><br>";
echo $oNombre->nombre;
echo "<br><br>";
echo $oNombre->edad;
echo "<br><br>";

//PHP es sencible a las mayusculas a las minusculas 
?>