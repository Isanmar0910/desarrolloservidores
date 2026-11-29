<?php

require_once 'Discos.php'; 

echo "<h2>1. Listado inicial (obtenerTodos)</h2>";
$discos = Discos::obtenerTodos();
foreach ($discos as $d) {
    echo "ID: {$d->identificador} | {$d->artista} - {$d->titulo} ({$d->anio_publicacion}) - {$d->precio_adquisicion} €<br>";
}

echo "<h2>2. Insertar nuevo disco (guardar - INSERT)</h2>";
$nuevoDisco = new Discos();
$nuevoDisco->titulo = "Kind of Blue";
$nuevoDisco->artista = "Miles Davis";
$nuevoDisco->anio_publicacion = 1959;
$nuevoDisco->precio_adquisicion = 28.50;

if ($nuevoDisco->guardar()) {
    echo "Disco insertado correctamente con ID: <strong>{$nuevoDisco->identificador}</strong><br>";
} else {
    echo "Error al insertar el disco.<br>";
}

echo "<h2>3. Buscar y actualizar (buscar + guardar - UPDATE)</h2>";
$discoBuscado = Discos::buscar($nuevoDisco->identificador);

if ($discoBuscado) {
    echo "Encontrado: {$discoBuscado->titulo} (Precio actual: {$discoBuscado->precio_adquisicion} €)<br>";
    
    $discoBuscado->precio_adquisicion = 34.95;
    if ($discoBuscado->guardar()) {
        echo "Precio actualizado a: <strong>{$discoBuscado->precio_adquisicion} €</strong><br>";
    }
} else {
    echo "No se encontró el disco.<br>";
}

echo "<h2>4. Eliminar el disco de prueba (eliminar - DELETE)</h2>";
if ($discoBuscado && $discoBuscado->eliminar()) {
    echo "Disco con ID {$discoBuscado->identificador} eliminado correctamente.<br>";
} else {
    echo "Error al eliminar el disco.<br>";
}

echo "<h2>5. Comprobación tras eliminar (buscar)</h2>";
$comprobacion = Discos::buscar($nuevoDisco->identificador);
echo $comprobacion === null 
    ? "Verificado: el disco ya no existe en la base de datos." 
    : "El disco sigue existiendo.";
