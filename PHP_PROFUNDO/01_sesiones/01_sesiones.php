<?php 

/*
Una sesion almacena y persiste datos del usuario mientras este navega en un sitio web hasta que cierra sesion o
cierra el navegador
 */


//iniciar la sesion
session_start();
//variable local
$variables_normal = "TEXTO";
//variable de sesion, la puedo usar done sea
$_SESSION['variable_persistente'] = "variable de sesion";


echo $variables_normal."<br/>";
echo $_SESSION['variable_persistente'];
?>