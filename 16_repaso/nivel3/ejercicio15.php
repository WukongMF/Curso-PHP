<?php
/*
EJERCICIO 15 — Validar contraseña (Nivel 3: funciones + validación)

Enunciado:
    validarPassword($pass) devuelve true solo si tiene 8+ caracteres, al menos una
    mayúscula y al menos un número.

Para qué sirve:
    Es lo que hace cualquier formulario de registro. Meterlo en una función permite
    reutilizarlo en todas las páginas que pidan contraseña.

Lo que aprendí:
    - Dentro de una función solo existen sus parámetros y sus variables locales:
      $contraseña de otro archivo no existe aquí, se usa $pass.
    - $pass >= 8 compara la contraseña misma; la longitud es strlen($pass) >= 8.
    - strlen($pass) sola (sin comparar) es casi siempre truthy: no valida nada.
    - preg_match("/[0-9]/", $pass) -> ¿hay algún número?   "/[A-Z]/" -> ¿alguna mayúscula?
    - if (todo se cumple) return true;  y después  return false;  (no hace falta else).
    - [A-Z] no incluye la Ñ ni letras con acento: "Ñandú2024" da false.
*/


function validarPassword($pass){

    if(strlen($pass) >= 8 && preg_match("/[0-9]/", $pass) && preg_match("/[A-Z]/", $pass)){
        return true;
    }
    return false;
}

var_dump(validarPassword("abc"));
var_dump(validarPassword("Abcdefg1"));

?>