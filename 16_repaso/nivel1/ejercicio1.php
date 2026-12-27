<?php 

/*
EJERCICIO 1 — Ficha personal (Nivel 1: variables y tipos)

Enunciado:
    Crear $nombre, $edad, $altura (float) y $estudiante (bool). Imprimirlas en una
    frase con comillas dobles, otra vez concatenando con "." y hacer var_dump de cada una.

Para qué sirve:
    Repaso de tipos de variables, como se imprimen y maneras de imprimirlas,
    saber que tipo de variable es y como concatenar o una manera de ello.

Lo que aprendí:
    - Comillas dobles "..." reemplazan $variable por su valor; comillas simples '...' NO.
    - Para concatenar, la variable va FUERA de las comillas: $nombre . ' ' . $edad
    - Un booleano impreso sale como 1 (true) o vacío (false), por eso se convierte
      a texto con el operador ternario:  condicion ? 'si' : 'no'
*/
$nombre = 'Fernando';
$edad = 23;
$altura = 1.68;
$estudiante = TRUE;
$texto_estudiante = $estudiante ? 'estoy estudiando' : 'no estoy estudiando';


echo "Me llamo $nombre, tengo $edad, mido $altura y $texto_estudiante";
echo "<br>";
echo $nombre.' '.$edad.' '.$altura.' '.$texto_estudiante;

echo "<br>";
var_dump($nombre);
var_dump($edad);
var_dump($altura);
var_dump($estudiante);

?>