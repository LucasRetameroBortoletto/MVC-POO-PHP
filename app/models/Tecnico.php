<?php 

declare(strict_types=1);

namespace App\models;

use Config\Database;

use PDO;

class Tecnico extends BaseModel{

protected string $tabela = "tecnicos";

    public function listarAtivos(): array {
        $sql = "SELECT * FROM {$this->tabela} WHERE ativo = true";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }

    public function criar(string $nome, string $especialidade): bool {
        $sql = "INSERT INTO {$this->tabela} (nome, especialidade) VALUES (:nome, :especialidade)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':nome', $nome, PDO::PARAM_STR);
        $stmt->bindParam(':especialidade', $especialidade, PDO::PARAM_STR);

        return $stmt->execute();
    }

        public function listarTodos(): array {
        $sql = "SELECT * FROM {$this->tabela}";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }



}
?>