<?php
declare(strict_types=1);

namespace App\controller;

use App\core\View;

abstract class BaseController
{
    protected function render(string $view, array $dados = []): void
    {
        View::render($view, $dados);
    }

    protected function redirect(string $url): void
    {
        header("Location: {$url}");
        exit;
    }

    protected function jsonResponse(array $dados, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode($dados, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        exit;
    }
}
