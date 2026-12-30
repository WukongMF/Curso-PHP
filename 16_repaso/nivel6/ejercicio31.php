<?php
/*
EJERCICIO 31 — Carrito de compras (Nivel 6: sesiones y cookies)

Enunciado:
    Lista de 5 productos con precio. Botón "añadir" (por GET) que guarde en
    $_SESSION['carrito'] las cantidades. Mostrar el carrito con subtotales,
    total, y botones para quitar un producto y vaciarlo.

Para qué sirve:
    Es el corazón de cualquier tienda en línea: el carrito vive en la sesión
    mientras navegas, y se calcula el total a partir del catálogo.

Pruébalo:
    localhost/PHP/PHP_ahora_si/16_repaso/nivel6/ejercicio31.php
    2 leches + 1 mantequilla -> 44 + 30 = 74. Quitar / Vaciar.
    ?accion=agregar&id=99 -> se ignora.  F5 después de añadir -> no repite.

Lo que aprendí:
    - Orden del archivo: leer el carrito -> agregar/quitar/vaciar -> guardar en
      la sesión -> redirigir -> dibujar. Las acciones van ARRIBA, nunca dentro
      del foreach que dibuja (la sesión ya se guardó).
    - Links con dos datos: ?accion=agregar&id=3  (& separa; llegan en $_GET).
    - Carrito = id => cantidad. Mismo contador del 22:
          if (!isset($carrito[$id])) { $carrito[$id] = 0; }   <- solo la 1a vez
          $carrito[$id] += 1;                                 <- en CADA clic (fuera del if)
    - $carrito es la cajonera, $carrito[$id] el cajón: array + número = TypeError.
    - Array vacío = []. Con 0 el foreach truena; [0] NO está vacío: es [0 => 0].
    - isset() solo acepta variables separadas por comas; el && va FUERA.
      isset(...) == 'agregar' compara true con 'agregar' (y da true: trampa).
      = guarda, == pregunta.
    - foreach ($carrito as $id => $cantidad): $id = CUÁL (para buscar en el
      catálogo), $cantidad = CUÁNTOS (para multiplicar).
    - Doble corchete: $productos_lacteos[$id]['precio'] -> primero cuál producto,
      luego qué dato.
    - Subtotal = precio * cantidad; $total += $subtotal (la alcancía: izquierda
      se queda, derecha es lo que echas en cada vuelta).
    - unset($carrito[$id]) borra un cajón; $carrito = [] vacía todo.
    - Lista blanca: isset($productos_lacteos[$_GET['id']]) en el if de agregar.
      Solo entran ids del catálogo (99, abc, -1 se ignoran). No hace falta match.
    - F5 repetía la acción porque la URL se quedaba con ?accion=...
      Después de GUARDAR: if (isset($_GET['accion'])) { header(misma página); exit; }
      Antes de guardar, el exit corta y nada se guarda.
    - Tablas: <td> siempre dentro de <tr>; cada fila suma las mismas columnas;
      colspan='5' ocupa 5 columnas; <th> sale en negritas y centrado.
    - echo con comillas dobles: las variables se ponen directas y el href
      usa comillas simples para no chocar.
*/
session_start();
$productos_lacteos = [
    ['nombre' => 'leche entera', 'precio' => 22],
    ['nombre' => 'yogurth griego', 'precio' => 105],
    ['nombre' => 'crema batida', 'precio' => 123],
    ['nombre' => 'mantequilla sin sal', 'precio' => 30],
    ['nombre' => 'flan', 'precio' => 30],
];
$carrito = $_SESSION['carrito'] ?? [];
if (isset($_GET['accion'], $_GET['id']) && $_GET['accion'] == 'agregar' && isset($productos_lacteos[$_GET['id']])) {
    $id = $_GET['id'];
    if(!isset($carrito[$id])){
        $carrito[$id] = 0;
    }
    $carrito[$id]+= 1;
    
}

if (isset($_GET['accion'], $_GET['id']) && $_GET['accion'] == 'quitar') {
    $id = $_GET['id'];
    unset($carrito[$id]);
}

if (isset($_GET['accion']) && $_GET['accion'] == 'vaciar') {
    $carrito = [];
}


$_SESSION['carrito'] = $carrito;

if(isset($_GET['accion'])){
    header('Location: ejercicio31.php');
    exit;
}

echo '<table border="1">';
echo '<tr><th>Producto</th><th>Precio</th><th>Añadir Productos</th></tr>';
foreach ($productos_lacteos as $id => $producto) {
    $nombre = $producto['nombre'];
    $precio = $producto['precio'];
    echo "<tr><td>$nombre</td><td>$precio</td><td><a href='?accion=agregar&id=$id'>Añadir</a></td></tr>";
}
echo '</table>';

$total = 0;
echo '<table border="1">';
echo '<tr><th>Producto</th><th>Cantidad</th><th>Precio</th><th>Subtotal</th><th>Quitar productos</th></tr>';


    
foreach ($carrito  as $id => $cantidad) {
    $nombre = $productos_lacteos[$id]['nombre'];
    $precio = $productos_lacteos[$id]['precio'];
    $subtotal = $precio * $cantidad;
    $total += $subtotal;

    echo "<tr><td>$nombre</td><td>$cantidad</td><td>$precio</td><td>$subtotal</td><td><a href='?accion=quitar&id=$id'>Quitar</a></td></tr>";
}
echo "<tr><td colspan='4'>Total</td><td>$total</td></tr>";
echo "<tr><th colspan='5'><a href='?accion=vaciar'>Vaciar carrito</a></th></tr>";
echo '</table>';


//echo '<pre>';
//print_r($carrito);
//echo '</pre>';


?>