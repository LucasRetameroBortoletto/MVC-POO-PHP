<?php
declare(strict_types=1);

namespace App\controller;

use App\models\Tecnico;

class TecnicoController {

    private function e(string|int $valor): string {
        return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
    }

    public function index(): void {
        $tecnicoModel = new Tecnico();
        $tecnicos = $tecnicoModel->listarTodos();

        echo "<h2>Logitech Sistemas - Listagem de técnicos ativos</h2>";

        echo "<table border='1' cellpadding='6'>";
        echo "<tr><th>ID</th><th>Nome</th><th>Especialidade</th></tr>";
        foreach ($tecnicos as $tecnico) {
            echo "<tr>";
            echo "<td>" . $this->e($tecnico['id']) . "</td>";
            echo "<td><a href='/tecnico/perfil/" . $this->e($tecnico['id']) . "'>" . $this->e($tecnico['nome']) . "</a></td>";
            echo "<td>" . $this->e($tecnico['especialidade']) . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }

    public function exibirAtivos(): void {
        $tecnicoModel = new Tecnico();
        $lista = $tecnicoModel->listarAtivos();

        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode($lista, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }

    public function criar(): void {
        echo "<h2>Logitech Sistemas - Formulário de novo tecnico</h2>";
    }


    public function perfil(string $id = '0'): void {
        $tecnicoModel = new Tecnico();
        foreach ($tecnicoModel->listarAtivos() as $tecnico) {
            if ((string) $tecnico['id'] === $id) {
                echo "<h2>Logitech Sistemas - Perfil do técnico #" . $this->e($tecnico['id']) . "</h2>";
                echo "<p><strong>Nome:</strong> " . $this->e($tecnico['nome']) . "</p>";
                echo "<p><strong>Especialidade:</strong> " . $this->e($tecnico['especialidade']) . "</p>";
                echo "<p><a href='/tecnico'>Voltar para a listagem</a></p>";
                return;
            }
        }

        http_response_code(404);
        echo "<h1>Erro 404</h1><p>Técnico #" . $this->e($id) . " não encontrado.</p>";
    }

    public function excluir(string $id = '0'): void {
        $id = (int) $id;
        $tecnicoModel = new Tecnico();

        if ($tecnicoModel->buscarPorId($id) === null) {
            http_response_code(404);
            echo "<h1>Erro 404</h1><p>Técnico #" . $this->e($id) . " não encontrado.</p>";
            return;
        }

        if ($tecnicoModel->excluir($id)) {
            echo "<h2>Técnico #" . $this->e($id) . " excluído com sucesso!</h2>";
        } else {
            http_response_code(500);
            echo "<h2>Erro ao excluir o técnico #" . $this->e($id) . "</h2>";
        }

        echo "<p><a href='/tecnico'>Voltar para a listagem</a></p>";
    }

}
