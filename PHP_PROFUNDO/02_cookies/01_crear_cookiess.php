<?php 

/**
 * Una coookie es un fichero que se almacena en el ordenador del usuario que visita la web
 * con el fin de recordar datos o rastrear cierta inforamcion o comportamiento
 * del mismo en la web
 */
 
//setcookie("nombre", "Valor que solo puede ser texto", "caducidad", "ruta de la cooike", "dominio")
setcookie("micookie", "valor de mi galleta");

//cookie con expiracion
setcookie("unyear", "valor de mi cookie de 365 dias", time()+(60*60*24*365));
header('Location:ver_cookies.php ');

//
?>

