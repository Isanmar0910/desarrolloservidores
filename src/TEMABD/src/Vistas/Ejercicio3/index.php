<?php

require_once __DIR__ . '/controllers/RutaController.php';

$controlador = new RutaController();

$accion = $_GET['accion'] ?? 'listar';

if ($accion === 'filtrar') {
    $controlador->filtroRutas($_GET['dificultad'] ?? '');
} elseif ($accion === 'ver') {
    $controlador->consultar((int) ($_GET['id'] ?? 0));
} else {
    $controlador->consultarRutas();
}