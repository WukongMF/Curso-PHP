<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formularios PHP Y HTML</title>
</head>
    <body>
        <h1>Formulario</h1>
        <form action="" method="POST" enctype="multipart/form-data">
            <label for="nombre">Nombre:</label>
            <p><input type="text" name="nombre"/><br/></p>

            <label for="apellido">Apellido: </label>
            <p><input type="text" name="apellido"/><br/></p>

            <label for="boton">boton: </label>
            <p><input type="button" name="boton" value="Haz Click aqui"/><br/></p>

            <label for="sexo">Sexo: </label>
        <p>
            Mujer: <input type="checkbox" name="sexo" value="Mujer" />
            Hombre: <input type="checkbox" name="sexo" value="Hombre"/>
        </p>

            <label for="color">Color: </label>
            <p><input type="color" name="color"/></p>

            <label for="fecha">Fecha: </label>
            <p><input type="date" name="fecha"/><br/></p>

            <label for="correo">Correo: </label>
            <p><input type="email" name="correo"/><br/></p>

            <label for="archivo">archivo: </label>
            <p><input type="file" name="archivo" multiple="multiple"/><br/></p>

            <label for="pass">Contraseña: </label>
            <p><input type="password" name="pass"/><br/></p>

            <label for="continente">Continente: </label>
            <p>
                America Latina <input type="radio" name="continente" value="America Latina"/>
                Europa <input type="radio" name="continente" value="Europa"/>
                Asia <input type="radio" name="continente" value="Asia"/>
            </p>

            <label for="web">Pagina web: </label>
            <p><input type="url" name="web"/><br/></p>

            <textarea>

            </textarea><br/>

            Peliculas:
            <select name="peliculas">
                <option value="Spiderman">Spiderman</option>
                <option value="Batman">Batman</option>
                <option value="Jungla de cristal">Jungla de cristal</option>
                <option value="Gran Torino">Gran Torino</option>
            </select>

            <input type="submit" value="Enviar"/><br/>

        </form>
    </body>
</html>