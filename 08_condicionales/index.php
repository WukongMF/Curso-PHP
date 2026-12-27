<?php 
/*
//CONDICIONAL IF
    if(condicion){
        instrucciones
    }else{
        otras instrucciones
    }
*/

//ejemplo 1
$color = "verde";

if($color=="rojo"){
    echo "EL COLOR ES ROJO";
}else{
    echo "El color no es rojo";
}
echo"<hr>";/*
//OPERADORES DE COMPARACION
== IGUAL
=== IDENTICO
!= DISTINTO
<> diferente
!== No identico
< menor que
> mayor que
<= menor o igual que
>= mayor o igual que

//OPERADORES LOGICOS
&& AND
|| OR
! Not
and, or
*/


//ejemplo 2

$year = 2019;

if($year != 2019){
    echo "Es un year diferente a 2019";
}else{
    echo "Estamos en 2019";
}
echo"<hr>";

//ejemplo 3
$edad = 24;
$nombre = "Vianey";
$ciudad = "Salitre";
$continente = "Europa";

if($edad >= 18){
    echo "<h1>$nombre es mayor de edad</h1>";
    if($continente == "America"){
        echo "<h2>Y es de $ciudad</h2>";
    }else{
        echo "No es de America";
    }
}else{
    echo "<h2>$nombre no eres mayor de edad</h2>";
}
echo"<hr>";
//ejemplo 4

$dia = 4;
if($dia==1){
    echo "Es lunes";
}elseif($dia==2){
    echo "Es Martes";
}elseif($dia==3){
    echo "Es miercoles";
}elseif($dia==4){
    echo"es jueves";
}elseif($dia==5){
    echo "es viernes";
}else{
    echo "Es fin de semana";
}
echo"<hr>";
//ejemplo 5

$edad1 = 18;
$edad2 = 90;
$edad_oficial = 15;

if($edad_oficial >= $edad1 && $edad_oficial <= $edad2){
    echo "Aun va a la escuela";
}else{
    echo "ya no va a la escuela";
}
echo"<hr>";

//SWITCH

$dia = 8;

switch($dia){
    case 1:
        echo "Lunes";
        break;
    case 2:
        echo "Martes";
        break;
    case 3:
        echo "Miercoles";
        break;
    case 4:
        echo "Jueves";
        break;
    case 5:
        echo "Viernes";
        break;
    default:
        echo"Fin de semana";
}

echo"<hr>";

$pais = "Mexico";
if($pais=="Mexico" || $pais=="colombia" || $pais=="Espana"){
    echo "en este country speak spanish";
}else{
    echo "No se habla espanol";
}

echo"<hr>";


goto marca;//El got lo que hace es saltarse instrucciones, es decir lo que este deajo de el se lo salta y busca su "variable"
//en este caso es marca entonces cuando el programa llega aqui, busca marca y se salta todo lo que haya hasta ahi.
echo "<h3>Instruccion 1</h3>";
echo "<h3>Instruccion 2</h3>";
echo "<h3>Instruccion 3</h3>";
echo "<h3>Instruccion 4</h3>";

marca:
echo "<h3>Me salte 4 prints</h3>";



?>

