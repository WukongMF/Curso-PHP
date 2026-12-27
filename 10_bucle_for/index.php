<?php 

/* 
FOR

for(variable condicion, condicion, actualiza el contador){
    //bloque de instrucciones
}

*/

$resultado = 0;

for($i = 0; $i <= 100; $i++){
    $resultado += $i;
   // echo "<p>$resultado</p>";
}

echo "<h1>El resultado es: $resultado</h1>";


if(isset($_GET['numero'])){//isset comprueba si existe una variable o no
//Se puede castear una variable poniendo entre parentesis la el tipo y luego el dato que queremos se convierta como se ve abajo
    $numero = (int)$_GET['numero'];
}else{
    $numero = 1;
}

echo"<hr>";

echo "<h1>Tabla de multiplicar del numero $numero</h1>";

for($contador = 1; $contador <= 10; $contador++){
    if($numero == 45){
        echo "No se puede ese numero";
        break;  
    }
    echo "$numero x $contador =".($numero * $contador). "<br>";
}

var_dump($numero);
    

echo"<hr>";




?>