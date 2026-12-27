<?php
/*
EJERCICIOS 20 y 21 — Alumnos: tabla y ordenar (Nivel 4: arrays)

Enunciado:
    Con un array de alumnos (nombre y nota): mostrarlos en una tabla HTML, pintar
    de rojo a los reprobados (< 6), calcular el promedio del grupo y decir quién
    tiene la nota más alta.

Para qué sirve:
    Así llegan los datos de verdad (de una base de datos, de un formulario):
    una lista de registros, cada uno con sus campos. Junta tabla + foreach +
    condicional + acumulador + récord.

Lo que aprendí:
    - Un array asociativo es como un diccionario de Python: 'llave' => valor.
      $alumnos es una lista de diccionarios; en PHP las dos cosas son "array".
    - Un solo foreach basta: dentro se entra directo con $alumno['nombre'].
    - Guardar $alumno['nota'] en $calificacion permite usarla dentro de "..." sin líos.
    - Una línea suelta como  $estilo;  o  "";  no guarda nada: hace falta  $estilo = ...;
    - El estilo se decide ANTES del echo y se mete en la etiqueta: <tr $estilo>.
    - count($alumnos) (plural, el array completo), no count($alumno['nota']) (un número)
      ni $alumnos['nota'] (esa llave está un nivel adentro).
    - $alumnos[0]['nota']: primer corchete = qué alumno, segundo = qué llave.
    - Récord con dos datos: al ganar, actualizar la nota Y el nombre en el mismo if.
      Si solo cambia la nota, el nombre se queda con el primero (funciona "de suerte").
    - Probar cambiando los datos (Sara 9.9) descubre errores que no se ven a simple vista.

EJERCICIO 21 — Ordenar asociativos (al final de este archivo)

Enunciado:
    Ordenar el mismo $alumnos por nota, de mayor a menor, con usort y <=>.

Para qué sirve:
    Rankings, "los más vendidos", ordenar una tabla por una columna: siempre
    que hay que ordenar registros por uno de sus campos.

Lo que aprendí:
    - usort($array, regla) ordena usando una función que compara dos elementos.
    - fn($a, $b) => ... es una función de una línea, como lambda en Python. Va SIN comillas
      (entre comillas es solo un texto y da "not a valid callback").
    - <=> (nave espacial) da -1, 0 o 1; usort usa eso para decidir quién va primero.
    - $a y $b son alumnos COMPLETOS: hay que comparar $a['nota'], no $a entero
      (comparar arrays enteros ordenaría por el primer campo, el nombre).
    - $a <=> $b = menor a mayor;  $b <=> $a = mayor a menor (como reverse=True).
    - usort modifica el MISMO array y devuelve true: por eso print_r($alumnos2) daba 1.
*/
$alumnos = [
    ['nombre' => 'Ana',  'nota' => 9.5],
    ['nombre' => 'Luis', 'nota' => 5.0],
    ['nombre' => 'Sara', 'nota' => 7.8],
            ];

echo "<table border='1'>";

echo "<tr><th>Nombre</th><th>Nota</th></tr>";
$suma = 0;
$nota_max = $alumnos[0]['nota'];
$nombre_max = $alumnos[0]['nombre'];

foreach($alumnos as $alumno){
    $nombre = $alumno['nombre'];
    $calificacion = $alumno['nota'];

    if($calificacion < 6){
        $estilo = "style='color:red'";
    }else{
        $estilo = "";
    }

    if($calificacion > $nota_max){
        $nota_max = $calificacion;
        $nombre_max = $nombre;
    }
    $suma = $calificacion + $suma;
   
    echo "<tr $estilo><td>$nombre</td><td>$calificacion</td></tr>";
  
}
echo "</table>";
 $promedio = number_format($suma / count($alumnos), 2);
 echo 'Este es el promedio del grupo: '.$promedio;
echo '<br>';

echo 'el alumno con mejor calificacion es: '.$nombre_max.' y su nota es: '. $nota_max;
echo '<br>';

usort($alumnos, fn($a, $b) =>$b['nota']<=> $a['nota']);

echo '<pre>'; print_r($alumnos); echo '</pre>';

?>