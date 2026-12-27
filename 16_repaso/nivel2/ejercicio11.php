<?php
/*
EJERCICIO 11 — Números primos (Nivel 2: bucles anidados + break)

Enunciado:
    Mostrar todos los números primos entre 1 y 100. Usar break para salir del
    bucle interno en cuanto se encuentre un divisor.

Para qué sirve:
    Practicar una BANDERA (una variable true/false que "recuerda" si pasó algo dentro
    de un bucle) y break para dejar de buscar cuando ya se tiene la respuesta.

Lo que aprendí:
    - Primo = solo se divide exacto entre 1 y entre sí mismo. Como con dulces: si no se
      pueden repartir en partes iguales entre 2, 3, 4... sin que sobre, es primo. El 1 no es primo.
    - No se prueba con 1 ni con el propio número (siempre dividen exacto): solo los de en medio.
    - $numero % $d == 0 -> no sobra nada -> tiene divisor -> no es primo.
    - Bandera: $bandera = true antes del bucle de dentro (se reinicia en cada número),
      false si aparece un divisor, y se revisa DESPUÉS del bucle de dentro.
    - break sale solo del bucle en el que está (el de dentro); el de fuera sigue.
    - for no tiene else.
    - Nunca cambiar a mano el contador de un for ($i = 10 dentro del bucle -> infinito).
    - = asigna, == compara. if($bandera = true) SIEMPRE entra. Mejor: if($bandera).
    - Escribir el límite que dice el problema: $i <= 100 se lee mejor que $i < 101.
    - Resultado: 25 primos (2, 3, 5, 7 ... 97).
*/

for($i=2; $i <=100; $i++){
    $bandera = true;
    for($d = 2; $d < $i; $d ++){
        if($i % $d == 0){
            $bandera = false;
            break;
        }

    }
    if($bandera){
        echo $i.' ';
    }

}








?>