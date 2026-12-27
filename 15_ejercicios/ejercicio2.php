<?php 

/*
Ejercicio 2:
Añadir valor a un array mientras su longitud sea menor a 120.
y mostrarlo en pantalla.

 */

$numero_creciente = [];

for($i = 0; $i < 120; $i++){
    array_push($numero_creciente,"elemento-".$i);
}

var_dump($numero_creciente);
echo($numero_creciente[45]);




?>