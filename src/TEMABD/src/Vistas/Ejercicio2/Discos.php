<?php

require_once 'conexion.php';

class Discos
{
    public ?int $identificador = null;
    public string $titulo;
    public string $artista;
    public ?int $anio_publicacion = null;
    public ?float $precio_adquisicion = null;

    public static function obtenerTodos(): array
    {
        $pdo = (new Conexion())->conectar();

        $sentencia = $pdo->query("SELECT * FROM disco ORDER BY artista, titulo DESC");

        return $sentencia->fetchAll(\PDO::FETCH_CLASS, self::class);
    }

    public static function buscar(int $id): ?Discos
    {
        $pdo = (new Conexion())->conectar();

        $sentencia = $pdo->prepare("SELECT * FROM disco WHERE identificador = :id;");
        $sentencia->bindParam(":id", $id, \PDO::PARAM_INT);
        $sentencia->execute();

        $resultado = $sentencia->fetchObject(self::class);

        return $resultado ?: null;
    }

    public function guardar(): bool
    {
        $pdo = (new Conexion())->conectar();

        if ($this->identificador === null) {
            $sql = "INSERT INTO disco (titulo, artista, anio_publicacion, precio_adquisicion) 
                    VALUES (:titulo, :artista, :anio, :precio)";

            $stmt = $pdo->prepare($sql);

            $resultado = $stmt->execute([
                ':titulo' => $this->titulo,
                ':artista' => $this->artista,
                ':anio' => $this->anio_publicacion,
                ':precio' => $this->precio_adquisicion
            ]);

            if ($resultado) {
                $this->identificador = (int)$pdo->lastInsertId();
            }

            return $resultado;
        } else {
            $sql = "UPDATE disco 
                    SET titulo = :titulo, artista = :artista, 
                        anio_publicacion = :anio, precio_adquisicion = :precio 
                    WHERE identificador = :id";

            $stmt = $pdo->prepare($sql);

            return $stmt->execute([
                ':titulo' => $this->titulo,
                ':artista' => $this->artista,
                ':anio' => $this->anio_publicacion,
                ':precio' => $this->precio_adquisicion,
                ':id' => $this->identificador
            ]);
        }
    }

    public function eliminar(): bool
    {
        if ($this->identificador === null) {
            return false;
        }

        $pdo = (new Conexion())->conectar();
        $stmt = $pdo->prepare("DELETE FROM disco WHERE identificador = :id");
        return $stmt->execute([':id' => $this->identificador]);
    }
}
