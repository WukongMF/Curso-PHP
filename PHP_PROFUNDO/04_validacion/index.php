<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validacion de Formularios</title>
</head>
<body>
    <h1> Validar formularios en PHP</h1>
    
    <?php
        //aqui se lee el error que llega por GET desde procesar_formulario.php (header Location)
        if(isset($_GET['error'])){
            $error = $_GET['error'];
            //el string 'faltan_datos' debe coincidir exacto con el de procesar_formulario.php, sino nunca entra
            //yo tenia en procesar_formulario.php "faltan valores"
            if($error == 'faltan_datos'){
                echo '<strong style="color:red">Introduce todos los datos del formulario</strong>';
            }
            if($error == 'nombre'){
                echo '<strong style="color:red">Introduce bien el nombre</strong>';
            }
            if($error == 'apellidos'){
                echo '<strong style="color:red">introduce corerectamnete los apellidos</strong>';
            }
            if($error == 'edad'){
                echo '<strong style="color:red">Edad no valida</strong>';
            }
            if($error == 'email'){
                echo '<strong style="color:red">Email no valido</strong>';
            }
            if($error == 'contraseña'){
                echo '<strong style="color:red">La contraseña debe ser mayor a 5 caracteres</strong>';
            }
        }

    ?>



    <form method="POST" action="procesar_formulario.php">
        <label for="nombre">Nombre</label><br/>
        <input type="text" name="nombre" required="required" pattern="[a-zA-Z]+" ><br/>

        <label for="apellidos">Apellidos</label><br/>
        <input type="text" name="apellidos" required="required" pattern="[a-zA-Z]+" ><br/>

        <label for="edad">Edad</label><br/>
        <input type="number" name="edad" required="required" pattern="[0-9]+"><br/>

        <label for="email">Email</label><br/>
        <input type="text" name="email" required="required"><br/>

        <label for="contraseña">Contraseña</label><br/>
        <input type="password" name="contraseña" required="required" minlength="5" ><br/>

        <input type="submit" value="Enviar">
    </form>
</body>
</html>