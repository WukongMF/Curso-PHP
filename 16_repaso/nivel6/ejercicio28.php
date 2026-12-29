<?php
/*
EJERCICIO 28 — Contador de visitas (Nivel 6: sesiones y cookies)

Enunciado:
    Con una cookie que dure 30 días, mostrar "Es tu visita número X".
    Con una sesión, mostrar cuántas páginas llevas vistas en esta sesión.
    Comparar ambos al cerrar el navegador.

Para qué sirve:
    Recordar cosas del usuario entre una página y otra: la cookie para lo que debe
    durar días (preferencias, "recuérdame"), la sesión para lo de esta visita
    (login, carrito).

Pruébalo:
    localhost/PHP/PHP_ahora_si/16_repaso/nivel6/ejercicio28.php
    Recarga varias veces: suben los dos. Cierra TODO el navegador y vuelve:
    las visitas siguen (cookie), la sesión vuelve a 1.

Lo que aprendí:
    - Patrón contador: leer con ?? 0, sumar 1, guardar de nuevo.
    - setcookie(nombre, valor, time()+segundos) va ANTES de cualquier echo/HTML.
      $_COOKIE trae el valor de la visita ANTERIOR; por eso se muestra mi variable.
    - Cookie con fecha de expiración = se guarda en el disco del navegador y
      sobrevive al cerrarlo (en F12 → Application → Cookies, Expires = una fecha).
    - Sesión: los datos viven en el SERVIDOR; el navegador solo guarda el ticket
      PHPSESSID (Expires = "Session"), que muere al cerrar el navegador -> sesión nueva.
    - session_start() hasta arriba en cada página que use $_SESSION.
    - Si guardo texto en $_SESSION ('paginas') y luego le sumo 1 -> TypeError
      "string + int". La sesión vieja sigue ahí aunque arregle el código: hay que
      borrar PHPSESSID (F12) o cerrar el navegador.
    - "Continuar donde lo dejaste" o el navegador corriendo en segundo plano
      pueden revivir la sesión: para probar, cerrarlo de verdad.
*/
session_start();
$paginas = $_SESSION['paginas'] ?? 0;
$paginas += 1;
$_SESSION['paginas'] = $paginas;

$dias = $_COOKIE['days'] ?? 0;
$dias += 1;
setcookie("days", $dias, time()+(60*60*24*30));
echo 'Hola bienvenido, es tu visita numero: '.$dias;
echo '<br>';
echo 'Y esta es tu sesion numero: '.$paginas;


?>