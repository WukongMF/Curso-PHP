<?php
/*
EJERCICIO 30 — Login falso (Nivel 6: sesiones y cookies)
Archivos: login.php (este), panel.php, logout.php

Enunciado:
    Usuario y contraseña fijos en el código. Si son correctos, guardar el usuario
    en $_SESSION y redirigir a panel.php. panel.php debe expulsarte al login si no
    hay sesión. Botón de logout que destruya la sesión.
    (¿Se ejecuta PHP_PROFUNDO/01_sesiones/02_loogut, que no tiene .php?)

Para qué sirve:
    Es el esqueleto de cualquier zona privada: login, páginas protegidas y salir.
    (En un sitio real la contraseña se guarda con password_hash/password_verify,
    nunca en texto plano.)

Pruébalo:
    localhost/PHP/PHP_ahora_si/16_repaso/nivel6/ejercicio30/login.php
    Kyle Crane / CURSO1234 -> panel. Datos malos -> "datos incorrectos".
    Ventana privada + URL directa de panel.php -> te regresa al login.
    Cerrar sesión y volver a panel.php -> te regresa al login.

Lo que aprendí:
    - header('Location: x.php'); exit;  header solo AVISA, no detiene el script:
      sin exit, lo de abajo se ejecuta y se manda igual.
    - header, setcookie y session_start van antes de cualquier echo/HTML.
    - Dos niveles de if: ¿enviaron? -> ¿coinciden? El else va pegado a la }
      del if que compara. PHP mira las LLAVES, no la sangría (Shift+Alt+F acomoda).
    - Sin llaves, un if solo controla la primera línea de abajo.
    - Guardar en $_SESSION ES iniciar sesión: solo dentro de la rama correcta.
      Fuera del if, cualquiera queda "logueado" sin contraseña.
    - Dentro del if ya no se vuelve a preguntar; ?? no es "si no", el else sí.
    - match traduce UN valor a varios resultados; para sí/no con dos
      condiciones se usa if con &&.
    - type="password" para los puntitos; nunca poner las credenciales en value
      (F12 las muestra); placeholder para texto de ayuda.
    - Las variables NO viajan entre páginas ($user no existe en panel.php);
      solo $_SESSION, y con la MISMA llave ('name') en todos los archivos.
    - Proteger una página: session_start + if(!isset(...)) { header; exit; }
      hasta arriba, antes de mandar el contenido.
    - logout: session_start antes de session_destroy (hay que abrirla para destruirla).
    - Rutas de los links relativas a la página actual, y con / (no \).
    - Apache solo ejecuta archivos .php: sin extensión manda el código como
      texto (no funciona y expone el código).
*/
session_start();
$user = 'Kyle Crane';
$password = 'CURSO1234';
$mensaje = '';


if (isset($_POST['name'], $_POST['password'])) {
    if ($_POST['name'] == $user && $_POST['password'] == $password) {
        $_SESSION['name'] = $user;
        header('Location: panel.php');
        exit;
    } else {
        $mensaje = "datos incorrectos";
    }
}



?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form method="POST" action="" novalidate>
        <p>
            Nombre de usuario: <input type="text" name="name" />
        </p>
        <p>
            Contraseña: <input type="password" name="password" />
        </p>
        <input type="submit" name='enviar' value="Enviar datos" />
    </form>
    <?= $mensaje; ?>

</body>

</html>