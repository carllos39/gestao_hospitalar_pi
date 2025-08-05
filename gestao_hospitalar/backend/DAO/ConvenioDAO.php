<?php 
require_once '../backend/Model/Convenio.php';
require_once '../backend/Model/Paciente.php';
require_once '../Conexao.php';

class ConvenioDAO{
    private $bd;

    public function __construct()
    {
        $this->bd = Conexao::getInstance();
    }

public function getAll(){
    $sql="SELECT convenio.*,pacientes.id AS paciente_id,
                            pacientes.nome AS paciente_nome,
                            pacientes.sobrenome AS paciente_sobrenome,
                            pacientes.data_nascimento AS paciente_data_nascimento,
                            pacientes.sexo AS paciente_sexo,
                            pacientes.data_cadastro AS paciente_data_cadastro
     FROM convenio JOIN pacientes on convenio.paciente_id=pacientes.id";
  $convenios=[];
    $stmt = $this->bd->query($sql);
    while($row=$stmt->fetch(PDO::FETCH_ASSOC)){
        $paciente=new Paciente($row['paciente_id'],
                               $row['paciente_nome'],
                               $row['paciente_sobrenome'],
                               $row['paciente_data_nascimento'],
                               $row['paciente_sexo'],
                                $row['paciente_data_cadastro']
    );
    $convenios[] =new Convenio($row['id'],
                               $row['empresa'],
                               $row['cnpj'],
                               $row['telefone'],
                               $row['email'],
                               $paciente
    );
    }
    return $convenios;
}
public function getById($id):? Convenio{
    $sql="SELECT * FROM convenio WHERE id=:id";
    $stmt = $this->bd->prepare($sql);
    $stmt->execute([':id'=>$id]);
    $row=$stmt->fetch(PDO::FETCH_ASSOC);
    return $row ?new Convenio($row['id'],
                               $row['empresa'],
                               $row['cnpj'],
                               $row['telefone'],
                               $row['email'],
                               $row['paciente_id']
    ):null;
    }
    public function create(Convenio $convenio){
        $sql="INSERT INTO convenio(empresa,cnpj,telefone,email,paciente_id) VALUES(:empresa,:cnpj,:telefone,:email,:paciente_id)";
        $stmt = $this->bd->prepare($sql);
        $pacienteId = $convenio->getPaciente() ? $convenio->getPaciente()->getId():null;
        $stmt->execute([
            ':empresa'=>$convenio->getEmpresa(),
            ':cnpj'=>$convenio->getCnpj(),
            ':telefone'=>$convenio->getTelefone(),
            ':email'=>$convenio->getEmail(),
            ':paciente_id'=>$pacienteId
    ]);
    }
        public function update(Convenio $convenio){
        $sql="UPDATE convenio SET empresa=:empresa,cnpj=:cnpj,telefone=:telefone,email=:email,paciente_id= :paciente_id WHERE id =:id";
        $stmt = $this->bd->prepare($sql);
        
        $pacienteId=$convenio->getPaciente()? $convenio->getPaciente()->getId():null;
        $stmt->execute([
             ':id'=>$convenio->getId(),
            ':empresa'=>$convenio->getEmpresa(),
            ':cnpj'=>$convenio->getCnpj(),
            ':telefone'=>$convenio->getTelefone(),
            ':email'=>$convenio->getEmail(),
            ':paciente_id'=> $pacienteId
    ]);
    }
         public function excluir( $id){
        $sql="DELETE FROM convenio  WHERE id =:id";
        $stmt = $this->bd->prepare($sql);
        $stmt->execute([
             ':id'=>$id ]);
    }

}


?>