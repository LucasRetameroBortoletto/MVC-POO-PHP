<?php 
declare(strict_types=1);

namespace App\controller;

use App\models\Chamado;
use FilterIterator;

class ChamadoController {
    public function index(): void {
        echo "<h2>Logitech Sistemas - Listagem de chamados</h2>";
        echo "<p>Rota padrão adicionada com sucesso via Controller</p>";
    }

    public function criar(): void {
        echo "<h2>Logitech Sistemas - Formulário de novo chamado</h2>";
    }

    public function exibir(): void {
        $chamadoModel = new Chamado();
        $lista = $chamadoModel -> listarTodos();

        header('Content-Type: application;json;charset=UTF-8');
        echo json_encode($lista, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }

    public function filtrar(string $status): void {
        $chamadoModel = new Chamado();
        $filtro = $chamadoModel -> listarPorStatus($status);

        header('Content-Type: application;json;charset=UTF-8');
        echo json_encode($filtro, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }
}


?>