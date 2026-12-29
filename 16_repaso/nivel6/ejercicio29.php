<?php
/*
EJERCICIO 29 — Tema oscuro/claro (Nivel 6: sesiones y cookies)

Enunciado:
    Dos links que guarden la preferencia en una cookie; la página cambia su
    color de fondo según la cookie.

Para qué sirve:
    Recordar preferencias del usuario (tema, idioma, tamaño de letra) aunque
    cierre el navegador y vuelva días después.

Pruébalo:
    localhost/PHP/PHP_ahora_si/16_repaso/nivel6/ejercicio29.php
    Clic en Oscuro, cierra todo el navegador y vuelve: sigue oscuro.
    ?tema=morado -> cae en el default.  ?tema="><script>... -> no pasa nada.

Lo que aprendí:
    - <a href="?tema=oscuro"> sin nombre de archivo = vuelve a la MISMA página
      mandando datos por GET ($_GET['tema']).
    - Tres casos: llegó por el link -> lo uso y lo guardo en la cookie;
      no llegó -> leo la cookie; tampoco hay cookie -> 'claro' (con ??).
    - En el else NO busco en $_GET: entré ahí justo porque no existe.
    - El nombre de la cookie es FIJO ('tema', la etiqueta del cajón);
      lo que cambia es el valor. 'tema' solo es el nombre, para leerlo: $_COOKIE['tema'].
    - match es una máquina: $sale = match($entra) { valor => resultado, default => ... };
      lo que entra debe existir ya, y lo de la izquierda habla su mismo idioma.
      Se cierra con };  y sin $variable = el resultado se tira.
    - El match va DESPUÉS del if/else, donde $tema ya existe siempre.
    - CSS ignora valores que no conoce (background: oscuro): en F12 → Styles sale tachado.
    - Hex: #ffffff blanco, #000 negro, #222 casi negro. Más f = más claro.
    - Los <a> no heredan el color del body (tienen su propio azul/morado).
    - Lista blanca: $tema nunca se imprime, solo valores fijos salidos del match
      (con default). Así el XSS es imposible sin htmlspecialchars.
*/

if(isset($_GET['tema'])){
    $tema = $_GET['tema'];
    setcookie('tema',$tema, time()+(60*60*24*30));
}else{
    $tema = $_COOKIE['tema'] ?? 'claro';
}
$letra_color = match($tema){
        'oscuro' => 'white',
        'claro' => 'black',
        default => '#ffffff',
    };

    $fondo_color = match($tema){
        'oscuro' => '#222',
        'claro' => '#ffffff',
        default => '#222',
    };

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body style="background:<?= $fondo_color?>; color: <?= $letra_color ?> ">
    <a href="?tema=claro">Claro</a> | <a href="?tema=oscuro">Oscuro</a>
    <h1>HOLAAAAAA</h1>
    
</body>
</html>
