<?php 

declare(strict_types=1);

namespace App\models;

use Config\Database;

use PDO;

class Tecnico {

    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConexao();
    }

    public function listarAtivos(): array {
        $sql = "SELECT * FROM tecnicos WHERE ativo = true";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }

    public function criar(string $nome, string $especialidade): bool {
        $sql = "INSERT INTO tecnicos (nome, especialidade) VALUES (:nome, :especialidade)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':nome', $nome, PDO::PARAM_STR);
        $stmt->bindParam(':especialidade', $especialidade, PDO::PARAM_STR);

        return $stmt->execute();
    }


}
?>