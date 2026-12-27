<?php
/*
EJERCICIO 18 — Estadísticas de un array (Nivel 4: arrays)

Enunciado:
    Con $numeros = [4, 8, 15, 16, 23, 42] mostrar suma, promedio, máximo y mínimo
    usando un bucle (sin array_sum/max/min). Luego comprobarlo con esas funciones.

Para qué sirve:
    Es lo que hacen por dentro array_sum, max y min. Recorrer un array guardando
    un acumulador o un "récord" es un patrón que se usa todo el tiempo.

Lo que aprendí:
    - foreach ($numeros as $num) es un BUCLE (no una función): recorre TODOS los
      elementos; $num toma cada valor. Es el "for num in numeros" de Python.
    - Acumulador: $suma = 0 ANTES del bucle; dentro $suma = $num + $suma.
      ($num + $num solo duplica el número.)
    - echo dentro del bucle imprime cada vuelta (412274366108); el total va DESPUÉS.
    - Promedio = $suma / count($numeros), no necesita bucle.
    - Récord: $maximo nace ANTES del bucle con $numeros[0] (posición 0 = el 4).
      Dentro: if ($maximo < $num) { $maximo = $num; }  -> se ACTUALIZA, no se imprime.
    - El valor inicial debe salir del array: con $minimo = 0 el mínimo quedaría en 0.
    - Entre corchetes va la POSICIÓN (0, 1, 2...), no el valor.
    - $a < $b es lo mismo que $b > $a.
*/

$numeros = [4,8,15,16, 23, 42];
 $suma = 0;
 $maximo = $numeros[0];
 $minimo = $numeros[0];

foreach($numeros as $num){
    $suma = $num + $suma;

    if($maximo < $num){
       $maximo = $num;
    }

    
    if($minimo > $num){
        $minimo = $num;
    }

    
}
    echo $suma;
    echo '<br>';

    $promedio = $suma / count($numeros);
    echo $promedio;
    echo '<br>';

    echo $maximo;
    echo '<br>';

    echo $minimo;
    echo '<br>';

    echo 'USANDO LAS FUNCIONES EXISTENTES';
    echo '<hr>';

    echo (array_sum($numeros));
    echo '<br>';

    echo max($numeros);
    echo '<br>';

    echo min($numeros);
    echo '<br>';
    




?>