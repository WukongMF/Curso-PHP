<?php
//Operadores aritmeticos en PHP
$numero1 = 20;
$numero2 = 55;
?>

<h1>Operadores</h1>


<h3>Suma</h3>
<p>
    Para realizar una suma en PHP se utiliza el operador "+" y cada variable.<br>
    En este caso tenemos dos variables:<br>
    <br>
    $numero1 = <?= $numero1 ?>;<br>
    $numero2 = <?= $numero2 ?>;<br>
    <br>
    Y para sumarlos e imprimirlos seria de esta forma:<br>
    <br>
    <code>echo 'suma: '.($numero1+$numero2);</code><br>
    Esta suma da como resultado lo siguiente:<br>
</p>
<p><strong>Suma: <?= $numero1 + $numero2 ?></strong></p>

<h3>Resta</h3>
<p>
    Ahora para la resta seria de este modo:<br>
    <br>
    <code>echo 'resta: '.($numero1-$numero2);</code><br>
    Y daria lo siguiente:<br>
</p>
<p><strong>Resta: <?= $numero1 - $numero2 ?></strong></p>

<h3>Multiplicacion</h3>
<p>
    Ahora para la multiplicacion seria de este modo:<br>
    <br>
    <code>echo 'multiplicacion: '.($numero1*$numero2);</code><br>
    Y daria lo siguiente:<br>
</p>
<p><strong>Multiplicación: <?= $numero1 * $numero2 ?></strong></p>

<h3>Division</h3>
<p>
    Ahora para la Division seria de este modo:<br>
    <br>
    <code>echo 'Division: '.($numero1/$numero2);</code><br>
    Y daria lo siguiente:<br>
</p>
<p><strong>División: <?= $numero1 / $numero2 ?></strong></p>

<h3>Modulo/Resto</h3>
<p>
    Ahora para sacar el modulo o resto es de este modo:<br>
    <br>
    <code>echo 'Modulo: '.($numero1%$numero2);</code><br>
    Y daria lo siguiente:<br>
</p>
<p><strong>Módulo: <?= $numero1 % $numero2 ?></strong></p>

<?php
//Operadores decremento e incremento.
$year1 = 2026;
$year2 = 2026;
?>

<h2>Operadores de incremento y decremento.</h2>
<h3>Operador ++(incremento)</h3>
<p>
    Si yo utilizo el operador <code>++</code> incrementa como se puede ver
    Tengo mi variable <code>$year1 = 2026;</code> y si le aplico el incremento quedaria:
    <code>++$year1;</code>
</p>
<p><strong> <?= ++$year1 ?></strong></p>

<h3>Operador --(decremento)</h3>
<p>
    Si yo utilizo el operador <code>--</code> decrementa como se puede ver
    Tengo mi variable <code>$year2 = 2026;</code> y si le aplico el decremento quedaria:
    <code>--$year2;</code>
</p>
<p><strong> <?= --$year2 ?></strong></p>

<?php
//Operadores Asignacion
$edad = 22;
?>

<h2>Operadores de asignacion.</h2>

<p>
    Si yo utilizo el operador de asigancion <code>+=</code> lo que hace es lo siguiente:
    <code>$edad = $edad + 5;</code> y con el asignador nos ahorramos escribir esta expresion.

</p>


<p><strong>Edad: <?= $edad ?></strong></p>
<p><strong>Edad: <?= var_dump($edad); ?></strong></p>
<p><strong>Edad: <?= $edad += 5 ?></strong></p>
<p><strong>Edad: <?= var_dump($edad); ?></strong></p>

