<?php

class Empleado  {
    private string $nombre;
    private string $apellido;
    private int $sueldo;
    private [] $telefonos;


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

    public function __construct(
        string $nombre = "Desconocido",
        string $apellido = " - ",
        int $sueldo = 1000) {
        }

    public function getNombreCompleto() : string{
        return $this->nombre." ".$this->apellido.PHP_EOL 
    }

    public function debePagarImpuestos() : bool{
       
            return $this->sueldo > 3333;
        
    }

    public function anyadirTelefono(int $telefono) : void{
        $this->telefonos[] = $telefono
    }

    public function listarTelefonos(): string{
        return implode(", " , $this->telefonos)
    }

    public function vaciarTelefonos(): void{
        $this->telefonos = []
    }
}

?>