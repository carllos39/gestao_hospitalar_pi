<?php
require_once '../backend/Model/Paciente.php';
class Endereco
{
    private ?int $id;
    private string $logradouro;
    private string $bairro;
    private string $cidade;
    private string $estado;
    private ? Paciente  $paciente;


    public function __construct(?int $id, $logradouro, $bairro, $cidade, $estado, ? Paciente $paciente)
    {
        $this->id =  $id;
        $this->logradouro = $logradouro;
        $this->bairro =  $bairro;
        $this->cidade = $cidade;
        $this->estado =  $estado;
        $this->paciente = $paciente;
    }

    public function getId(){
        return $this-> id;
    }
        public function getLogradouro(){
        return $this-> logradouro;
    }
        public function getBairro(){
        return $this-> bairro;
    }
        public function getCidade(){
        return $this-> cidade;
        }
            public function getEstado(){
        return $this-> estado;
    }
    
        public function getPaciente(): ?Paciente{
        return $this->paciente;
    }
    //SET
    public function setId(int $id){
        $this->id= $id;
    }
      public function setLogradouro(string $logradouro){
        $this->id= $logradouro;
    }
      public function setBairro(string $bairro){
        $this->id= $bairro;
    }
      public function setCidade(string $cidade){
        $this->id= $cidade;
    }
      public function setEstado(string $estado){
        $this->id= $estado;
    }
      public function setPaciente( $paciente){
        $this->id= $paciente;
    }

}
