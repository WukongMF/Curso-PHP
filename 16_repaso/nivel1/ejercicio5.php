<?php
/*
EJERCICIO 5 — Operadores de comparación (Nivel 1: operadores)

Enunciado:
    Mostrar con var_dump el resultado de: 5 == "5", 5 === "5", 0 == "",
    null == false y "abc" <=> "abd", y explicar en un comentario por qué da lo que da.

Para qué sirve:
    Conocer las "sorpresas" de PHP al comparar valores de distinto tipo. Los datos que
    llegan de formularios o de la URL SIEMPRE son string, así que esto importa en todo
    lo que viene después (ejercicios 6 y 7, validaciones, etc.).

Lo que aprendí:
    - Si pongo la comparación entre comillas '5 == "5"', PHP no compara: es solo texto.
    - ==  convierte los tipos antes de comparar (type juggling).
    - === compara valor Y tipo. Usar === siempre que se pueda.
    - Valores "falsy" (equivalen a false): null, 0, "", "0", [].
    - <=> (nave espacial) devuelve -1, 0 o 1 según si el de la izquierda es menor, igual o mayor.
*/
//Este nos indica que  el 5(int) es igual 5(str), lo cual es verdad, 5 es igual a 5.
var_dump(5 == "5");
//Este operador dice que si es identico, no lo es auqnue sean 5, uno es str y otro int
var_dump(5 === "5");
//No es igual, que no tenga texto no sigfnica que no tenga valor, convierte el numero en string.
var_dump(0 == "");
//da true, y es porque mnull lo convierte a false
var_dump(null == false);
// da -1 porque al tener la segunda expresion la letra d, ya es mayor.
var_dump("abc" <=> "abd");
?>