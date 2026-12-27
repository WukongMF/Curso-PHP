<?php 
//para mostrar el valor de las cookies debo usar $_COOKIE, una variable superglobal
//es un arrray asociativo.


if(isset($_COOKIE['micookie'])){
    echo "<h1>".$_COOKIE['micookie']."</h1>";
}else{
    echo "No existe la cookie";
}


if(isset($_COOKIE['unyear'])){
    echo "<h1>".$_COOKIE['unyear']."</h1>";
}else{
    echo "No existe la cookie";
}
?>
<a href="01_crear_cookiess.php">crear Mis galletas</a>
<a href="borrar_cookies.php">Borrar Mis galletas</a>