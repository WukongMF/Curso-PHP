<?php

//constantes: Contenedor de informacion que no puede variar

define('nombre', 'fernando');
define('web', 'http://localhost/PHP/PHP_ahora_si/04_tipos/');

echo '<h1>'.nombre.'</h1>'.'<br>';

//variable
$web = "http://localhost/PHP/PHP_ahora_si/04_tipos/";
echo $web.'<br>';

//constantes predefinidas

echo PHP_OS.'<br>';
echo PHP_VERSION.'<br>';
echo PHP_EXTENSION_DIR.'<br>';
echo __LINE__.'<br>';
echo __FILE__.'<br>';

function holaMundo(){
    echo __FUNCTION__;
}

holaMundo().'<br>';


?>