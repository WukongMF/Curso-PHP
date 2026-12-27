<?php
/*
EJERCICIO 3 — Conversión de temperatura (Nivel 1: operadores)

Enunciado:
    Dada $celsius = 36.6, mostrar su equivalente en Fahrenheit (F = C * 9/5 + 32) y en Kelvin.

Para qué sirve:
    Pasar una fórmula matemática a código y respetar la prioridad de los operadores
    (primero * y /, después + y -; los paréntesis lo dejan claro).

Lo que aprendí:
    - 9/5 es lo mismo que 1.8.
    - Kelvin = Celsius + 273.15 (no 273): la precisión importa.
    - Un número suelto en pantalla no dice nada: siempre etiquetar el resultado.
*/
$celsius = 36.6;

$farhenit = (1.8*$celsius)+32;
echo 'El resultado de la conversion de '.$celsius.' grados centigrados a Fahrenheit es: '.$farhenit.'<hr>';
$kelvin = $celsius + 273.15;
echo 'El resultado de la conversion de '.$celsius. ' grados centigrados a Kelvin es: '.$kelvin.'<hr>';
?>