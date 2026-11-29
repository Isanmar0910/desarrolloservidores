<?php

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../models/Rutas.php';

class RutaController
{
    private \Twig\Environment $twig;

    public function __construct()
    {
        $loader = new \Twig\Loader\FilesystemLoader(__DIR__ . '/../views');
        $this->twig = new \Twig\Environment($loader);
    }

    public function consultarRutas(): void
    {
        $rutas = Ruta::consultarRutas();

        echo $this->twig->render('rutas.twig', ['rutas' => $rutas, 'dificultad' => '']);
    }

    public function filtroRutas(string $dificultad): void
    {
        $rutas = Ruta::filtroRutas($dificultad);

        echo $this->twig->render('rutas.twig', ['rutas' => $rutas, 'dificultad' => $dificultad]);
    }

    public function consultar(int $id): void
    {
        $ruta = Ruta::consultar($id);

        echo $this->twig->render('ruta.twig', ['ruta' => $ruta]);
    }
}