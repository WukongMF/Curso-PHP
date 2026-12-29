<?php
/*
EJERCICIOS 25 y 26 — Formulario que no se borra + seguridad XSS (Nivel 5: formularios)

Enunciado:
    Registro con nombre, email y edad. Si hay errores, volver a mostrar el
    formulario con lo que el usuario ya escribió y cada error junto a su campo.
    Todo en el mismo archivo.

Para qué sirve:
    Es lo que hace cualquier formulario bien hecho: el usuario solo corrige el
    campo malo, sin volver a escribir todo.

Pruébalo:
    localhost/PHP/PHP_ahora_si/16_repaso/nivel5/ejercicio25.php
    Fernando / malo / 200 -> errores en email y edad, los datos siguen escritos.
    Fernando / a@b.com / 25 -> "Registro exitoso Fernando".

Lo que aprendí:
    - value="<?= $nombre ?>" rellena el input. <?= imprime; <?php sin echo NO imprime nada.
    - $nombre = $_POST['nombre'] ?? '';  -> el ?? ya hace el isset; la 1a vez queda ''.
    - trim($_POST['nombre'] ?? '')  -> el ?? va DENTRO del trim; al revés da Warning.
    - El value devuelve lo escrito aunque esté mal (para corregirlo); validar va aparte.
    - $errores = [] ANTES, y un if SEPARADO por campo, para mostrar todos los errores a la vez.
    - Validar solo si se envió: isset($_POST['nombre'], $_POST['email'], $_POST['edad']).
    - !filter_var($x, FILTER_VALIDATE_EMAIL): el ! niega el RESULTADO.
      filter_var($x, !FILTER_...) niega el filtro -> "Unknown filter with ID 0".
    - Edad: !filter_var($edad, FILTER_VALIDATE_INT) || $edad < 1 || $edad > 120.
    - <?= $errores['email'] ?? '' ?> muestra el error del campo solo si existe.
      ($error = 'email' asigna la palabra y la imprime siempre.)
    - Éxito: se envió && count($errores) == 0.
    - novalidate en el <form> apaga la validación del navegador para probar la de PHP.

EJERCICIO 26 — Seguridad básica: XSS (se hizo sobre este mismo archivo)

Enunciado:
    Meter <script>alert('hackeado')</script> en el formulario, ver qué pasa y
    arreglarlo con htmlspecialchars(). Buscar el mismo problema en archivos viejos.

Para qué sirve:
    XSS (Cross-Site Scripting): si se imprime lo que escribe el usuario tal cual,
    cualquiera puede meter código en tu página solo usando el formulario.

Lo que aprendí:
    - Dentro de value="..." el script es texto... hasta que alguien escribe "> para
      cerrar las comillas y la etiqueta; entonces se ejecuta.
    - En el mensaje de éxito el script quedaba suelto en la página y se ejecutaba.
    - htmlspecialchars() convierte < > " ' en &lt; &gt; &quot; &#039;: el navegador
      los MUESTRA pero no los ejecuta.
    - Va DENTRO del <?= ?>, envolviendo la variable: <?= htmlspecialchars($nombre) ?>.
    - Regla de oro: todo lo que venga del usuario y se imprima en HTML, con htmlspecialchars.
      Los mensajes que escribí yo (errores) no lo necesitan.
    - Por GET el ataque cabe en un link: basta que la víctima le dé clic.
    - Arreglados también: 07_SUperglobales/recibir.php, PHP_PROFUNDO/03_formularios/guardar.php,
      PHP_PROFUNDO/08_ejercicios/ejercicio2.php.
*/
$nombre = trim($_POST['nombre'] ?? '');
$email = $_POST['email'] ?? '';
$edad = $_POST['edad'] ?? '';
$errores = [];

if(isset($_POST['nombre'], $_POST['email'], $_POST['edad'] )){
    if($nombre == ''){
        $errores['nombre'] = 'Ingresa un nombre valido';
    }

    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $errores['email'] = 'Ingresa un Email valido (ejemplo"gmail.com")';
    }

    if(!filter_var($edad, FILTER_VALIDATE_INT) || $edad < 1 || $edad >120){
        $errores['edad'] = 'Ingresa una edad valida';
    }
}

?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8"/>
        <title>Formulario PHP</title>
    </head>
    <body>
        <h1>Formulario EN PHP</h1>
        <h2>POST</h2>
        <form method="POST" action="" novalidate>
            <p>
                <label for="nombre">Nombre</label>
                <input type="text" name="nombre" value="<?= htmlspecialchars($nombre)?>" />
                <span style='color:red'><?= $errores['nombre']?? '' ?></span>
                
            </p>

            <p>
                <label for="email">Correo</label>
                <input type="email" name="email" value="<?= htmlspecialchars($email)?>"/>
                <span style='color:red'><?= $errores['email'] ?? '' ?></span>
            </p>

            <p>
                <label for="edad">Edad</label>
                <input type="number" name="edad" value= "<?=htmlspecialchars($edad)?>"/>
                <span style='color:red'><?= $errores['edad'] ?? '' ?></span>
            </p>
              
            <input type="submit" value="Enviar datos"/>
        </form>

            <?php

                if(isset($_POST['nombre'], $_POST['email'], $_POST['edad'] ) && count($errores)== 0){
                    echo 'Registro exitoso '.htmlspecialchars($nombre);
                }

            ?>
            
    </body>
</html>