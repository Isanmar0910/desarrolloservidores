<?php

require_once "Database.php";

class Usuario
{

    public readonly int $idUsuario;
    public readonly string $nombre;
    public readonly string $login;
    private string $contrasena;

    public function __construct(string $nombre, string $login)
    {
        if (!isset($this->nombre)) {
            $this->nombre = $nombre;
        }
        if (!isset($this->login)) {
            $this->login = $login;
        }
    }

    public static function autenticar(string $login, string $pass): ?Usuario
    {
        $sentencia = Database::obtenerInstancia()->ejecutar("SELECT * FROM usuario WHERE login = :login", ['login' => $login]);

        $usuario = $sentencia->fetchObject('Usuario', ['', '']);

        if ($usuario !== false && password_verify($pass, $usuario->contrasena)) {
            return $usuario;
        }

        return null;
    }
    
    public function getNombre(): string
{
    return $this->nombre;
}

}
