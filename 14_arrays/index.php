<?php
/*

ARRAYS
Es una coleccion de datos/valores, bajo un nombre unico y para acceder a esos valores podemos usar un indice numerico o alfanumerico.
*/

$personaje = "Batman";
$personajes = array('bATMAN', 'SPIDERMAN', 'GOKU');/*declarar explicitamente que se trata de un array*/

var_dump($personajes[2]);

$cantantes = ['CYCLO', 'ZARCORT', 'IKERPLAN', 'PITER'];/*Se puede usar el corchete directamente[], para definir un array y 
no hcaerlo explicitamente, y para ver el tipo de dato, como siempre, se usa var_dump*/
var_dump($cantantes);


/*ejercicio:

saca el personaje de batman e imprimelo en pantalla. Igualmente con cantantes imprime Ikerplan sin su tipo de dato

*/

echo $personajes[0];
echo "<br>";
echo $cantantes[2];

//Recorrer un array con bucle for
echo"<h1> Listado de cosas que le guystan a mi amor </h1>";
$cosas_que_le_gustan_a_mi_amor = ['Rapunzel','undertale', 'cadaver de la novia', 'vestirse comoda', 'pay de queso', 'dormir','escuchar musica', 'leer'];
echo "<ul>";
for($i = 0;  $i < count($cosas_que_le_gustan_a_mi_amor); $i++){
    echo "<li>".$cosas_que_le_gustan_a_mi_amor[$i]."</li>";
}

echo "</ul>";

//recorrer con for each
//Es para recorrer especialmente arrays
echo"<h1> Listado de cosas que le gustan a mi amor con foreach </h1>";
echo "<ul>";
foreach($cosas_que_le_gustan_a_mi_amor as $gusto) {
    echo  "<li>".$gusto."</li>";
}

echo "</ul>";

//Arrays asociativos, vendrian siendo como un diccionario en python
$Nombres = [
    'Nombre' => 'Fernando',
    'Apellidos' => 'Morales Flores',
    'Universiad' => 'SABES',
    'Maestria' => 'CIATAQRO',
    ];

    var_dump($Nombres['Apellidos']);
    echo $Nombres['Apellidos'];
    echo "<br>";


//Arrays multidimensionales
//Un array que tiene muchos arrays dentro


$contactos = [
    [
        'nombre' => 'Antonio',
        'email' => 'antonio@gmail', 
    ],
    [
        'nombre' => 'Josue',
        'email' => 'josue@gmail', 
    ],
    [
       'nombre' => 'Arely',
        'email' => 'arely@gmail',  
    ]
];

echo $contactos[1]['nombre'];

//Fu

?>
