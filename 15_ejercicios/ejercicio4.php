<?php

/*
Ejerciio 4. Crear un script en php que tenga 4 variables, una de tipo array,
otra de tipo string, otra int y otra booleana y que imprima un mensjae segun el tipo de variable.
 */


$entero = 24;
$flotante = 23.5;
$datos = [1,"Hola"];
$fals_verd = false;

if(is_array($datos)){
    echo "<h1>El array es un array</h1>";
}
if(is_float($flotante)){
    echo "<h1>El float es un float</h1>";
}
if(is_integer($entero)){
    echo "<h1>El entero es un entero</h1>";
}
if(is_bool($fals_verd)){
    echo "<h1>El boleano es un boleano</h1>";
}

?>