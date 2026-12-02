<?php 

class RobotFactory{

    public function crear(array $fila): Robot{
        $estado = EstadoRobot::tryFrom($fila['estado']);

        if ($estado === null) {
            throw new Exception("Estado de robot no válido");
        }else{
            $modelo = new Modelo((int)$fila["idModelo"], $fila["modelo_nombre"], $fila["modelo_fabricante"]);

            return new Robot($fila["codigo"], $fila["nombre"], $modelo, $estado, (int)$fila["idRobot"]);
        }
    }
}



?>