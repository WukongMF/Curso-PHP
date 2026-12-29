<?php
/*
EJERCICIO 27 — Checkboxes múltiples (Nivel 5: formularios)

Enunciado:
    Formulario con varios checkboxes de "lenguajes que conoces" (name="lenguajes[]").
    Mostrar la lista seleccionada. Revisar el sexo con checkbox de
    PHP_PROFUNDO/03_formularios/index.php: ¿qué input sería el correcto?

Para qué sirve:
    Cuando el usuario puede escoger VARIAS opciones (intereses, permisos, etiquetas),
    PHP las recibe juntas como un array.

Pruébalo:
    localhost/PHP/PHP_ahora_si/16_repaso/nivel5/ejercicio27.php
    Marca PHP y Python -> "Seleccionaste: 2 lenguajes". Sin marcar -> mensaje.

Lo que aprendí:
    - name="lenguajes[]": los [] le dicen a PHP "junta los marcados en un array".
      En PHP la llave es $_POST['lenguajes'], SIN los corchetes.
    - Sin [], si se marcan varios con el mismo name solo llega el ÚLTIMO (los demás se pisan).
    - Un checkbox sin marcar NO se envía: la llave ni existe.
    - $_POST['lenguajes'] ?? []  -> por defecto lista vacía, para que la variable sea
      SIEMPRE array. Con ?? 'texto' el foreach truena ("string given"); sin ?? queda
      null y count() truena.
    - htmlspecialchars() no recibe arrays: se aplica a cada elemento dentro del foreach.
      (Los value se pueden cambiar con F12, así que también se escapan).
    - Dos puertas: isset($_POST['enviar']) = ¿dieron clic? (el botón con name siempre llega);
      count($languajes) > 0 = ¿marcaron algo?
    - <ul> y </ul> dentro del if, junto al foreach, para no dejar listas vacías.
    - checkbox = puedes escoger varios; radio con el mismo name = solo uno (sexo, continente).
*/

$languajes = $_POST['lenguajes'] ?? [];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lenguajes</title>
</head>
<body>
    <h1>Lenagujes de Programacion</h1>
    <form method="POST" action="" novalidate>
        <p> 
            PHP: <input type="checkbox" name="lenguajes[]" value='PHP' />
            Python: <input type="checkbox" name="lenguajes[]" value='Python' />
            JavaScript: <input type="checkbox" name="lenguajes[]" value='JavaScript' />
            Rust: <input type="checkbox" name="lenguajes[]" value='Rust' />
            Go: <input type="checkbox" name="lenguajes[]" value='Go' />
            C: <input type="checkbox" name="lenguajes[]" value='C' />
        </p>
        <input type="submit" name= 'enviar' value="Enviar datos"/>
    </form>

    <?php

    
        if(isset($_POST['enviar'])){
            if(count($languajes) > 0){
                echo"Seleccionaste: ".(count($languajes)) ." lenguajes";
                echo '<ul>';
                foreach($languajes as $lenguaje){
                    echo("<li>".htmlspecialchars($lenguaje)."</li>") ;
            }
                echo '</ul>';
            }else{
                echo 'No seleccionaste lenguajes';
            }
        }
                
    
    
    ?>
</body>
</html>