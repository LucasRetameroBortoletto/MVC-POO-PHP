<?php
declare(strict_types=1);

namespace App\controller;

class TecnicoController {
    // Dados de exemplo (depois virão de um Model)
    private function listarTecnicos(): array {
        return [
            ['id' => 1, 'nome' => 'narin1', 'email' => 'narin@narin1.com'],
            ['id' => 2, 'nome' => 'narin2', 'email' => 'narin@narin2.com'],
            ['id' => 3, 'nome' => 'narin3', 'email' => 'narin@narin3.com'],
        ];
    }

    private function e(string|int $valor): string {
        return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
    }

    public function index(): void {
        echo "<h2>Logitech Sistemas - Listagem de técnicos</h2>";

        echo "<table border='1' cellpadding='6'>";
        echo "<tr><th>ID</th><th>Nome</th><th>E-mail</th></tr>";
        foreach ($this->listarTecnicos() as $tecnico) {
            echo "<tr>";
            echo "<td>" . $this->e($tecnico['id']) . "</td>";
            echo "<td><a href='/tecnico/perfil/" . $this->e($tecnico['id']) . "'>" . $this->e($tecnico['nome']) . "</a></td>";
            echo "<td>" . $this->e($tecnico['email']) . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }

    public function perfil(string $id = '0'): void {
        foreach ($this->listarTecnicos() as $tecnico) {
            if ((string) $tecnico['id'] === $id) {
                echo "<h2>Logitech Sistemas - Perfil do técnico #" . $this->e($tecnico['id']) . "</h2>";
                echo "<p><strong>Nome:</strong> " . $this->e($tecnico['nome']) . "</p>";
                echo "<p><strong>E-mail:</strong> " . $this->e($tecnico['email']) . "</p>";
                echo "<p><a href='/tecnico'>Voltar para a listagem</a></p>";
                return;
            }
        }

        http_response_code(404);
        echo "<h1>Erro 404</h1><p>Técnico #" . $this->e($id) . " não encontrado.</p>";
    }
}
