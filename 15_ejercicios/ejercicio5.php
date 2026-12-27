<?php 

/**
 * Crear un array con el contenido de la siguiente tabla
 * ACCION           AVENTURA                DEPORTES
 * GTA              DYING LIGHT             FIFA 20
 * COD              CRASH                   WW2K
 * DYING LIGHT      PRINCE OF PERSIA        NBA2K
 * cada fila debe ir en un fichero.
  
 */

$generos = [
    'ACCION' => ['GTA', 'COD', "DYING LIGH: THE BEAST"],
    'AVENTURA' => ['Dying Light 2: Stay Human', 'Crash Bandicoot', 'Mario 64'],
    'DEPORTES' => ['FIFA 20', 'WW2K', 'NBA2K'],
];

$indices = array_keys($generos);
?>

<table border=1>

    <?php require_once 'ejercicio5/encabezados.php'?>
    <?php require_once 'ejercicio5/1era.php'?>
    <?php require_once 'ejercicio5/2da.php'?>
    <?php require_once 'ejercicio5/3era.php'?>
</table>