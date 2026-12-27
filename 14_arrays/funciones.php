<?php


$cantantes = ['CYCLO', 'ZARCORT', 'IKERPLAN', 'PITER'];
$numeros = [1,2,5,8,3,4];

//ordena por orden alfabetico
asort($cantantes);
var_dump($cantantes);

//ordena en orden alfabetico inverso
arsort($cantantes);
var_dump($cantantes);

//ordena en orden alfabetico y numerico.
sort($cantantes);
var_dump($cantantes);

sort($numeros);
var_dump($numeros);

//añadir elementos a un array

$cantantes[] = "Natos";//con los corchetes vacios se añade un eleemton a los arrays y definiendo el valor
var_dump($cantantes);

//array_push

array_push($cantantes, "BAMBIEL");

//eleiminat elementos array
array_pop($cantantes);//elimina el ultimo elemento
unset($cantantes[2]);//le decimos que elemento es el que debe eliminar

var_dump($cantantes);


//elemento aleatorio de un array

$indice = array_rand($cantantes);
echo $cantantes[$indice];


//Darle la vuelta a un array

var_dump(array_reverse($numeros));
var_dump($numeros);


//Buscar dentro de un array

$resultado = array_search('IKERPLAN', $cantantes);
var_dump($resultado);


//contar numero de elementos

echo count($cantantes);
echo sizeof($cantantes);
?>