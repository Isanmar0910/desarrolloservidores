<?php 

class AnimalFactory{
    
    public function crear(array $a): Animal
    {
        return new Animal($a['nombre'], $a['especie'], $a['raza'], (int) $a['edad'], 
        $a['fecha_ingreso'], AnimalEstado::from($a['estado']), $a['identificador'] ?? null);
    }

}



?>