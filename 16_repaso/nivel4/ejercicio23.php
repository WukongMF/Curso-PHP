<?php
/*
EJERCICIO 23 — Rehacer la tabla de videojuegos con bucles (Nivel 4: arrays)

Enunciado:
    Rehacer 15_ejercicios/ejercicio5.php (4 archivos: encabezados, 1era, 2da, 3era)
    en un solo archivo, generando toda la tabla con bucles. Si se agrega un género
    al array, la tabla debe crecer sola sin tocar nada más.

Para qué sirve:
    Lo que antes se escribía a mano ([0], [1], [2], 'ACCION'...) lo hace el bucle.
    Menos código repetido y la tabla se adapta a los datos.

Lo que aprendí:
    - $generos es un diccionario de LISTAS: la llave es el género, el valor sus juegos.
      Por eso se usa foreach ($generos as $genero => $juegos), para no perder el nombre.
    - Encabezados: <tr> antes del foreach, <th>$genero</th> dentro, </tr> después.
      <tr></tr> juntos abren y cierran una fila vacía.
    - Filas: for afuera (una vuelta por fila), foreach adentro (una por género).
      <tr> y </tr> van DENTRO del for (una vez por fila); <td> dentro del foreach.
    - $juegos es la lista completa (echo da "Array"); $juegos[$fila] es un juego.
    - count($juegos) funciona porque $juegos quedó del foreach anterior (el último
      género). Funciona si todos los géneros tienen la misma cantidad de juegos.
      Mejora posible: buscar la lista más larga (récord del ej. 18) y usar $juegos[$fila] ?? ''.
*/


$generos = [
    'ACCION' => ['GTA', 'COD', "DYING LIGH: THE BEAST"],
    'AVENTURA' => ['Dying Light 2: Stay Human', 'Crash Bandicoot', 'Mario 64'],
    'DEPORTES' => ['FIFA 20', 'WW2K', 'NBA2K'],
];

echo "<table border='1'>";

echo '<tr>';

foreach($generos as $genero => $juegos){
    echo "<th>$genero</th>";
}


echo '</tr>';

for($fila = 0; $fila < count($juegos); $fila++){
    echo '<tr>';
    foreach($generos as $genero => $juegos){
        echo '<td>'.$juegos[$fila].'</td>';
    }
    echo '</tr>';
}

echo "</table>";



?>