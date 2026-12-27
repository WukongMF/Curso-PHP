<?php
/*
EJERCICIO 24 — Calculadora de IMC (Nivel 5: formularios)

Enunciado:
    Formulario con peso y altura (POST). Calcular el IMC y decir la categoría.
    Validar que sean números positivos.

Para qué sirve:
    Es el ciclo completo de un formulario: recibir, validar, procesar y mostrar
    el resultado (o el error) en la misma página.

Pruébalo:
    localhost/PHP/PHP_ahora_si/16_repaso/nivel5/ejercicio24.php
    70 y 1.75 -> 22.86 Normal | 50 -> Bajo Peso | 85 -> Sobrepeso | 100 -> Obesidad
    abc, vacío, -5 o altura 0 -> mensaje de error.

Lo que aprendí:
    - action="" envía el formulario a la misma página. Cada input necesita su propio name.
    - Todo lo que llega por $_POST es TEXTO (string), aunque se escriban números.
    - Primera visita: $_POST vacío. Campos vacíos enviados: las llaves existen con "".
      -> isset solo dice si se envió; is_numeric y > 0 dicen si es válido.
    - Cada pregunta con sus paréntesis:  is_numeric($x) && $x > 0
      (is_numeric($x > 0) pregunta si true es número -> siempre false).
    - 'peso' entre comillas es la palabra; el valor es $_POST['peso'].
    - Sin $ (peso) PHP busca una constante -> "Undefined constant".
    - Altura 0 = división entre cero; la validación > 0 lo evita.
    - match(true) se cierra con }; porque es una asignación.
    - Calcular arriba y guardar ($imc, $resultado, $error); mostrar abajo con isset().
      Un echo arriba sale antes del <!DOCTYPE>.
    - if(...); con punto y coma es un if vacío: no hace nada.
    - Intelephense marca "Possible undefined variable" cuando una variable solo se crea
      dentro de un if; es un aviso del editor, no un error de PHP.
*/
if(isset($_POST['peso']) && isset($_POST['altura'])){
    if(is_numeric($_POST['peso']) && $_POST['peso'] > 0 && is_numeric($_POST['altura']) && $_POST[ 'altura'] > 0){
        $peso = (float)$_POST['peso'];
        $altura = (float)$_POST['altura'];
        $imc = $peso / ($altura * $altura);
        $resultado = match(true){
            $imc < 18.5  => 'Bajo Peso',
            $imc < 25 => 'Normal',
            $imc < 30 => 'Sobrepeso',
            default => 'Obesidad',
            };
    }else{
        $error = 'Solo se aceptan numeros mayores a cero';

    }
    
    }
?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8"/>
        <title>Formulario PHP</title>
    </head>
    <body>
        <h1>Formulario EN PHP</h1>
        <h2>POST</h2>
        <form method="POST" action="">
            <p>
                <label for="peso">Peso</label>
                <input type="text" name="peso"/>
            </p>

            <p>
                <label for="altura">Altura</label>
                <input type="text" name="altura"/>
            </p>
            
            <input type="submit" value="Enviar datos"/>
        </form>

        <?php

            if(isset($imc, $resultado)){
                echo'Tu IMC es: '.(number_format($imc, 2)).' '.$resultado;
            }
            if(isset($error)){
                echo $error;
            }
        

        ?>
            
            
    </body>
</html>