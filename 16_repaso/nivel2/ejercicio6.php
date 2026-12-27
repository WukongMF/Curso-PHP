<?php
/*
EJERCICIO 6 — Calificación (Nivel 2: condicionales + $_GET)

Enunciado:
    Una nota de 0 a 10 llega por GET. Mostrar "Reprobado" (<6), "Suficiente" (6-7),
    "Notable" (8-9) o "Excelente" (10). Si no llega o no es número, mostrar un error.
    Hacerlo con if/elseif y luego con match(true).

Para qué sirve:
    Es el patrón de VALIDACIÓN que se usa en cualquier formulario real:
    ¿llegó el dato? -> ¿tiene el formato correcto? -> ¿está en un rango válido? -> usarlo.

Pruébalo:
    ejercicio6.php?calificacion=7.5   (y también sin parámetro, con abc, 0, 10, 15, -3)

Lo que aprendí:
    - $_GET['clave'] lee datos de la URL (?clave=valor). Siempre llegan como string.
    - Comprobar con isset() ANTES de usar el dato, si no sale "Warning: Undefined array key".
    - isset y no !empty, porque empty("0") es true y un 0 es una nota válida.
    - Validar con is_numeric() el valor ORIGINAL y convertir DESPUÉS: (float)"abc" da 0 sin avisar.
    - (int) corta los decimales; para una nota conviene (float).
    - Cada if necesita su propio else con su propio mensaje.
    - Dentro de un rango -> &&      Fuera de un rango -> ||
    - En if/elseif PHP se queda con el PRIMERO que se cumple, así que cada elseif
      solo necesita el límite de arriba con <. Probar siempre bordes y decimales (6, 7.5, 9.5).
    - match(true) hace lo mismo más corto, DEVUELVE un valor (sin echo dentro),
      lleva coma entre casos, "default" en vez de else y ; después de la llave final.
*/
if(isset($_GET['calificacion'])){
    if(is_numeric($_GET['calificacion'])){
        $nota = (float)$_GET['calificacion'];
        if($nota < 0 || $nota > 10){
            echo "valores fuera de rango";
        }else{
            $resultado = match(true){
            $nota < 6  => 'Reprobado',
            $nota < 8 => 'Suficiente',
            $nota < 10 => 'Notable',
            default => 'Excelente',
};

echo $resultado;
        }
    }else{
        echo "No es un numero";
    }
    
}else{
    echo "No llego ninguna calificacion";
}
?>

