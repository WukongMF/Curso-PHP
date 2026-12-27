<h1>EJERCICIOS DE PRACTICA PRIMERA VUELTA</h1>

<h2>Ejercicio 1.</h2>
<p>
    Ejercicio 1.
    Crear dos variables con las siguientes caracteristicas:
        - pais con un valor iniciado
        -continente con valor iniciado
        -Hacerles un print(en este caso es un echo)
        -comentar y explicar las variables.
</p>
<?php 

/*
Ejercicio 1.
Crear dos variables con las siguientes caracteristicas:
    - pais con un valor iniciado
    -continente con valor iniciado
    -Hacerles un print(en este caso es un echo)
    -comentar y explicar las variables.
*/
//Esta variable almacena un string, y su valor corresponde a un pais
$pais = "Mexico";
//Esta variable almacena un string, y su valor corresponde a un continente
$continente = "America";

//El echo imrprime en pantalla, para darle personalidad, se le mete un h2, donde se manda llamar la variable pais y continente
echo "<h3>Vivo en $pais y esta en el continente de $continente</h3><br>";
//Estas dos lineas de codigo nos dicen las propiedades de las variables, tipo de dato, localizacion, contenido actual
// y su longitud.
var_dump($pais);
var_dump($continente);
echo"<hr>"
?>

<h2>Ejercicio 2.</h2>
<p>
    Ejercicio 2.
        -Script que nos devuelva en pantalla todos los numeros del 1 al 100, solo los pares
</p>

<?php

for($i=2; $i<=100; $i= $i+2){
 
    echo $i.", ";
}
echo "<br>";

for($i=1; $i<=100; $i++){
    if($i%2==0){
         echo $i.", ";
    }
   
}
echo "<hr>";

?>

<h2>Ejercicio 3.</h2>
<p>
    Ejercicio 3.
        -Programa que imprima por pantalla los cuadrados de los 40 primeros naturales
        -Bucle while
</p>

<?php 

$numero1 = 0;

while($numero1 <=40){
    echo $numero1 * $numero1 . ', ';
    $numero1++;
    
}

echo "<hr>";
?>

<h2>Ejercicio 4.</h2>
<p>
    Ejercicio 4.
        -recoger dos numero por url por metodo get 
        -hacer las operaciones basicas de esos dos numeros.
</p>


<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8"/>
        <title>Ejercicio 4.</title>
    </head>
    <body>
        <h1>Formulario EN PHP</h1>
        <h2>GET</h2>
        <form method="GET">
            <p>
                <label for="numero_1">Numero 1</label>
                <input type="text" name="numero_1"/>
            </p>
            <p>
                <label for="numero_2">Numero 2</label>
                <input type="text" name="numero_2"/>
            </p>
            
            <input type="submit" value="Enviar datos"/>
        </form>
    </body>
</html>
<?php
if(isset($_GET['numero_1']) && isset($_GET['numero_2'])){
    $numero_1 = (int)$_GET['numero_1'];
    $numero_2 = (int)$_GET['numero_2'];

    echo "<h1>Operaciones Basicas</h1>";
    echo "Suma: ".($numero_1+$numero_2)."</br> ";
    echo "Resta: ".($numero_1-$numero_2)."</br>";
    echo "Multiplicacion: ".($numero_1*$numero_2)."</br>";
    echo "Division: ".($numero_1/$numero_2)."</br>";
    echo "Resto: ".($numero_1%$numero_2)."</br>";
}

?>
<hr>

<p>
   <h2> Ejercicio 5.</h2>
        -Programa que muestre todos los numeros entre dos numero que nos lleguen por la url(Metodo $_GET)
</p>

<?php
if(isset($_GET['numero_1']) && isset($_GET['numero_2'])){
    $numero_get1 = (int)$_GET['numero_1'];
    $numero_get2 = (int)$_GET['numero_2'];

    echo "<h3>Números entre $numero_get1 y $numero_get2:</h3>";

    if($numero_1 < $numero_2){
        for($i = $numero_get1; $i <=$numero_get2; $i++){
        echo $i . ", ";
        }
    }else{
        echo "El numero uno debe ser menor al numero 2";
    }
    
}

?>

<p>
   <h2> Ejercicio 6</h2>
        -Imprimir por pantalla todas las tablas de multiplicar del 1 al 10
        y mostrarlas en una tabla html
</p>
<?php

for($tabla = 1; $tabla<=10; $tabla++){
    echo "<h3>Tabla del $tabla</h3>";
    echo "<table border = '1'>";

    for($multiplo = 1; $multiplo<=10; $multiplo++){
        $resultado = $tabla * $multiplo;
        echo "<tr>";
        echo "<td>$tabla x $multiplo = $resultado </td>";
        echo "</tr>";
    }
    echo "</table>";
    echo "<br>";
}
?>
           
    

<p>
   <h2> Ejercicio 7</h2>
        -Hacer un programa que muestre todos los numero impares entre dos numfmt_get_error_message
        que nos lleguen por URL
</p>

<?php
if(isset($_GET['numero_1']) && isset($_GET['numero_2'])){
    $numero_get1 = (int)$_GET['numero_1'];
    $numero_get2 = (int)$_GET['numero_2'];

    echo "<h3>Números entre $numero_get1 y $numero_get2:</h3>";

    if($numero_1 < $numero_2){
        for($i = $numero_get1; $i <=$numero_get2; $i++){
            if($i%2 !=0){
                echo $i . "Es IMPAR <br>";
            }else{
                echo $i . "Es PAR <br>";
            }
        }
    }else{
        echo "El numero uno debe ser menor al numero 2";
    }
    
}

?>