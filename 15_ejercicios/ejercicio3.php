<?php

/*
Ejercicio 3:

Programa que compruebe si una variable esat vacia y si esta vacia
rellenarla con texto en minusculas y mostraarlo en mayusculas y negrita.

*/

$texto = "Hola";

if(empty($texto)){
    $texto = "Hola yo soy el relleno de la variable texto";
    $texto_mayus = strtoupper(($texto));
    echo "<strong>$texto_mayus</strong>";
}else{
    echo "La variable tiene este contenido dentro: ".$texto;
}

?>