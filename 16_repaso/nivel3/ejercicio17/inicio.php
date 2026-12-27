<?php
/*
EJERCICIO 17 — Mini-sitio con includes (Nivel 3)
(Este comentario aplica a toda la carpeta ejercicio17/)

Enunciado:
    header.php, menu.php y footer.php se escriben una vez y se incluyen en
    3 páginas: inicio, servicios, contacto. El menú pone en negrita la página actual.

Para qué sirve:
    Así se arman los sitios reales: si cambias el header, cambia en todas las páginas.
    Sin includes tendrías que editar cada página a mano.

Pruébalo:
    localhost/PHP/PHP_ahora_si/16_repaso/nivel3/ejercicio17/inicio.php
    y navega con el menú: solo la página en la que estás sale en negrita.

Lo que aprendí:
    - include pega el otro archivo en ese lugar, como copiar y pegar.
    - La ruta se cuenta desde la página que hace el include: misma carpeta = solo el nombre.
    - Las variables viajan: $pagina_actual se crea ANTES del include y menu.php la usa.
    - Piezas (header/menu/footer) no se abren solas; las páginas sí.
    - <!DOCTYPE>, <html>, <body> van UNA vez: abren en header, cierran en footer.
    - <strong> va DENTRO del <li>: en un <ul> solo pueden ir <li> directamente.
    - echo (condición) ? "versión A" : "versión B";  escoge entre dos pedazos de HTML.
    - Dentro de echo "..." el href usa comillas simples: href='inicio.php'.
*/
?>
<?php $pagina_actual = 'inicio.php';?>  

<?php 

include 'header.php';
include 'menu.php';

?>  


    <h2>Ejercicio 17: Mini sitio web</h2>
    <p>Este es un ejercicio de php parar repasar lo que hago</p>







<?php 

include 'footer.php';
?>  
