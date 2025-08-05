<?php
require_once '../backend/Model/Paciente.php';
require_once '../backend/Model/Medico.php';

class Consultas
{
    private ?int $id;
    private string $data;
    private string $horas;
    private string $especialidade;
    private ?Paciente $paciente;
    private ?Medicos $medico;

    public function __construct(?int $id,$data,$horas,$especialidade,?Paciente $paciente,?Medicos $medico)
    {
        $this->id = $id;
        $this->data = $data;
        $this->horas = $horas;
        $this->especialidade = $especialidade;
        $this->paciente = $paciente;
         $this->medico = $medico;  
    }
      //Get
    public function getId(){
        return $this->id;
    }
      public function getData(){
        return $this->data;
    }
      public function getHoras(){
        return $this->horas;
    }
      public function getEspecialidade(){
        return $this->especialidade;
    }
      public function getPaciente():?Paciente{
        return $this->paciente;
    }
      public function getMedico():?Medicos{
        return $this->medico;
    }
      //Set
    public function setId(int $id){
     $this->id = $id;
    }
      public function setData(string $data){
    $this->data =$data;
    }
      public function setHoras(string $horas){
      $this->horas = $horas;
    }
      public function setEspecialidade(string $especialidade){
     $this->especialidade = $especialidade;
    }
      public function setPaciente( $paciente){
     $this->paciente= $paciente;
    }
      public function setMedico_id( $medico){
     $this->medico = $medico;
    }

}
