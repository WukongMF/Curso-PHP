<?php
/*
EJERCICIO 19 — Frase a palabras (Nivel 4: arrays)

Enunciado:
    Separar una frase en palabras con explode, mostrarlas en <ul>, contar cuántas
    hay y volver a unirlas al revés con implode.

Para qué sirve:
    Pasar de texto a array (y de regreso) es muy común: leer listas separadas
    por comas, etiquetas, palabras de un buscador, líneas de un archivo...

Lo que aprendí:
    - explode(' ', $frase) corta en CADA espacio y devuelve un array (sin límite).
      Con ',' corta solo en las comas. Con '' da error: no sabe dónde cortar.
    - str_split("hola") sí corta letra por letra.
    - En el foreach, $partido ya es la palabra completa; $partido[0] sería solo su primera letra.
    - count($array) dice cuántos elementos tiene.
    - array_reverse($array) devuelve el array volteado; implode(' ', $array) lo une con espacios.
    - print_r($array) sirve para ver por dentro qué tiene un array.
    - <ul> antes del foreach, <li> dentro, </ul> justo al terminar: en un <ul> solo van <li>.
    - Guardar el texto en una variable y usarla, en vez de escribirlo dos veces.
*/
            echo '<ul>';
                $frase = 'Me platine los tres juegos de Dying Light, antes de acabar el año.';
                $frase_cortada = explode(' ', $frase);
                foreach($frase_cortada as $partido){
                    echo("<li>$partido</li>") ;
                }
            echo '</ul>';
                echo '<br>';

                echo(count($frase_cortada));
                echo '<br>';

                $reversa = array_reverse($frase_cortada);
                print_r($reversa);
                echo '<br>';

                $frase_completa = implode(' ', $reversa);
                echo $frase_completa;
                echo '<br>';
                 
             
?>
           