<?php
/* Tipos de variables y datos
Entero(int/integer) = 99
Flotante/decimal (float) = 99.0
Cadena de caracteres(strings) = "texto"
Boleano (bool) = 1/0 true false
Nulo (Null)
Arrays/vectores (Coleccion de datos)
Objetos
php es un lenguaje debilmente tipado, no debemos decirle que tipo de variable es, como lo seria en java
*/

$numero = 1;
$decimal = 27.1;
$texto = 'HOLIS. $numero';
$verdadero = true;


echo gettype($numero)."<br>";
echo ($numero)."<br>";
echo gettype($decimal)."<br>";
echo ($decimal)."<br>";
echo gettype($texto)."<br>";
echo ($texto)."<br>";
echo gettype($verdadero)."<br>";
echo ($verdadero)."<br>";

$mi_nombre[] = "Ferando Morales Flores";
$mi_nombre[] = "Ferando Morales Flores";
var_dump($mi_nombre);//me muestra donde se ubica, linea, que tipo de dato, contenido y longitud de caracter.



?>