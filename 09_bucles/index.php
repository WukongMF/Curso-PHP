<?php 
/*bucle while
Estructura de control que itera o repite la ejecucion de una serie de instrucciones
Las veces que sea necesario en base a una condicion.

while(condicon){

    bloque de instsrucciones
    otra instruccion
}
*/

$numero = 0;

while($numero <= 100){
    echo $numero;

    if($numero != 100){
        echo ", ";
    }

    $numero++;
}
echo"<hr>";



//Ejemplo While

if(isset($_GET['numero'])){//isset comprueba si existe una variable o no
//Se puede castear una variable poniendo entre parentesis la el tipo y luego el dato que queremos se convierta como se ve abajo
    $numero = (int)$_GET['numero'];
}else{
    $numero = 1;
}

echo "<h1>Tabla de multiplicar del numero $numero</h1>";

$contador =0;
while($contador <=10){
    echo "$numero x $contador =".($numero * $contador). "<br>";
    $contador++;
}

var_dump($numero);
    

echo"<hr>";

/*DO WHILE
do{
    bloque de instrucciones

}while()
*/

$edad = 19;
$contador = 1;
do{
    echo "eres mayor de edad y ya puedes entrar al local $contador <br>";
    $contador++;
}while($edad >= 18 && $contador <= 10);



?>

