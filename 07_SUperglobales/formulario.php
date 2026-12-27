<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8"/>
        <title>Formulario PHP</title>
    </head>
    <body>
        <h1>Formulario EN PHP</h1>
        <h2>GET</h2>
        <form method="GET" action="recibir.php">
            <p>
                <label for="nombre">Nombre</label>
                <input type="text" name="nombre"/>
            </p>

            <p>
                <label for="apellidos">Apellidos</label>
                <input type="text" name="apellidos"/>
            </p>
            
            <input type="submit" value="Enviar datos"/>
        </form>

        <h2>POST</h2>
        <form method="POST" action="recibir.php">
            <p>
                <label for="nombre">Nombre</label>
                <input type="text" name="nombre"/>
            </p>

            <p>
                <label for="apellidos">Apellidos</label>
                <input type="text" name="apellidos"/>
            </p>
            
            <input type="submit" value="Enviar datos"/>
        </form>
            
            
    </body>
</html>