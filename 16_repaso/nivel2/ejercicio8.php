<?php
/*
EJERCICIO 8 — FizzBuzz (Nivel 2: bucles + condicionales)

Enunciado:
    Del 1 al 100: múltiplos de 3 -> "Fizz", de 5 -> "Buzz", de ambos -> "FizzBuzz",
    si no, el número.

Para qué sirve:
   comprobar que se domina el bucle for, el operador % y el ORDEN de las condiciones.

Lo que aprendí:
    - % da el residuo (lo que sobra) de una división. "Múltiplo de 3" = $i % 3 == 0.
    - Con if separados el 15 entra en varios y sale repetido; con if/elseif solo entra en uno.
    - Los casos más específicos van primero: FizzBuzz antes que Fizz y Buzz.
    - && es "y" (las dos a la vez); || es "o".
*/


for($i=1; $i<=100; $i++){
    if($i%3==0 && $i%5==0 ){
         echo "FizzBuzz".", ";
    }elseif($i%3==0){
        echo "Fizz".", "; 
    }elseif($i%5==0){
        echo "Buzz".", "; 
    }else{
        echo $i.", ";
    }  
}
echo "<hr>";
?>