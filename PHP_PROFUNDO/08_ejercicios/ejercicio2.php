<?php 
/*
Ejercicio 2.

1. Una funcion
2. Validar un email con filter_var
3. Recoger variable por get y validarla.
4. Mostrar el resultado

*/
function email_filter($correo){
     if(!filter_var($correo, FILTER_VALIDATE_EMAIL)){
            echo "<h1>El correo".htmlspecialchars($correo)."no es válido</h1>";
        }else {
        echo "<h1>El correo".htmlspecialchars($correo)." es válido</h1>";
    }
}


if(!empty($_GET['correo'])){
    email_filter($_GET['correo']);
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=<, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <img src="https://external-content.duckduckgo.com/iu/?u=https%3A%2F%2Fc.tenor.com%2FnLGLgGb4zpYAAAAC%2Fbaile-del-troleo-baile-de-ulloa.gif&f=1&nofb=1&ipt=724be324da29fb9ee15e7c4067f9ff2e2f52114cdc1840dfe25e958cc5e6b885">
</body>
</html>