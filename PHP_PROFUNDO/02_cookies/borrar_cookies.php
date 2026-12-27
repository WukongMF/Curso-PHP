<?php 
//para borrar una cookie hay que caducarla, a diferencia de la sesion.
if($_COOKIE['micookie']){
    unset($_COOKIE['micookie']);
    setcookie('micookie', '', time()-100);
}

header('Location:ver_cookies.php ');
?>