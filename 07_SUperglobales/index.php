<h1>Variables Superglobales</h1>

<h2>$_SERVER - Información del servidor</h2>

<h3>Dirección IP del servidor</h3>
<p><strong>$_SERVER['SERVER_ADDR']: <?= $_SERVER['SERVER_ADDR'] ?></strong></p>

<h3>Nombre del servidor</h3>
<p><strong>$_SERVER['SERVER_NAME']: <?= $_SERVER['SERVER_NAME'] ?></strong></p>

<h3>Navegador del usuario</h3>
<p><strong>$_SERVER['HTTP_USER_AGENT']: <?= $_SERVER['HTTP_USER_AGENT'] ?></strong></p>

<h3>Método HTTP</h3>
<p><strong>$_SERVER['REQUEST_METHOD']: <?= $_SERVER['REQUEST_METHOD'] ?></strong></p>

<h3>Software</h3>
<p><strong>$_SERVER['SERVER_SOFTWARE']: <?= $_SERVER['SERVER_SOFTWARE'] ?></strong></p>

<h3>Software</h3>
<p><strong>$_SERVER['REMOTE_ADDR']: <?= $_SERVER['REMOTE_ADDR'] ?></strong></p>

<h3>Ver todo el array $_SERVER</h3>
<details>
    <summary>Click para ver todos los valores</summary>
    <pre><?php print_r($_SERVER); ?></pre>
</details>

