<?php
require_once 'Clases/Usuario.php';
require_once 'Clases/Credencial.php';
session_start();

$error = "";

if (isset($_SESSION["usuario"])) {
    header("Location: credenciales.php");
    exit;
}

if (!empty($_POST["usuario"]) && !empty($_POST["contraseña"])) {
    $login = Usuario::autenticar($_POST["usuario"], $_POST["contraseña"]);
    
    if ($login == null) {
        $error = "El usuario o la contraseña no son correctos";
    } else {
        $_SESSION["usuario"] = $login;
        header("Location: credenciales.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div>
        <h2>Iniciar Sesión</h2>
        <p>Accede a tu caja fuerte personal</p>
        <div><p><?= $error ?></p></div>
        <form action="index.php" method="post">
            <label for="usuario">Usuario</label><br>
            <input type="text" name="usuario" id="usuario" placeholder="Introduce tu usuario"><br>
            <label for="contraseña">contraseña</label><br>
            <input type="password" name="contraseña" id="contraseña" placeholder="Introduce tu contraseña"><br>
            <button>Acceder</button>
        </form>
    </div>
</body>
</html>
