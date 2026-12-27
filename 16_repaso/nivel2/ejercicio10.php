<?php
/*
EJERCICIO 10 — Pirámide (Nivel 2: bucles anidados + $_GET)

Enunciado:
    Con bucles anidados dibujar una pirámide de asteriscos.
    Extra 1: que la altura llegue por GET. Extra 2: que salga centrada.

Para qué sirve:
    Entender los bucles anidados (un for dentro de otro): el de fuera controla las
    FILAS y el de dentro lo que va EN CADA FILA. Es la misma idea que recorrer una
    tabla o una cuadrícula (filas x columnas).

Pruébalo:
    ejercicio10.php?estrella=4   (y también sin parámetro, abc, 0, -3, 1)

Lo que aprendí:
    - El de dentro da TODAS sus vueltas por CADA vuelta del de fuera.
    - $col <= $fila hace que cada fila tenga una estrella más que la anterior.
    - El salto de línea va dentro del bucle de filas pero fuera del de estrellas.
    - Si el else de isset no está, el mensaje "no llegó" sale aunque sí llegue.
    - El navegador junta los espacios seguidos en uno. <pre> los respeta tal cual
      y usa letra de ancho fijo. Se abre antes del bucle y se cierra después (1 vez).
    - Para centrar, en cada fila van DOS for seguidos (no uno dentro del otro):
        espacios  = $numero - $fila      (3, 2, 1, 0)
        estrellas = $fila * 2 - 1        (1, 3, 5, 7)
    - Buscar el patrón con una tabla (fila -> cantidad) y convertirlo en fórmula.
    - No reutilizar el contador del bucle de fuera ($fila) en un bucle de dentro.
    - La condición del for debe COMPARAR ($spc <= ...); un número solo (3) es truthy -> bucle infinito.
*/

if(isset($_GET['estrella'])){
    if(is_numeric($_GET['estrella'])){
        $numero = (int)$_GET['estrella'];
        if($numero <= 0){
            echo 'No se aceptan numero negativos para la piramide o iguales a cero';
        }else{
        echo '<pre>';
            for($fila = 1; $fila <= $numero; $fila++){
                for($spc = 1; $spc <= $numero - $fila ; $spc++){
                    echo ' ';
                }
                for($col = 1; $col <= $fila * 2 - 1 ; $col ++){
                echo '*';
                }
            echo '<br>';
            }
        echo '</pre>';
        }
    }else{
        echo 'No se aceptan valores no numericos';
    }
    
}else{
     echo 'No llego nada';
}




?>