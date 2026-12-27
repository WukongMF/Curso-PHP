<?php
/*
EJERCICIO 7 — Día de la semana (Nivel 2: switch + $_GET)

Enunciado:
    Un número del 1 al 7 llega por GET. Mostrar el nombre del día con switch.
    Si es 6 o 7, añadir "(fin de semana)".

Para qué sirve:
    Practicar switch, que conviene cuando una variable se compara con muchos valores
    exactos, y reutilizar la estructura de validación del ejercicio 6.

Pruébalo:
    ejercicio7.php?dia=3   (y también sin parámetro, con abc, 0, 6, 8, 2.5)

Lo que aprendí:
    - Cada case necesita su break; sin él PHP "cae" y ejecuta los casos de abajo (fall-through).
    - Ese fall-through sirve para agrupar casos que hacen lo mismo (case 6: case 7:).
    - default es el "else" del switch (para 0, 8, etc.).
    - switch compara con == (por eso "3" entra en case 3); match compara con ===.
    - (int)"2.5" da 2, así que 2.5 se toma como martes.
*/

if(isset($_GET['dia'])){
    if(is_numeric($_GET['dia'])){
        $dia_formato = (int)$_GET['dia'];
        switch ($dia_formato){
            case '1':
                echo 'Lunes';
                break;
            case '2':
                echo 'Martes';
                break;
            case '3':
                echo 'Miercoles';
                break;
            case '4':
                echo 'Jueves';
                break;
            case '5':
                echo 'Viernes';
                break;
            case '6':
                echo 'Sabado: Fin de semana';
                break;
            case '7':
                echo 'Domingo: Fin de semana';
                break;
            default : 
                echo 'Solo hay 7 dias';
                break;

        }
    }else{
        echo 'No es un numero';
    }
}else{
    echo 'No llego ningun numero';
}




?>