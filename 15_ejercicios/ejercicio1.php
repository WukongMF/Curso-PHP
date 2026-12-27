<?php
/* 
Ejercicio 1. Hacer un array que contenga 8 numeros y realizar lo siguiente

    -Hay que recorrerlo y mostrarlo.
    -Ordenarlo y mostrarlo.
    -Mostrar su longitud
    -Buscar algo dentro del array.
    -Buscar por parametro que me lleve por la url

*/

//funciones
$numeros_ejercio = [10,45,67,69,12,100,21,27];

function mostrar_array($numeros){
    $resultado = "";

    foreach($numeros as $numero){
        $resultado .= $numero. "<br/>";
    };
    return $resultado;
}


echo"<h1> Ejercicio 1. Hacer un array que contenga 8 numeros y realizar lo siguiente </h1>";
echo "<p>
        -Hay que recorrerlo y mostrarlo.<br>
        -Ordenarlo y mostrarlo.<br>
        -Mostrar su longitud<br>
        -Buscar algo dentro del array.<br>
    </p>";

echo"<h2> Recorrer y mostrar el array </h2>";
echo mostrar_array($numeros_ejercio);


echo"<h2> Ordenar y mostrar el array </h2>";
sort($numeros_ejercio);
echo mostrar_array($numeros_ejercio);

echo"<h2> Mostrar la longitud del array </h2>";
echo count($numeros_ejercio);


if(isset($_GET['numero'])){
    $numero_buscado = $_GET['numero'];
    echo"<h2> Buscar un elemento dentro del array, buscaremos el $numero_buscado</h2>";
    $search = array_search($numero_buscado, $numeros_ejercio);
    if($search !== false){
        echo "<h4> El numero buscado existe en el array, en el indice $search</h4>";
    }else{
        echo"No existe";
    }
}
?>