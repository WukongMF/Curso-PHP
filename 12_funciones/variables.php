<?php

/*
Variables locales: Se definen dentro de una funcion y no puden ser usadas fuera
de la funcion, solo estan disponibles dentro, a no se que hagamos un return.
Variables globales: Se declaran fuera de una funcion y esta disponibles dentro
y fuera de las funciones,

*/
$frase = "Hola mama soy famoso";

echo $frase;

function holaMundo(){
    //Para usar una variable fuera de una funcion utilizamos global
    //con esto le decimos al interprete que usaremos esa variable de fuera.
    global $frase;
    echo "<h1>$frase</h1>";

    $year = 2026;
    echo "<h1>$year</h1>";

    //para poder usar una variable local fuera se usa el return apuntando a la variable.
    return $year;
}

//si le metes return a tu funcion, debes escribir echo para que te muestre su contenido o lo que hace.
echo holaMundo();


//Funciones variables: 

function buenosDias(){
    return "Hola como estas: ";
}

function buenasTardes(){
    return "Hey que tal la mañana";
}

function buenasNoches(){
    return "Ya es muy tarde";
}

$horario = "BuenasTardes";
echo $horario ();



?>

