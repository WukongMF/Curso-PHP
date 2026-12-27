<?php
/*
EJERCICIO 12 — Adivina el número (Nivel 2: condicionales + $_GET)

Enunciado:
    Hay un número secreto. El usuario manda un número por la URL y se le responde
    si es muy alto, muy bajo o si acertó.

Para qué sirve:
    Juntar todo el nivel 2: validar lo que llega por GET y comparar con if/elseif/else.

Pruébalo:
    ejercicio12.php?invisible=50   (y también sin parámetro, abc)

Lo que aprendí:
    - Si no es mayor ni menor, solo puede ser igual: el tercer caso es un else sin condición.
    - (int) convierte 37.9 en 37, así que el decimal se ignora al comparar.
    - rand(2, 545) da un número aleatorio, PERO cada vez que se recarga la página PHP
      empieza de cero y saca un secreto nuevo: el mismo intento puede dar "alto" y luego "bajo".
      Para que PHP recuerde el secreto entre intentos hacen falta sesiones (nivel 6).
    - El echo del secreto va después del if/elseif/else (se ve en los 3 casos) pero
      dentro del if(is_numeric) (no se ve cuando hay error).
*/

$secreto = rand(2, 545);

if(isset($_GET['invisible'])){
    if(is_numeric($_GET['invisible'])){
        $numero = (int)$_GET['invisible'];
        if($numero < $secreto){
            echo 'muy bajo';
            echo '<br>';
        }elseif($numero > $secreto){
            echo 'Muy alto';
            echo '<br>';
        }else{
            echo 'acertaste';
            echo '<br>';
        }
        echo 'El numero invisble era: '.$secreto;


    }else{
        echo 'No es un numero';
    }
}else{
    echo 'No llego nada';
}
?>