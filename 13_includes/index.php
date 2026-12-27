<?php 
include 'includes/cabecera.php';//fragentos de codigo en otro
?>
<?php //solo llama una vez el elemento, no deja que se repita
include_once 'include/cabecera.php';
?>
<?php //Para la pagina y si no inlcuyes bien el fichero la para
require 'includesw/cabecera.php';
?>
<?php //Para la pagina y si no inlcuyes bien el fichero la para y tampoco te permite poner dos veces el fichero
require_once 'includesw/cabecera.php';
?>



        <div>
            <h2>Esta es la pagina de inicio</h2>
            <p>Texto de prueba de la pagina de inicio</p>
        </div>
        <?php 
        var_dump($nombre);
        ?>

<?php 
include 'includes/footer.php';
?>

