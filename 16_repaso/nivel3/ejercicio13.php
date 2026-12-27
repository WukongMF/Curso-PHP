<?php
/*
EJERCICIO 13 — Funciones matemáticas (Nivel 3: funciones)

Enunciado:
    Escribir esPar($n), esPrimo($n) y factorial($n) que RETORNEN el resultado (sin echo).
    Usarlas para mostrar una tabla HTML del 1 al 20: número | ¿par? | ¿primo? | factorial.

Para qué sirve:
    Empaquetar lógica que ya hice (ejercicios 9 y 11) en funciones reutilizables:
    se escriben una vez y se llaman las veces que haga falta con una sola línea.

Lo que aprendí:
    - return DEVUELVE el valor y TERMINA la función en ese instante (aunque esté
      dentro de un bucle). Por eso el return del factorial va después del for.
    - Si una función acaba sin return, devuelve NULL (factorial(0), esPrimo(9) al principio).
    - Una función que responde sí/no debe devolver true/false, no imprimir ni devolver el número.
      return $n % 2 == 0;  y  return $bandera;  ya son true/false.
    - "Return temprano": if($n <= 1) return false; corta la función y lo demás no se ejecuta.
    - Para ver true/false de verdad usar var_dump (echo true sale "1", echo false sale vacío).
    - Dentro de <?php ... ?> el HTML va en un echo "..."; las etiquetas se cierran en orden
      inverso (<tr><td> ... </td></tr>) y todas las celdas van DENTRO de su <tr>.
    - <td> = celda/columna, <tr> = fila, <th> = cabecera. Cabecera 1 vez antes del for.
    - En comillas dobles PHP sustituye variables pero NO ejecuta funciones:
      calcular antes en una variable ($primo = esPrimo($i) ? 'si' : 'no';) y luego imprimirla.
    - Cuando me lío: borrar y avanzar de a un paso, comprobando cada uno.
*/

function esPar($np){
    if($np%2==0){
        return true;
    }else{
        return false;
    }
    
}

function esPrimo($npp){
    $bandera = true;
    if($npp <=1){
        return false;
    }else{
        for($d = 2; $d < $npp; $d ++){
        if($npp % $d == 0){
            $bandera = false;
            break;
            }

        }
        return $bandera;
    }
    
}

function factorial($nf){
    $resultado = 1;
    for($i=1; $i <= $nf; $i += 1){
        $resultado = $i * $resultado;
    }
    return $resultado;
}



echo "<table border='1'>";

echo "<tr><th>Numero</th><th>Par</th><th>Primo</th><th>Factorial</th></tr>";
for($i=1; $i <=20; $i++){
    $par = esPar($i) ? 'si' : 'no';
    $primo = esPrimo($i) ? 'si' : 'no';
    $factorial = factorial($i);

    echo "<tr><td>$i</td><td>$par</td><td>$primo</td><td>$factorial</td></tr>";
  
}

echo "</table>";



?>


