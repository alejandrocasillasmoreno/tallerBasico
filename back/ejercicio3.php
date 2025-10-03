<?php
/*
Crea un archivo PHP que haga lo siguiente:
○ Define variables de distintos tipos: un entero, un flotante, una cadena y un
booleano. Luego imprime el valor y tipo de cada variable utilizando la función
var_dump().
○ Crea un array asociativo que contenga información de una persona (nombre,
edad, ciudad).
○ Define una constante llamada NOMBRE_CURSO con el valor "Programación
PHP" y muestra su valor en pantalla.
○ Crea una función que reciba un array de números y devuelva la suma de
todos sus elementos. Llámala con un array de ejemplo y muestra el
resultado.
○ Declara una variable con el valor null y utiliza la función is_null() para
verificar si la variable tiene valor null.
*/

/*
○ Define variables de distintos tipos: un entero, un flotante, una cadena y un
booleano. Luego imprime el valor y tipo de cada variable utilizando la función
var_dump().
*/
$nombre = "Alejandro";
$edad = 13;
$apellido1 = "Casillas";
$apellido2 = "Moreno";
$altura = 1.75;
$soltero = true;

var_dump($nombre);
echo "<br><br>";
var_dump($edad);
echo "<br><br>";
var_dump($apellido1);
echo "<br><br>";
var_dump($apellido2);
echo "<br><br>";
var_dump($altura);
echo "<br><br>";
var_dump($soltero);
echo "<br><br>";

/*
○ Crea un array asociativo que contenga información de una persona (nombre,
edad, ciudad).
*/
$aPersona=["nombre"=>"Alejandro","apellido1"=>"Casillas","apellido2"=>"Moreno","edad"=>18,"altura"=>1.75];
var_dump($aPersona);
echo "<br><br>";
/*
○ Define una constante llamada NOMBRE_CURSO con el valor "Programación
PHP" y muestra su valor en pantalla.
*/
define("NOMBRE_CURSO","Taller de PHP");
echo NOMBRE_CURSO;
/*
○ Declara una variable con el valor null y utiliza la función is_null() para
verificar si la variable tiene valor null.
*/
//Le asignamos el valor null a la variable tipo "tipoNull"
$tipoNull = Null;
//Hacemos un loop con null e
if(is_null($tipoNull))
{
    echo "es nulo";
}
echo "<br><br>";

$numero1 = 5;
$numero2 = 6;

$resultado = $numero1 + $numero2;
$resultado = (5 + 3) * 2;
echo "El resultado es $resultado";//Se puede representar la variable dentro de un mensaje
/*
$a = 10;
$b = 3;
echo $a + $b; // Imprime 13
echo "<br><br>";
echo $a - $b; // Imprime 7
echo "<br><br>";
echo $a * $b; // Imprime 30
echo "<br><br>";
echo $a / $b; // Imprime 3.3333
echo "<br><br>";
echo $a % $b; // Imprime 1 (resto de la división)
echo "<br><br>";
echo $a ** $b; // Imprime 1000 (10 elevado a la potencia de 3)
*/
/*
echo "<br><br>";
$a+=5;
echo $a;
*/
/*
$miNombre="Carlos";

$miNombre+="Basulto Pardo";

echo $miNombre;
*/
$miNombre="Carlos";
//$miNombre = $miNombre . "Basulto Pardo";
$miNombre.="Basulto Pardo";
/*
//echo $miNombre;
    echo "<br><br>";
    $a = 3.0;
    $b = 3;

echo $a!==$b;

if ($a===$b)
{
    echo "es igual";
}else
echo "No es igual";
*/
/*
$b = 19;
$esMayorDeEdad= ($b>=18) ? true : false;

echo "Es mayor de edad $esMayorDeEdad";
var_dump($esMayorDeEdad)
*/
//echo "no es igual";

$x=5;
echo "<br><br>";

echo ++$x;
echo "<br><br>";
echo $x;
echo "<br><br>";
echo $x++;
echo "<br><br>";
echo $x; 
echo "<br><br>";

?>