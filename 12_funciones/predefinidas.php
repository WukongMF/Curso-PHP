<?php 

//debugg
$nombre = "Fernando";
var_dump($nombre);

//fecha
echo date('d-m-y');
echo '<br>';
echo time();

//matematicas
echo '<br>';
echo "raiz cuadrada de 10: ".sqrt(10);

echo '<br>';
echo 'numero aleatorio entre 1 y 10: '.rand(1,10);


echo '<br>';
echo 'numero pi: '. pi();

echo '<br>';
echo 'redondear: '.round(7.891234);

//funciones generales
echo gettype($nombre);

if(is_string($nombre)){
    echo 'la variable es un string';
}

if(is_float($nombre)){
    echo 'la variable no es un float';
}

//comprobar existencia de una variable
if(isset($edad)){
    echo 'no existe';

}else{
    echo 'la variable existe';
}


//limpiar espacios
echo "<br>";
$frase = "    mi contenido    ";
var_dump(trim($frase));

//eliminar variables / indices
$year = 2020;
unset($year);
var_dump($year);

//empty
//comprobar variable vacia

$texto = "        ";
if(empty(trim($texto))){
    echo 'Esto esta vacio';
}else{
    echo 'la variable esta llena';
}

//contar caracteres de un string
$cadena = "123456";
echo strlen($cadena);
echo '<br>';

//ecnontrar caracter

$frase1 = "la vida es bella";
echo strpos($frase1, "vida");
echo '<br>';


//Reemplazar contenido de un string
$frase1 = str_replace("vida", "moto", $frase1);
echo $frase1;
echo '<br>';


//Convertir a mayusculas y minusculas
echo strtolower($frase1);
echo '<br>';
echo strtoupper($frase1);
?>