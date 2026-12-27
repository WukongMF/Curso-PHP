<?php
/*
EJERCICIO 4 — Intercambiar dos variables (Nivel 1: variables y asignación)

Enunciado:
    Con $a = 5 y $b = 9, intercambiar sus valores: (a) usando una variable auxiliar
    y (b) sin ella, con [$a, $b] = [$b, $a]. Mostrar antes y después.

Para qué sirve:
    Entender que la asignación (=) PISA el valor anterior de la variable.
    Es la pieza básica de los algoritmos de ordenamiento: sort() por dentro
    compara elementos y los va intercambiando de lugar.

Lo que aprendí:
    - $a = $b; $b = $a; NO funciona: en la primera línea el 5 se pierde para siempre.
    - Truco de los vasos: guardar $a en una caja extra ($c), pisar $a con $b,
      y recuperar el valor guardado en $b.
    - [$a, $b] = [$b, $a] es "desestructuración": arma un array invertido y lo desempaca.
    - $$a NO es intercambiar: son "variables variables" (crea una variable llamada como el valor de $a).
    - En el echo de "después" usar las mismas variables que en el de "antes".
*/
$a = 5;
$b = 9;
echo 'El valor actual de a es: '.$a.' y de b es: '.$b.'<hr>';
$c = $a;
$a = $b;
$b = $c;
echo 'El valor actual de a es: '.$a.' y de b es: '.$b;

[$a, $b] = [$b, $a];

echo '<hr>Con desestructuración, a es: '.$a.' y b es: '.$b;
?>