# Ejercicios de repaso — de lo más sencillo a lo más "difícil"

Basados en lo que ya tienes en este folder. Sugerencia: crea una carpeta `16_repaso/` y un archivo por ejercicio.
Regla de oro: **no busques la solución hasta haberlo intentado 20 minutos.**

---
y
## Nivel 1 — Variables, tipos, constantes, operadores (01–06)

1. **Ficha personal.** Crea variables `$nombre`, `$edad`, `$altura` (float) y `$estudiante` (bool). Imprímelas en una sola frase con comillas dobles y luego otra vez concatenando con `.`. Haz `var_dump` de cada una.
2. **Constantes.** Define `IVA` con `define()` y `DESCUENTO` con `const`. Dado `$precio = 850`, calcula precio con descuento y luego con IVA. Muestra los 3 valores con `number_format($valor, 2)`.
3. **Conversión de temperatura.** Dada `$celsius = 36.6`, muestra Fahrenheit (`F = C * 9/5 + 32`) y Kelvin.
4. **Intercambio.** Tienes `$a = 5; $b = 9;`. Intercambia sus valores (a) con una variable auxiliar y (b) sin ella (pista: `[$a, $b] = [$b, $a];`).
5. **Operadores de comparación.** Imprime con `var_dump` el resultado de: `5 == "5"`, `5 === "5"`, `0 == ""`, `null == false`, `"abc" <=> "abd"`. Escribe en un comentario por qué da lo que da.

## Nivel 2 — Condicionales y bucles (08–10)

6. **Calificación.** Una nota (0–10) llega por GET. Muestra "Reprobado" (<6), "Suficiente" (6–7), "Notable" (8–9), "Excelente" (10). Si no llega o no es número, muestra un error. Hazlo primero con `if/elseif` y luego con `match(true)`.
7. **Día de la semana.** Un número 1–7 por GET → nombre del día con `switch`. Si es 6 o 7, añade "(fin de semana)".
8. **FizzBuzz.** Del 1 al 100: múltiplos de 3 → "Fizz", de 5 → "Buzz", de ambos → "FizzBuzz", si no el número.
9. **Factorial.** Calcula el factorial de un número que llegue por GET usando `while`. Luego hazlo con `for`.
10. **Pirámide.** Con bucles anidados dibuja (usa `<br>` y `&nbsp;` o `<pre>`):
    ```
    *
    **
    ***
    ****
    ```
    Extra: que la altura llegue por GET. Extra 2: hazla centrada.
11. **Números primos.** Muestra todos los primos entre 1 y 100. Usa `break` para salir del bucle interno en cuanto encuentres un divisor.
12. **Adivina el número (con GET).** `$secreto = 37;` El usuario manda `?n=50` y le dices "más bajo", "más alto" o "¡Acertaste!".

## Nivel 3 — Funciones e includes (12–13)

13. **Funciones matemáticas.** Escribe `esPar($n)`, `esPrimo($n)` y `factorial($n)` que **retornen** (no hagan echo). Úsalas para imprimir una tabla del 1 al 20 con columnas: número | par? | primo? | factorial.
14. **Parámetro por defecto.** `saludar($nombre, $idioma = 'es')` que devuelva "Hola X", "Hello X" o "Bonjour X".
15. **Validador de contraseña.** `validarPassword($pass)` que devuelva `true` solo si tiene 8+ caracteres, al menos una mayúscula y al menos un número (pistas: `strlen`, `preg_match`).
16. **Strings.** Funciones que reciban un texto y: (a) lo inviertan (`strrev`), (b) cuenten las vocales, (c) digan si es palíndromo ("anita lava la tina" → sí; ignora espacios y mayúsculas).
17. **Mini-sitio con includes.** Crea `header.php`, `footer.php` y `menu.php`. El menú debe marcar en negrita la página actual (pista: pasa una variable `$pagina_actual` antes del include). 3 páginas: inicio, servicios, contacto.

## Nivel 4 — Arrays (14–15)

18. **Estadísticas.** Dado `$numeros = [4, 8, 15, 16, 23, 42];` muestra suma, promedio, máximo, mínimo, sin usar `array_sum/max/min` (con un bucle). Luego compruébalo con esas funciones.
19. **Frase a palabras.** Con `explode`, separa una frase en palabras, muéstralas en `<ul>`, cuenta cuántas hay y vuelve a unirlas al revés con `implode`.
20. **Array asociativo de alumnos.**
    ```php
    $alumnos = [
        ['nombre' => 'Ana',  'nota' => 9.5],
        ['nombre' => 'Luis', 'nota' => 5.0],
        ['nombre' => 'Sara', 'nota' => 7.8],
    ];
    ```
    Muéstralos en una tabla HTML, pinta de rojo los reprobados, calcula el promedio del grupo y di quién tiene la nota más alta.
21. **Ordenar asociativos.** Ordena el array anterior por nota de mayor a menor (pista: `usort` con `<=>`).
22. **Contador de palabras.** Dado un texto, cuenta cuántas veces aparece cada palabra (`$conteo[$palabra]++`). Muestra las 5 más repetidas (`arsort`).
23. **Rehacer tu ejercicio 5 del bloque 2.** En [15_ejercicios/ejercicio5.php](15_ejercicios/ejercicio5.php) escribiste 3 archivos casi idénticos (1era, 2da, 3era). Reescríbelo para generar **todas** las filas con un solo `for` anidado. Si añades un cuarto juego por género, no debes tocar más que el array.

## Nivel 5 — Formularios, superglobales y validación (07, PROFUNDO 03–04)

24. **IMC.** Formulario con peso y altura (POST). Calcula el IMC y di la categoría. Valida que sean números positivos.
25. **Formulario que no se borra.** Formulario de registro (nombre, email, edad). Si hay error, vuelve a mostrar el formulario **con los valores ya escritos** y el error junto al campo correspondiente (no por GET con `header`, todo en el mismo archivo).
26. **Seguridad básica.** En el ejercicio anterior escribe en el nombre `<script>alert('hackeado')</script>`. ¿Qué pasa? Arréglalo con `htmlspecialchars()`. Revisa tus archivos viejos: ¿cuáles tienen ese mismo problema? (pista: [PHP_PROFUNDO/03_formularios/guardar.php](PHP_PROFUNDO/03_formularios/guardar.php), [PHP_PROFUNDO/08_ejercicios/ejercicio2.php](PHP_PROFUNDO/08_ejercicios/ejercicio2.php)).
27. **Checkboxes múltiples.** Formulario con varios checkboxes de "lenguajes que conoces" (`name="lenguajes[]"`). Muestra la lista seleccionada. Nota: en tu formulario de [03_formularios/index.php](PHP_PROFUNDO/03_formularios/index.php) el sexo usa checkbox con el mismo `name` — ¿qué pasa si marcas los dos? ¿Qué input sería el correcto?

## Nivel 6 — Sesiones y cookies (PROFUNDO 01–02)

28. **Contador de visitas.** Con una cookie que dure 30 días, muestra "Es tu visita número X". Con una sesión, muestra cuántas páginas llevas vistas en esta sesión. Compara ambos al cerrar el navegador.
29. **Tema oscuro/claro.** Dos links que guarden la preferencia en una cookie; la página cambia su color de fondo según la cookie.
30. **Login falso.** Usuario y contraseña fijos en el código. Si son correctos, guarda el usuario en `$_SESSION` y redirige a `panel.php`. `panel.php` debe expulsarte al login si no hay sesión. Botón de logout que destruya la sesión. (Tu archivo `02_loogut` no tiene extensión `.php` — ¿se ejecuta?)
31. **Carrito de compras.** Lista de 5 productos con precio. Botón "añadir" (por GET) que guarde en `$_SESSION['carrito']` las cantidades. Muestra el carrito con subtotales, total, y botones para quitar un producto y vaciarlo.

## Nivel 7 — Ficheros, directorios, subidas (PROFUNDO 05–07)

32. **Libro de visitas.** Formulario (nombre + mensaje) que añade una línea a `visitas.txt` (`file_put_contents` con `FILE_APPEND`) con la fecha. Debajo muestra todos los mensajes, el más reciente primero (`file()` + `array_reverse`).
33. **Explorador de carpeta.** Lista los archivos de una carpeta en una tabla con nombre, tamaño en KB (`filesize`) y fecha de modificación (`filemtime` + `date`). Extra: usa `scandir` en lugar de `opendir/readdir` y compara.
34. **Subidas seguras.** Mejora [07_subidas/upload.php](PHP_PROFUNDO/07_subidas/upload.php):
    - Limita el tamaño a 2 MB.
    - No confíes en `$archivo['type']` (lo manda el navegador y se puede falsificar): valida la extensión y usa `getimagesize()` o `mime_content_type()`.
    - Renombra el archivo (`uniqid()`) para que dos subidas con el mismo nombre no se pisen.
    - Botón para borrar cada imagen de la galería (`unlink`).
35. **Datos en JSON.** Guarda el array de alumnos del ejercicio 20 en `alumnos.json` (`json_encode` + `file_put_contents`), y haz un formulario que añada alumnos nuevos leyendo/reescribiendo el JSON (`json_decode`).

## Nivel 8 — Caza de bugs en TU código

Cada uno de estos archivos tiene algo raro. Encuéntralo, explica por qué pasa y corrígelo:

36. [11_ejercicios/index.php](11_ejercicios/index.php), ejercicio 6: la tabla HTML sale rara. (Mira el `border`.)
37. [11_ejercicios/index.php](11_ejercicios/index.php), ejercicios 5 y 7: la condición usa `$numero_1` y `$numero_2`, no `$numero_get1/2`. ¿Por qué funciona igual? ¿Qué pasaría si borras el ejercicio 4?
38. [11_ejercicios/index.php](11_ejercicios/index.php), ejercicio 4: ¿qué pasa si el segundo número es 0?
39. [12_funciones/predefinidas.php](12_funciones/predefinidas.php): el `if(isset($edad))` imprime los mensajes al revés.
40. [15_ejercicios/ejercicio4.php](15_ejercicios/ejercicio4.php): el enunciado pide un **string** y no hay ninguno.
41. [PHP_PROFUNDO/02_cookies/borrar_cookies.php](PHP_PROFUNDO/02_cookies/borrar_cookies.php): entra sin que exista la cookie → warning. ¿Qué falta?
42. [PHP_PROFUNDO/04_validacion/procesar_formulario.php](PHP_PROFUNDO/04_validacion/procesar_formulario.php): si todo está bien… ¿qué ve el usuario? Además, si hay dos errores, solo se muestra el último. Haz que se muestren todos.
43. [PHP_PROFUNDO/07_subidas/upload.php](PHP_PROFUNDO/07_subidas/upload.php): se hace `echo` antes de `header()`. Investiga el error "headers already sent" y por qué a veces no aparece.

## Nivel 9 — Proyectos integradores (junta todo)

44. **Lista de tareas (To-Do).** Añadir, marcar como hecha y borrar tareas. Guárdalas en un JSON. Usa funciones e includes (header/footer). Escapa todo lo que imprimas.
45. **Mini blog con login.** Login (sesión) → solo el usuario logueado puede crear entradas (título, texto, imagen opcional subida). Las entradas se guardan en JSON y la portada las muestra, la más reciente primero.
46. **Quiz.** 5 preguntas en un array (pregunta, opciones, respuesta correcta). Se muestran una por una guardando el avance en sesión; al final, puntuación y cuáles fallaste. Guarda el récord en una cookie.
47. **La landing page de tus notas.** En [Programacion_Basica.txt](Programacion_Basica.txt) tienes la lista de requisitos de una landing. Hazla en PHP: datos del negocio en un array (servicios con precio, contacto, horario), secciones con includes, formulario de contacto validado que guarde los mensajes en un archivo, y un link a Google Maps.

---

Cuando termines alguno, pásamelo y lo reviso.
