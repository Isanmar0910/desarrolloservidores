<?php

class RobotController
{
    private RobotRepository $repositorio;
    private \Twig\Environment $twig;

    public function __construct(\Twig\Environment $twig)
    {
        $this->twig = $twig;
        $this->repositorio = new RobotRepository();
    }

    public function listado(): void
    {
        $robots = $this->repositorio->obtenerTodos();

        echo $this->twig->render('listado.html.twig', [
            'robots' => $robots,
        ]);
    }

}