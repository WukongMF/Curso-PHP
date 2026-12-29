# Curso PHP

Mi avance aprendiendo PHP desde cero: las lecciones del curso y un repaso de 47 ejercicios, ordenados de lo más sencillo a lo más difícil.

## Contenido

| Carpeta | Qué hay |
|---|---|
| `01_hola_mundo` … `15_ejercicios` | Lecciones del curso: variables, tipos, constantes, operadores, superglobales (`$_GET`, `$_POST`), condicionales, bucles, funciones, includes y arrays |
| `PHP_PROFUNDO` | Temas más avanzados: sesiones, cookies, formularios, validación, ficheros, directorios y subida de archivos |
| `16_repaso` | Ejercicios de repaso organizados por nivel (ver abajo) |
| `EJERCICIOS_REPASO.md` | Enunciados de los 47 ejercicios del repaso |

## Repaso

Cada ejercicio de `16_repaso` empieza con un comentario que explica el enunciado, para qué sirve y lo que aprendí al hacerlo.

| Nivel | Tema | Estado |
|---|---|---|
| 1 | Variables, tipos y operadores (1–5) | ✅ |
| 2 | Condicionales y bucles (6–12) | ✅ |
| 3 | Funciones, strings e includes (13–17) | ✅ |
| 4 | Arrays (18–23) | ✅ |
| 5 | Formularios y validación (24–27) | 🔄 24–26 hechos |
| 6 | Sesiones y cookies (28–31) | ⬜ |
| 7 | Ficheros (32–35) | ⬜ |
| 8 | Cazar bugs en mi propio código (36–43) | ⬜ |
| 9 | Proyectos (44–47) | ⬜ |

## Cómo correrlo

Necesitas un servidor con PHP 8 (yo uso [WampServer](https://www.wampserver.com/) en Windows).

1. Copia esta carpeta dentro de `C:\wamp64\www\`.
2. Arranca WampServer.
3. Abre en el navegador `http://localhost/<carpeta>/` y entra al archivo que quieras ver, por ejemplo `16_repaso/nivel5/ejercicio24.php`.
