<?php
session_start();

// Ajusta los nombres de los archivos a los que tengas tú
require_once 'Clases/Database.php';
require_once 'Clases/Usuario.php';
require_once 'Clases/Credencial.php';

$error = '';

// Cerrar sesión
if (isset($_GET['salir'])) {
    session_destroy();
    header('Location: index.php');
    exit;
}

// Login (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $contrasena = $_POST['contrasena'] ?? '';

    if ($login === '' || $contrasena === '') {
        $error = 'Rellena el login y la contraseña.';
    } else {
        try {
            $usuario = Usuario::autenticar($login, $contrasena);

            if ($usuario !== null) {
                session_regenerate_id(true);
                $_SESSION['idUsuario'] = $usuario->idUsuario;
                $_SESSION['nombre'] = $usuario->nombre;
            } else {
                $error = 'Login o contraseña incorrectos.';
            }
        } catch (Exception $e) {
            $error = 'Error: ' . $e->getMessage(); // solo para probar
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>GhostKey - Prueba</title>
</head>
<body>
<h1>GhostKey</h1>

<?php if ($error !== ''): ?>
    <p style="color:red;"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<?php if (!isset($_SESSION['idUsuario'])): ?>

    <form method="post" action="index.php">
        <p>
            <label>Login:
                <input type="text" name="login">
            </label>
        </p>
        <p>
            <label>Contraseña:
                <input type="password" name="contrasena">
            </label>
        </p>
        <button type="submit">Entrar</button>
    </form>

<?php else: ?>

    <?php
    $idUsuario = $_SESSION['idUsuario'];
    $numCred = 3; // credenciales por página

    try {
        $total = Credencial::obtenerTotal($idUsuario);
        $todas = Credencial::obtenerTodas($idUsuario);

        $totalPaginas = max(1, (int) ceil($total / $numCred));

        $pagina = filter_input(INPUT_GET, 'pagina', FILTER_VALIDATE_INT);
        if ($pagina === false || $pagina === null || $pagina < 1) {
            $pagina = 1;
        }
        if ($pagina > $totalPaginas) {
            $pagina = $totalPaginas;
        }

        $credenciales = Credencial::obtenerPagina($idUsuario, $pagina, $numCred);
    } catch (Exception $e) {
        echo '<p style="color:red;">Error: ' . htmlspecialchars($e->getMessage()) . '</p>';
        $total = 0;
        $todas = [];
        $totalPaginas = 1;
        $pagina = 1;
        $credenciales = [];
    }
    ?>

    <p>
        Hola, <?= htmlspecialchars($_SESSION['nombre']) ?> |
        <a href="index.php?salir=1">Salir</a>
    </p>

    <p>Total de credenciales (obtenerTotal): <?= $total ?></p>
    <p>Credenciales devueltas por obtenerTodas: <?= count($todas) ?></p>

    <h2>Página <?= $pagina ?> de <?= $totalPaginas ?> (obtenerPagina)</h2>

    <table border="1" cellpadding="5">
        <tr>
            <th>ID</th>
            <th>Servicio</th>
            <th>URL</th>
            <th>Login</th>
            <th>Clave</th>
        </tr>
        <?php foreach ($credenciales as $c): ?>
            <tr>
                <td><?= $c->idCredencial ?></td>
                <td><?= htmlspecialchars($c->servicio) ?></td>
                <td><?= htmlspecialchars($c->url) ?></td>
                <td><?= htmlspecialchars($c->login) ?></td>
                <td><?= htmlspecialchars($c->clave) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <p>
        <?php if ($pagina > 1): ?>
            <a href="index.php?pagina=<?= $pagina - 1 ?>">Anterior</a>
        <?php endif; ?>

        <?php if ($pagina < $totalPaginas): ?>
            <a href="index.php?pagina=<?= $pagina + 1 ?>">Siguiente</a>
        <?php endif; ?>
    </p>

<?php endif; ?>
</body>
</html>