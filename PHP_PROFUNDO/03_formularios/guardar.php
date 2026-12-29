<?php

if(isset($_POST['titulo']) && isset($_POST['descripcion'])){
    echo "<h1>".htmlspecialchars($_POST['titulo'])."</h1>";
    echo "<h2>".htmlspecialchars($_POST['descripcion'])."</h2>";
}
?>
