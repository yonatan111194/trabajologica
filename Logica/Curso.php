<?php
class Curso{

private $nombre;
private $codigo;
private $CantCred;

public function getnombre(){
    return $this->nombre;
}

public function setnombre($nombre){
    $this->nombre = $nombre;    
}

public function getcodigo(){
    return $this->codigo;
}

public function setcodigo($codigo){
    $this->codigo = $codigo;
}

public function getCantCred(){
    return $this->CantCred;
}

public function setCantCred($CantCred){
    $this->CantCred = $CantCred;
}

public function AgregarCurso(){
    include_once "../Persistencia/CursoDB.php";
        $cursoDB = new CursoDB();
        $cursoDB->Agregar(
        $this->nombre,
        $this->codigo,
        $this->CantCred);   
    }
}
