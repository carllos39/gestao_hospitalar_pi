<?php
require_once '../Conexao.php';
require_once '../backend/Model/Endereco.php';
require_once '../backend/Model/Paciente.php';

class EnderecoDAO
{
  private $bd;

  public function __construct()
  {
    $this->bd = Conexao::getInstance();
  }


  public function getAll()
  {
    $sql = "SELECT endereco.*,pacientes.id AS paciente_id, pacientes.nome AS paciente_nome, pacientes.sobrenome AS paciente_sobrenome, pacientes.data_nascimento AS paciente_data_nascimento, pacientes.sexo AS paciente_sexo, pacientes.data_cadastro AS paciente_data_cadastro FROM endereco LEFT JOIN pacientes ON endereco.paciente_id = pacientes.id;
                             ";
    $enderecos = [];
    $stmt = $this->bd->query($sql);
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
      
      $pacientes =new Paciente($row['paciente_id'],
                                $row['paciente_nome'],
                                $row['paciente_sobrenome'],
                                $row['paciente_data_nascimento'],
                                $row['paciente_sexo'],
                                $row['paciente_data_cadastro']

          );                   
      $enderecos[] = new Endereco(
        $row['id'],
        $row['logradouro'],
        $row['bairro'],
        $row['cidade'],
        $row['estado'],
        $pacientes
      );
    }
    return $enderecos;
  }
  public function getById($id): ?Endereco
  {
    $sql = "SELECT endereco.*,pacientes.id AS paciente_id, pacientes.nome AS paciente_nome, pacientes.sobrenome AS paciente_sobrenome, pacientes.data_nascimento AS paciente_data_nascimento, pacientes.sexo AS paciente_sexo, pacientes.data_cadastro AS paciente_data_cadastro FROM endereco LEFT JOIN pacientes ON endereco.paciente_id = pacientes.id WHERE endereco.id =:id";
    $stmt = $this->bd->prepare($sql);
    $stmt->execute([':id' => $id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

          $pacientes =new Paciente($row['paciente_id'],
                                $row['paciente_nome'],
                                $row['paciente_sobrenome'],
                                $row['paciente_data_nascimento'],
                                $row['paciente_sexo'],
                                $row['paciente_data_cadastro']
  );
    return $row ? new Endereco(
      $row['id'],
      $row['logradouro'],
      $row['bairro'],
      $row['cidade'],
      $row['estado'],
      $pacientes
    ) : null;
  }
        public function create(Endereco $endereco){
        $sql="INSERT INTO endereco (logradouro,bairro,cidade,estado,paciente_id)VALUES(:logradouro,:bairro,:cidade,:estado,:paciente_id) ";
        $stmt=$this->bd->prepare($sql);
        $pacienteId = $endereco->getPaciente()?$endereco->getPaciente()->getId():null;
        $stmt->execute([':logradouro'=>$endereco->getLogradouro(),
                          ':bairro'=>$endereco->getBairro(), 
                          ':cidade'=>$endereco->getCidade(), 
                          ':estado'=>$endereco->getEstado(),  
                          ':paciente_id'=>$pacienteId
       ] );
    }
  public function update(Endereco $endereco)
  {
    $sql = "UPDATE endereco SET logradouro=:logradouro,bairro=:bairro,cidade=:cidade,estado=:estado,paciente_id=:paciente_id WHERE id=:id ";
    $stmt = $this->bd->prepare($sql);
   // $paciente_id =$endereco->getPaciente()->getId();
    $pacienteId = $endereco->getPaciente()?$endereco->getPaciente()->getId():null;
    $stmt->execute([
      ':id' => $endereco->getId(),
      ':logradouro' => $endereco->getLogradouro(),
      ':bairro' => $endereco->getBairro(),
      ':cidade' => $endereco->getCidade(),
      ':estado' => $endereco->getEstado(),
      ':paciente_id' => $pacienteId
    ]);
  }
  public function excluir($id)
  {
    $sql = "DELETE FROM endereco WHERE id=:id ";
    $stmt = $this->bd->prepare($sql);
    $stmt->execute([':id' => $id]);
  }
}
