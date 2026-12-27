<?php
/*
EJERCICIO 22 — Contador de palabras (Nivel 4: arrays)

Enunciado:
    Dado un texto, contar cuántas veces aparece cada palabra y mostrar las 5
    más repetidas.

Para qué sirve:
    Es la base de buscadores, nubes de palabras, estadísticas de texto o contar
    votos/visitas por categoría: un array asociativo usado como contador.

Lo que aprendí:
    - explode convierte el texto en un array; por eso luego se puede recorrer con foreach.
    - Limpiar ANTES del explode: mb_strtolower (entiende Á, Ñ) y str_replace(",", "", ...).
      Si no, "La"/"la" y "rata"/"rata," cuentan como palabras distintas.
    - strtolower/str_replace a un ARRAY da error: van sobre el texto (o sobre $palabra).
    - Contador asociativo: $conteo = [] antes; dentro:
          if (!isset($conteo[$palabra])) { $conteo[$palabra] = 0; }   <- solo la 1a vez
          $conteo[$palabra]++;                                         <- SIEMPRE (fuera del if)
    - arsort($conteo) ordena por valor de mayor a menor sin perder las llaves.
    - foreach ($conteo as $palabra => $veces) da llave Y valor (como .items() en Python).
      El foreach llena esas variables solo; no se escriben a mano.
    - Top 5: contador antes; dentro echo, $contador++, y if ($contador == 5) { break; }.
      El break va DENTRO del if; fuera, sale en la primera vuelta.
    - str_replace acepta un ARRAY de cosas a quitar: str_replace([",", ".", "¿", ...], "", $texto).
      Necesita 3 argumentos (qué, por qué, en qué texto) y guardarse en una variable.
    - Dos espacios seguidos -> explode da una palabra vacía "". Se salta al INICIO del foreach:
          if ($palabra == "") { continue; }   <- continue salta esta vuelta; break sale del bucle.
    - if("  ") sin comparar es siempre verdadero (un texto no vacío es truthy).
*/

$texto = mb_strtolower('Quiero y no quiero querer a quien no queriendo quiero. He querido sin querer y estoy sin querer queriendo. Si por mucho que te quiero, quieres que te quiera más, te quiero más que me quieres. ¿Qué más quieres? ¿Quieres más?');
$texto1 = str_replace([",", ".", ";", ":", "!", "¡", "?", "¿", "\"", "'", "(", ")", "-", "«", "»", "…"],"", $texto);
$texto_corto = explode(" ", $texto1);
$conteo = [];
foreach($texto_corto as $palabra){
    if($palabra == ""){
        continue;
    }
    if(!isset($conteo[$palabra])){
        $conteo[$palabra] = 0;
        
    }
    $conteo[$palabra]++;
   
};
arsort($conteo);

$contador = 0;

foreach($conteo as $palabra => $veces){
    echo "$palabra: $veces veces<br>";
    $contador ++;

    if($contador == 5){
        break;
    }
    
}


 echo '<pre>'; print_r($conteo); echo '</pre>';


?>