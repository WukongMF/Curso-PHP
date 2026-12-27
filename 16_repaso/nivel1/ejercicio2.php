<?php
/*
EJERCICIO 2 — Constantes (Nivel 1: constantes y operadores)

Enunciado:
    Definir IVA con define() y DESCUENTO con const. Dado $precio = 850, calcular el
    precio con descuento y luego con IVA. Mostrar los 3 valores con number_format().

Para qué sirve:
    Practicar las dos formas de crear constantes (valores que no cambian en todo el
    programa) y operaciones aritméticas que se usan en cualquier tienda o factura.

Lo que aprendí:
    - define('IVA', 0.16) y const DESCUENTO = 0.35 hacen lo mismo; las constantes no llevan $.
    - $precio * IVA es SOLO el impuesto, no el precio final. El precio final es
      precio + (precio * IVA), o lo que es igual: precio * (1 + IVA).
    - El orden importa: primero se descuenta y al resultado se le suma el IVA.
    - number_format($valor, 2) muestra el número con 2 decimales (552.5 -> 552.50).
*/

define('IVA', 0.16);
const DESCUENTO = 0.35;
$precio = 850;
echo 'El precio del producto es: '.$precio;
echo '<br>';

$precio_descuento = $precio -($precio * DESCUENTO) ;
echo 'El precio del producto con descuento es: '.$precio_descuento;
echo '<br>';

$precio_final = $precio_descuento + ($precio_descuento * IVA);
echo 'El precio del producto con descuento e IVA es: '.$precio_final;
echo '<br>';

echo number_format($precio_descuento, 2, '.');
echo '<br>';

echo number_format($precio_final, 2, '.');
echo '<br>';
?>