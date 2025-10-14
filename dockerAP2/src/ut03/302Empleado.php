<?php

class Empleado  {
    private string $nombre;
    private string $apellido;
    private int $sueldo;

    public function setNombre(string $nombre){
        $this->nombre = $nombre;
    }

    public function setApellido(string $apellido){
        $this->apellido = $apellido;
    }

    public function setSueldo(string $sueldo){
        $this->sueldo = $sueldo;
    }

    public function getNombre(){
        return $this->nombre;
    }

    public function getApellido(){
        return $this->apellido;
    }

    public function getSueldo(){
        return $this->sueldo;
    }

    public function getNombreCompleto() : string{
        return $this->nombre." ".$this->apellido.PHP_EOL 
    }

    public function debePagarImpuestos() : bool{
       
            return $this->sueldo > 3333;
        
    }

}

?>