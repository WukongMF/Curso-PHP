<?php 
//Una variable en php se inicializa con el signo $
$variable_pocha = "Hola mundo, esto es muy pocho";

/*Con esto puedo imprimir mi variable por consola, si quiero meterle o hacerla pasar como un titulo
  pero con hacer echo $variable_pocha; asi sin mas lo imprime sin formato
  y con lo que esta abajo es con h1
*/

$numero = 10;
$verdadero = true;
$numero = 21;

echo '<h1>' . $variable_pocha . '</h1>';
echo $numero."<br>";

$numero = 45;
/*Para las variables, php toma el ultimo valor de la variable, en este caso la variable numero tiene tres valores distintos,
pero imprimimos despues de la variable y toma su valor */
echo $numero;


?>