<?php 

/**
 * Una coookie es un fichero que se almacena en el ordenador del usuario que visita la web
 * con el fin de recordar datos o rastrear cierta inforamcion o comportamiento
 * del mismo en la web
 */
 
//setcookie("nombre", "Valor que solo puede ser texto", "caducidad", "ruta de la cookie", "dominio")
setcookie("micookie", "valor de mi galleta");

//cookie con expiracion
setcookie("montly", "valor de mi cookie de 30 dias", time()+(60*60*24*30));
header('Location:ver_cookies.php ');

//
?>

