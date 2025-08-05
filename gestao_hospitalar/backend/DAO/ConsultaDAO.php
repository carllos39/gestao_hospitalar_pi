<?php
require_once '../Conexao.php';
require_once '../backend/Model/Consulta.php';
require_once '../backend/Model/Paciente.php';
require_once '../backend/Model/Medico.php';

class ConsultaDAO
{
  private $bd;
  public function __construct()
  {
    $this->bd = Conexao::getInstance();
  }
  public function getAll()
  {
    $sql = "SELECT consultas.*,pacientes.id AS paciente_id, pacientes.nome AS paciente_nome, pacientes.sobrenome AS paciente_sobrenome, pacientes.data_nascimento AS paciente_data_nascimento, pacientes.sexo AS paciente_sexo, pacientes.data_cadastro AS paciente_data_cadastro, medico.id AS medico_id, medico.nome AS medico_nome, medico.especialidade AS medico_especialidade, medico.crm AS medico_crm FROM consultas JOIN pacientes ON consultas.paciente_id=pacientes.id JOIN medico ON consultas.medico_id = medico.id";
    $consultas = [];
    $stmt = $this->bd->query($sql);
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
      $paciente = new Paciente(
        $row['paciente_id'],
        $row['paciente_nome'],
        $row['paciente_sobrenome'],
        $row['paciente_data_nascimento'],
        $row['paciente_sexo'],
        $row['paciente_data_cadastro']

      );

      $medico = new Medicos(
        $row['medico_id'],
        $row['medico_nome'],
        $row['medico_especialidade'],
        $row['medico_crm']

      );
      $consultas[] = new Consultas(
        $row['id'],
        $row['data'],
        $row['horas'],
        $row['especialidade'],
        $paciente,
        $medico
      );
    }
    return $consultas;
  }
  public function getById($id): ?Consultas
  {
     $sql = "SELECT consultas.*,pacientes.id AS paciente_id, pacientes.nome AS paciente_nome, pacientes.sobrenome AS paciente_sobrenome, pacientes.data_nascimento AS paciente_data_nascimento, pacientes.sexo AS paciente_sexo, pacientes.data_cadastro AS paciente_data_cadastro, medico.id AS medico_id, medico.nome AS medico_nome, medico.especialidade AS medico_especialidade, medico.crm AS medico_crm FROM consultas 
     JOIN pacientes ON consultas.paciente_id = pacientes.id 
       JOIN medico ON consultas.medico_id = medico.id WHERE consultas.id=:id  ";
    $stmt = $this->bd->prepare($sql);

    $stmt->execute([':id' => $id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

        $paciente = new Paciente(
        $row['paciente_id'],
        $row['paciente_nome'],
        $row['paciente_sobrenome'],
        $row['paciente_data_nascimento'],
        $row['paciente_sexo'],
        $row['paciente_data_cadastro']

      );

      $medico = new Medicos(
        $row['medico_id'],
        $row['medico_nome'],
        $row['medico_especialidade'],
        $row['medico_crm']

      );
    return $row ? new Consultas(
      $row['id'],
      $row['data'],
      $row['horas'],
      $row['especialidade'],
      $paciente,
      $medico
    ) : null;
  }

  public function create(Consultas $consultas)
  {
    $sql = "INSERT INTO consultas(data,horas,especialidade,paciente_id,medico_id) 
        VALUES(:data,:horas,:especialidade,:paciente_id,:medico_id)";
    $stmt = $this->bd->prepare($sql);
    $pacienteId = $consultas->getPaciente() ? $consultas->getPaciente()->getId() : null;

    $medicoId = $consultas->getMedico() ? $consultas->getMedico()->getId() : null;

    $stmt->execute([
      ':data' => $consultas->getData(),
      ':horas' => $consultas->getHoras(),
      ':especialidade' => $consultas->getEspecialidade(),
      ':paciente_id' => $pacienteId,
      ':medico_id' => $medicoId
    ]);
  }
  public function update(Consultas $consultas)
  {
    $sql = "UPDATE consultas SET data=:data,horas=:horas,especialidade=:especialidade,paciente_id=:paciente_id,medico_id=:medico_id WHERE id=:id";
    $stmt = $this->bd->prepare($sql);

    $pacienteId = $consultas->getPaciente() ? $consultas->getPaciente()->getId() : null;

    $medicoId = $consultas->getMedico() ? $consultas->getMedico()->getId() : null;
    $stmt->execute([
      ':id' => $consultas->getId(),
      ':data' => $consultas->getData(),
      ':horas' => $consultas->getHoras(),
      ':especialidade' => $consultas->getEspecialidade(),
      ':paciente_id' => $pacienteId,
      ':medico_id' => $medicoId
    ]);
  }
  public function excluir($id)
  {
    $sql = "DELETE FROM consultas  WHERE id=:id";
    $stmt = $this->bd->prepare($sql);
    $stmt->execute([':id' => $id]);
  }

  public function formataData($data){
    $dataFormatada= date('d/m/Y',strtotime($data));
    return $dataFormatada;
  }
}
