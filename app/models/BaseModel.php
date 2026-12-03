<?php 

declare(strict_types=1);

namespace App\models;

use Config\Database;

use PDO; 

use PDOException;


abstract class BaseModel {
    protected PDO $pdo; 

    protected string $tabela; 

    public function __construct()
    {
        $this->pdo = Database::getConexao();
    }

    public function buscarPorId(int $id): ?array {
        $sql = "SELECT * FROM {$this->tabela} WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':id', $id , PDO::PARAM_INT);
        $stmt->execute();
        $resultado = $stmt->fetch();
        return $resultado ?: null;
    }

    public function excluir(int $id) : bool {
        $sql = "DELETE FROM {$this->tabela} WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt -> bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

}


?>