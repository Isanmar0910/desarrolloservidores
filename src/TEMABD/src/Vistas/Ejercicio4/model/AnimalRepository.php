<?php


class AnimalRepository
{

    private \PDO $pdo;

    public function __construct()
    {
        $pdo = Database::obtenerInstancia()->conectar();
    }


    public function consultarAnimales(): array
    {
        $sql = $this->pdo->query("SELECT * FROM Animal");
        $filas = $sql->fetchAll(\PDO::FETCH_ASSOC);

        $factory = new AnimalFactory();
        $animales = [];

        foreach ($filas as $fila) {
            $animales[] = $factory->crear($fila);
        }

        return $animales;
    }

    public function registrarAnimal(Animal $animal): bool
    {
        $sql = "INSERT INTO Animal (nombre, especie, raza, edad, fecha_ingreso, estado) 
            VALUES (:nombre, :especie, :raza, :edad, :fecha_ingreso, :estado)";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':nombre'        => $animal->getNombre(),
            ':especie'       => $animal->getEspecie(),
            ':raza'          => $animal->getRaza(),
            ':edad'          => $animal->getEdad(),
            ':fecha_ingreso' => $animal->getFechaIngreso(),
            ':estado'        => $animal->getEstado()->value
        ]);
    }

    public function cambiarEstado(Animal $animal): bool
    {
        if ($animal->getEstado() === AnimalEstado::Disponible) {
            $sql = $this->pdo->prepare("UPDATE Animal SET estado = :estado WHERE identificador = :id");
            $sql->bindValue(":estado", AnimalEstado::EnAcogida->value, \PDO::PARAM_STR);
            $sql->bindValue(":id", $animal->getIdAnimal(), \PDO::PARAM_INT);
            return $sql->execute();
        } else {
            return false;
        }
    }

    public function solicitud(Solicitud $solicitud): bool
    {
        $sql = $this->pdo->prepare("INSERT INTO Solicitud (animal_id, adoptante_id, fecha, estado) 
                                VALUES (:idAnimal, :idAdoptante, :fecha, :estado)");

        return $sql->execute([
            ':idAnimal'    => $solicitud->getAnimalId(),
            ':idAdoptante' => $solicitud->getAdoptanteId(),
            ':fecha'       => $solicitud->getFecha(),
            ':estado'      => $solicitud->getEstado()->value
        ]);
    }
}
