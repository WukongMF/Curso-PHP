<?php
/*
EJERCICIO 9 — Factorial (Nivel 2: bucles while y for + $_GET)

Enunciado:
    Calcular el factorial de un número que llega por GET usando while, y luego con for.
    5! = 5 x 4 x 3 x 2 x 1 = 120

Para qué sirve:
    Practicar un ACUMULADOR (una variable que va guardando el resultado vuelta a vuelta)
    y comparar while con for haciendo exactamente lo mismo.

Pruébalo:
    ejercicio9.php?factorial=5   (y también sin parámetro, abc, 0, 1, 10, -3, 21)

Lo que aprendí:
    - El acumulador de una multiplicación empieza en 1 (si empieza en 0, todo da 0). 0! = 1.
    - $i + 1; NO cambia $i: hay que guardarlo -> $i = $i + 1;  $i += 1;  $i++;
    - Si el contador del while nunca cambia, el bucle es infinito y la página se cuelga.
    - No escribir números fijos (while $i <= 5): usar la variable ($numero).
    - Dónde va cada cosa según cuántas veces debe pasar:
        reiniciar -> antes del bucle (1 vez) | multiplicar -> dentro (cada vuelta) | echo -> después (1 vez)
    - for junta en una línea las 3 piezas del while: inicio; condición; incremento.
      for cuando sé cuántas vueltas; while cuando no lo sé.
    - !5 es "NO 5" = false. Para "todo lo demás" se usa else, sin condición.
    - Un int de PHP llega hasta PHP_INT_MAX (~9.2 trillones). 21! se pasa y se vuelve float (5.1E+19).
*/

if(isset($_GET['factorial'])){
    if(is_numeric($_GET['factorial'])){
        $numero = (int)$_GET['factorial'];
        if($numero < 0){
            echo 'No se pueden procesar numeros factoriales negativos';
        }else{
        $resultado = 1;
        $i = 1;

        while($i <= $numero){
            $resultado = $i * $resultado;
            $i += 1;
        }
        echo "Con While es: $numero! = $resultado";
        echo '<br>';

        $resultado = 1;
        for($i=1; $i <= $numero; $i += 1){
            $resultado = $i * $resultado;
        }
        echo "Con For es: $numero! = $resultado";
        echo '<br>';
        }
    }else{
        echo 'No se aceptan caracteres no numericos';
    }
        
}else{
   echo 'No llego nada';
}
?>