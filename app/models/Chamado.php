<?php 


declare(strict_types=1);

namespace App\models;

use Config\Database;

use PDO;

class Chamado extends BaseModel{

protected string $tabela = 'chamados';

    public function listarTodos(): array {
        $sql = "SELECT c.id, c.titulo, c.descrição AS descricao, c.prioridade, c.status, c.criado_em, t.nome AS tecnico_nome
                FROM chamados AS c
                LEFT JOIN tecnicos t ON c.tecnico_id = t.id
                ORDER BY c.id DESC";
        $stmt = $this->pdo->query($sql);

        return $stmt->fetchAll();
    }

    public function buscarPorId(int $id): ?array {
        $sql = "SELECT id, titulo, descrição AS descricao, prioridade, status, criado_em, tecnico_id FROM chamados WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':id', $id , PDO::PARAM_INT);
        $stmt->execute();
        $resultado = $stmt->fetch();
        return $resultado ?: null;
    }

    public function criar(string $titulo, string $descricao, string $prioridade = 'Media') : bool{
        $sql = "INSERT INTO chamados (titulo, descrição, prioridade) VALUES (:titulo, :descricao, :prioridade)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':titulo', $titulo, PDO::PARAM_STR);
        $stmt->bindParam(':descricao', $descricao, PDO::PARAM_STR);
        $stmt->bindParam(':prioridade', $prioridade, PDO::PARAM_STR);

        return $stmt->execute();
    }


    public function atualizar(int $id ,string $titulo, string $descricao, string $prioridade, string $status) : bool{
    $sql = "UPDATE chamados SET 
    titulo = :titulo, 
    descrição = :descricao,
    prioridade = :prioridade,
    status = :status  
    WHERE id = :id";
    $stmt = $this->pdo->prepare($sql);
    $stmt->bindParam(':id', $id , PDO::PARAM_INT);
    $stmt->bindParam(':titulo', $titulo, PDO::PARAM_STR);
    $stmt->bindParam(':descricao',$descricao , PDO::PARAM_STR);
    $stmt->bindParam(':prioridade',$prioridade , PDO::PARAM_STR);
    $stmt->bindParam(':status', $status , PDO::PARAM_STR);

        return $stmt -> execute();
    }

    public function excluir (int $id) : bool {
        $sql = "DELETE FROM chamados WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt -> bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function listarPorStatus(string $status): array {
        $sql = "SELECT c.id, c.titulo, c.descrição AS descricao, c.prioridade, c.status, c.criado_em, t.nome AS tecnico_nome
                FROM chamados AS c
                LEFT JOIN tecnicos t ON c.tecnico_id = t.id
                WHERE c.status = :status
                ORDER BY c.id DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':status', $status, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetchAll();
    }

}



?>