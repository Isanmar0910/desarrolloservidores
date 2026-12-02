<?php
require_once 'Clases/Usuario.php';
require_once 'Clases/Credencial.php';
require_once 'Clases/Database.php';
session_start();

if (!empty($_POST["cerrar"])) {
    $_SESSION = [];
    session_destroy();
    header("Location: index.php");
    exit;
}

if (!isset($_SESSION["usuario"])) {
    header("Location: index.php");
    exit;
}


$idUsuario = $_SESSION["usuario"]->idUsuario;
$porPagina = 5;

$total = Credencial::obtenerTotal($idUsuario);
$totalPaginas = max(1, (int) ceil($total / $porPagina));

$pagina = isset($_GET["pagina"]) ? (int) $_GET["pagina"] : 1;

if ($pagina < 1) {
    $pagina = 1;
}
if ($pagina > $totalPaginas) {
    $pagina = $totalPaginas;
}

$credenciales = Credencial::obtenerPagina($idUsuario, $pagina, $porPagina);


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <header>
        <h3>GhostKey</h3>
        <p>Hola,<?= $_SESSION["usuario"]->getNombre(); ?></p>
        <form action="credenciales.php" method="post"><button id="cerrar" name="cerrar" value="1">Cerrar Sesion</button></form>
    </header>
    <h2>Mi caja fuerte</h2>
    <table>
        <thead>
            <tr>
                <th>Servicio</th>
                <th>URL</th>
                <th>Login</th>
                <th>Clave</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($credenciales): ?>
                <?php foreach ($credenciales as $c): ?>
                    <tr>
                        <td><?= htmlspecialchars($c->servicio) ?></td>
                        <td><?= htmlspecialchars($c->url) ?></td>
                        <td><?= htmlspecialchars($c->login) ?></td>
                        <td><?= htmlspecialchars($c->clave) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4">No tienes credenciales almacenadas</p>
                    </td>
                </tr>
            <?php endif; ?>

        </tbody>
    </table>
    <nav>
        <?php if ($pagina > 1): ?>
            <a href="credenciales.php?pagina=<?= $pagina - 1 ?>">Anterior</a>
        <?php endif; ?>

        <span>Página <?= $pagina ?> de <?= $totalPaginas ?></span>

        <?php if ($pagina < $totalPaginas): ?>
            <a href="credenciales.php?pagina=<?= $pagina + 1 ?>">Siguiente</a>
        <?php endif; ?>
    </nav>
    <footer>
        <p>Consultas realizadas <?= Database::obtenerInstancia()->consultas ?></p>
    </footer>        
</body>


</html>