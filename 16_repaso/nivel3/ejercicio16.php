<?php
/*
EJERCICIO 16 — Funciones con textos (Nivel 3: strings)

Enunciado:
    invertir($texto)      -> el texto al revés ("hola" -> "aloh").
    contarVocales($texto) -> cuántas vocales tiene ("murcielago" -> 5).
    esPalindromo($texto)  -> true si se lee igual al derecho y al revés,
                             ignorando espacios y mayúsculas ("Anita lava la tina" -> true).

Para qué sirve:
    Manipular textos es de lo más común en PHP (limpiar lo que escribe el usuario,
    comparar, contar). Además, esPalindromo reutiliza invertir: una función puede
    llamar a otra.

Lo que aprendí:
    - strrev() invierte; str_replace(" ", "", $t) quita espacios; strtolower() minúsculas.
    - Un texto se recorre como un array: $texto[0] es la primera letra.
    - for($i = 0; $i < strlen($texto); $i++) recorre TODAS las letras (con < no se resta 1).
    - Contador: empieza en 0 antes del for, suma dentro, return después del for.
    - Sin return la función devuelve NULL.
    - Comparar con la versión LIMPIA ($pal2), no con el original ni la de en medio.
    - return $a == $b; ya devuelve true/false, no hace falta if.
    - echo false no imprime nada -> para probar booleanos se usa var_dump().
*/

function invertir($texto){
    return strrev($texto);
}

function contarVocales($texto){
    $contador = 0;
    for($i = 0; $i <strlen($texto); $i++){
        $letra = strtolower($texto[$i]);
        if(str_contains('aeiou', $letra)){
            $contador += 1;
        }
    }
    return $contador;
}

function esPalindromo($texto){
    $pal = str_replace(" ","", $texto);
    $pal2 = strtolower($pal);
    $pal3 = invertir($pal2);
    return $pal2==$pal3;
}

echo invertir('hola');
echo '<br>';
echo invertir('murcielago');
echo '<br>';
echo invertir('Anita lava la tina');
echo '<br>';
echo invertir('PHP es genial');
echo '<br>';
var_dump(esPalindromo('hola'));
echo '<br>';
var_dump(esPalindromo('murcielago'));
echo '<br>';
var_dump(esPalindromo('Anita lava la tina'));
echo '<br>';
var_dump(esPalindromo('PHP es genial'));
echo '<br>';
echo contarVocales('murcielago');   // debe dar 5
echo '<br>';
echo contarVocales('Anita');        // debe dar 3
?>
