<!DOCTYPE HTML>
<html lang="es">
    <head>
        <meta charset="utf-8"/>
        <title>Imprimir por pantalla- PHP</title>
    </head>
    <body>
        <h1>Curso PHP</h1>

        <?= "Ayuda esto es una basura " ?> <!-- Esto es un "atajo" para imprimir algo-->

        <?php
            //Esto es como imprimir con html dentro de php
            echo '<h3>Listado de games:</h3>';

            //Lista hecha e impresa con php
            echo "<ul>"
                ."<li>GTA</li>"
                ."<li>Fifa</li>"
                ."<li>Dying Light</li>"
                ."</ul>";
            //Parrafo hecho en php con html(auxilio)
            echo '<p>Esta es toda'.'-'.'lista de juegos</p>';
            /*Asi se comenta multilinea en php, en php se abre con la siguiente nomenclatura:
                <?php ?>
             Todo lo que este dentro de eso es codigo php y si quieres meter html pues se hace como esta arriba
            
            */
        ?>
    </body>
</html>
