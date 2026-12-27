<?php 

$error = "faltan_datos";

// es !empty (NO vacio), antes tenia solo empty() y por eso nunca entraba aqui aunque llenara el form bien
if(!empty($_POST['nombre']) && !empty($_POST['apellidos']) && !empty($_POST['email']) &&
    !empty($_POST['edad']) && !empty($_POST['contraseña'])){
        $error = "ok";
        $nombre = $_POST['nombre'];
        $apellidos = $_POST['apellidos'];
        $email = $_POST['email'];
        $contraseña = $_POST['contraseña'];


        //validar el nombre
        if(!is_string($nombre) || preg_match("/[0-9]/", $nombre)){
            $error = 'nombre';
        }

        //validar el apellido
        if(!is_string($apellidos) || preg_match("/[0-9]/", $apellidos)){
            $error = 'apellidos';
        }

        //validar el edad
        if(!filter_var($_POST['edad'], FILTER_VALIDATE_INT)){
            $error = 'edad';
        } else {
            $edad = (int)$_POST['edad'];
        }

        //validar el nombre
        if(empty($contraseña) || strlen($contraseña)< 5){
            $error = 'contraseña';
        }

        //validar la contraseña
        if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
            $error = 'email';
        }

        //var_dump($_POST);
        //var_dump($error);
        //die();

    }else{
        //este texto debe ser IDENTICO al de index.php linea 14, si no, el cartel rojo nunca aparece
        //yo habia puesto faltan valores, por ende no entraba y mostraba el cartel.
        $error = 'faltan_datos';
    }


if($error != 'ok'){
    header("Location:index.php?error=$error");
}
            


?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php if($error == 'ok'): ?>
        <h1>Datos validados correctamente</h1>
        <p><?= $nombre?></p>
        <p><?= $apellidos?></p>
        <p><?= $edad?></p>
        <p><?= $email?></p>
    <?php endif; ?>
</body>
</html>