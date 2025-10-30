<?php
class Fornecedor implements Crud
{ 

    private $pdo;
    public function __construct(){
        $conn = new Database();
        $this->pdo = $conn->getConnection();

    }
    public function create($dados) {
        //var_dump($dados);
        $nome = $dados['nome'];
        $endereco = $dados['endereco'];
        $cnpj = $dados['cnpj'];
        $sql = "INSERT INTO fornecedor (nome, endereco, cnpj) VALUES ('$nome','$endereco','$cnpj')";
        $exec = $this->pdo->query($sql);
    }

    public function read() {
        try{ 
            $sql = "SELECT * FROM fornecedor"; 
            $stmt = $this->pdo->query($sql);  
            return $stmt->fetchAll(PDO::FETCH_OBJ); 
            } catch (PDOException $e){ 
            die('Erro ao listar usuários :' .$e->getMessage()); 
            } 
    }

    public function update($dados){
    }

    public function delete($id){
        try {
            $sql = "DELETE FROM fornecedor WHERE id= $id";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute();
        } catch(PDOException $e) {
            $erro = [
                "success" => false,
                "code" => $e->getCode(),
                "message" => $e->getMessage()
            ];
            return $erro;
        }
    }
}