<?php
require_once '../backend/Model/Paciente.php';
class Convenio
{
    private ?int $id;
    private string $empresa;
    private string $cnpj;
    private string $telefone;
    private string $email;
    private ?Paciente $paciente;


    public function __construct(?int $id, $empresa, $cnpj, $telefone, $email,?Paciente $paciente)
    {
        $this->id = $id;
        $this->empresa = $empresa;
        $this->cnpj = $cnpj;
        $this->telefone = $telefone;
        $this->email = $email;
        $this->paciente= $paciente;
    }
    //GET
    public function getId(){
     return $this->id;
    }
        public function getEmpresa(){
          return $this->empresa;
    }
        public function getCnpj(){
          return $this->cnpj;
    }
        public function getTelefone(){
         return $this->telefone; 
    }
          public function getEmail(){
          return $this->email;
    }
          public function getPaciente():?Paciente{
          return $this->paciente;
    }
    //SET
        public function setId(int $id){
      $this->id = $id;
    }
        public function setEmpresa(string $empresa){
           $this->empresa =$empresa;
    }
        public function setCnpj(string $cnpj){
          $this->cnpj = $cnpj;
    }
        public function setTelefone(string $telefone){
          $this->telefone = $telefone; 
    }
        public function setEmail(string $email){
           $this->email = $email;
    }
          public function setPaciente( $paciente){
           $this->paciente = $paciente;
    }
}
