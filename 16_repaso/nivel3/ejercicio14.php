<?php
/*
EJERCICIO 14 — Saludar (Nivel 3: funciones con parámetro por defecto)

Enunciado:
    Función saludar($nombre, $idioma = 'es') que devuelva "Hola X", "Hello X" o "Bonjour X".

Para qué sirve:
    Los parámetros por defecto hacen una función más cómoda: lo habitual no hace falta
    escribirlo (saludar('Ana')) y solo se indica cuando cambia (saludar('Ana', 'en')).

Lo que aprendí:
    - $idioma = 'es' -> si no me pasan ese parámetro, vale 'es'.
    - Los parámetros con valor por defecto van al FINAL.
    - match($variable) compara valores exactos (sin true). match(true) es para rangos.
    - return match(...) { ... }; devuelve directamente lo que elige el match.
    - default cubre los idiomas desconocidos ('de' -> español).
    - match compara con ===, así que 'EN' no es 'en': strtolower() lo pasa a minúsculas
      antes de comparar (strtoupper() hace lo contrario).
    - El espacio entre palabras va DENTRO de las comillas: 'Hola ' . $nombre
*/

function saludar($nombre, $idioma = 'es'){
    $minus = strtolower(($idioma));
    return match($minus){
        'es' => 'Hola '. $nombre,
        'en' => 'Hello '. $nombre,
        'fr' => 'Bonjour '. $nombre,
        default => 'Hola '. $nombre,
    };
}




echo saludar('Fernando');
echo '<br>';
echo saludar('Joaquin', 'fr');
echo '<br>';
echo saludar('David', 'EN');
echo '<br>';









?>