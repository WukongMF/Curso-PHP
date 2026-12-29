<?php 

echo "<h1>".htmlspecialchars($_GET['nombre'])."</h1>";
echo "<h1>".htmlspecialchars($_GET['apellidos'])."</h1>";

echo "<h1>".htmlspecialchars($_POST['nombre'])."</h1>";
echo "<h1>".htmlspecialchars($_POST['apellidos'])."</h1>";


var_dump($_GET);
var_dump($_POST);
?>