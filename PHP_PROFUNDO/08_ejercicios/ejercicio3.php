<?php
/* 

Ejercicio 3. Hacer una calculadora con interfaz(formulario)
con dos inputs y cuatrro botones, uno para sumar, restar, dividir y multiplicar


*/

if(isset($_POST['1ervalor']) && isset($_POST['2dovalor'])){
    $valor1 = (float)$_POST['1ervalor'];
    $valor2 = (float)$_POST['2dovalor'];
    $operacion = $_POST['operacion'];

    if($operacion == 'Suma'){
        $resultado = $valor1 + $valor2;
    } elseif($operacion == 'Resta'){
        $resultado = $valor1 - $valor2;
    } elseif($operacion == 'Multiplicacion'){
        $resultado = $valor1 * $valor2;
    } elseif($operacion == 'Division'){
        if($valor2 != 0){
            $resultado = $valor1 / $valor2;
        } else {
            $resultado = 'No se puede dividir entre 0';
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Calculadora de formulario</h1>
    <form method="post">
        <label for="1ervalor">Primer Valor:</label>
        <p><input type="number" name="1ervalor"/><br/></p>

        <label for="2dovalor">Segundo Valor:</label>
        <p><input type="number" name="2dovalor"/><br/></p>


        <input type="submit" name="operacion" value="Suma"/>
        <input type="submit" name="operacion" value="Resta"/>
        <input type="submit" name="operacion" value="Multiplicacion"/>
        <input type="submit" name="operacion" value="Division"/>
    </form>

    <h2>El resultado de la operacion es:  <?php if(isset($resultado)): ?><?= $resultado ?><?php endif; ?> </h2>
    

</body>
</html>