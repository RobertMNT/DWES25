<?php

class Empleado  {
    private [] $telefonos;
    private static $sueldoTope = 3333;


    public function setSueldo(string $sueldo){
        $this->sueldo = $sueldo;
    }

    public function setSueldoTope(int $tope){
        $this->sueldoTope = $tope;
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

    public function getSueldoTope(){
        return $this->sueldoTope;
    }

    public function getTelefonos(){
        return $this->telefonos;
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
       
            return $this->sueldo > getSueldoTope();
        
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

    public static function toHtml(Empleado $emp): string{
        echo getNombreCompleto() . getSueldo();
        echo "Telefonos: <br/>";
        echo "<ol>";
        foreach ($emp->tefefonos as $key) {
            echo "<li>" . $key . "</li><br/>";
        }
        echo "</ol>"
    }
}

?>