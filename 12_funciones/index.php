<?php 

/*
//FUNCIONES:
Una funcion es un conjunto de instrucciones agrupadas bajo un nombre concreto
y que pueden reutilizarse solamemnte invocandola las veces que queramos.

function nombrefuncion($parametros){
    bloque de instrucciones    
}

nombrefuncion($mi_parametro);
nombrefuncion($mi_parametro);
nombrefuncion($mi_parametro);
nombrefuncion($mi_parametro);
*/

//function muestra_nombres(){
//    echo "<h3>Fer</h3>";
//    echo "<h3>Jesus</h3>";
//    echo "<h3>Victor</h3>";
//    echo "<h3>Asis</h3>";
//    echo "<hr>";
//}

//muestra_nombres();

function tablas($numero){
    echo "<h3>Tabla de multiplicar del $numero </h3>";
    for ($i=1; $i <= 10 ; $i++) {
        $operacion = $numero * $i;

        echo "$numero x $i = $operacion <br>";
    }
}

/*
if (isset($_GET['numero'])) {
    tablas($_GET['numero']);
}else{
    echo "No hay numero para multiplicar, para la tabla";
}*/


//for ($i=0; $i <=10 ; $i++) { 
//    tablas($i);
//}

//Ejemplo 3

function calculadora($numero1,$numero2, $negrita = false){
    //conjunto de instrucciones a ejecutar
    $suma = $numero1 + $numero2;
    $resta = $numero1 - $numero2;
    $multiplicacion = $numero1 * $numero2;
    $division = $numero1 / $numero2;
    $resto = $numero1 % $numero2;

    $cadena_texto = "";

    if ($negrita) {
        $cadena_texto .= "<h1>";
        # code...
    }
     $cadena_texto .="Suma: $suma <br>";
     $cadena_texto .="Resta: $resta<br>";
     $cadena_texto .="Multiplicacion: $multiplicacion <br>";
     $cadena_texto .="Division: $division <br>";
     $cadena_texto .="Resto: $resto <br>";

    if ($negrita) {
        $cadena_texto .= "</h1>";
    }
    $cadena_texto .= "<hr/>";
    return $cadena_texto;
}
echo calculadora(2, 8, true);


//ejemplo 4
function getNombre($nombre){
    $texto =  "El nombre es: $nombre";
    return $texto;
}

function getApellidos($apellidos){
    $texto = "Los apellidos son: $apellidos";
    return $texto;
}
function devuelvenombre($nombre, $apellidos){
    $texto =  getNombre($nombre)
                ."<br>".
                getApellidos($apellidos);
                
    return $texto;
}

echo devuelvenombre("Fernando", "Morales Flores")




?>