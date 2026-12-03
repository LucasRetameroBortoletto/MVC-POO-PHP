<?php 
declare(strict_types=1);

namespace App\controller;

use App\models\Chamado;
use FilterIterator;

class ChamadoController {

    private function validarDadosChamado(string $titulo, string $descricao, string $prioridade ): array {
        $erros = [];
        $prioridadePermitidas = ['Baixa', 'Media', 'Alta']; 
        if(mb_strlen($titulo) < 5 || mb_strlen($titulo) > 120) {
            $erros[] = 'O título deve conter entre 5 e 120 caracteres';
        }

        if(mb_strlen($descricao) < 10 ) {
            $erros[] = 'A descrição deve conter no minimo 10 caracteres';
        }

        if(!in_array($prioridade, $prioridadePermitidas, true)) {
            $erros[] = 'Essa não uma prioridade permitida';
        }

        return $erros;
    }

    public function redirecionar(string $destino): void {
        header("Location: {$destino}");
        exit;
    } 
    public function index(): void {
        $chamadoModel = new Chamado();

        $chamados = $chamadoModel->listarTodos();

        $mensagem = $_SESSION['flash_mensagem'] ?? null;
        unset($_SESSION['flash_mensagem']);

        require __DIR__ . '/../views/chamados/listar.php';
    }

    public function criar(): void {
        $erros = $_SESSION['flash_erros'] ?? [];
        $dadosAntigos = $_SESSION['flash_old'] ?? [];

        unset($_SESSION['flash_erros'], $_SESSION['flash_old']);

        require __DIR__ . '/../views/chamados/criar.php';
    }

    public function salvar(): void {

        //Garante requisição feito em POST
        if($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit("Método HTTP não permitido.");
        }

        //Limpa os dados(sanitização)
        $titulo = trim((string) ($_POST['titulo'] ?? ''));
        $descricao = trim((string) ($_POST['descricao'] ?? ''));
        $prioridade = trim((string) ($_POST['prioridade'] ?? 'Media'));

        //Validação de regras de negócio 

        $erros = $this->validarDadosChamado($titulo, $descricao, $prioridade);

        if(!empty($erros)){
            $_SESSION['flash_erros'] = $erros;

            $_SESSION['flash_old'] = [
                'titulo' => $titulo,
                'descricao' => $descricao,
                'prioridade' => $prioridade
            ];

            $this->redirecionar('?url=chamado/criar');
        }

        $chamadoModel = new Chamado();

        $sucesso = $chamadoModel->criar($titulo, $descricao, $prioridade);
        
        if($sucesso) {
            $_SESSION['flash_mensagem'] = 'Chamado técnico aberto com sucesso';
        } else {
            $_SESSION['flash_mensagem'] = 'Erro interno ao registrar chamado';
        }

        //Padrão PRG: Redireciona para listagem 

        $this->redirecionar('?url=chamado/index');

    }

    public function listar(): void {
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

    public function excluir (): void {
        if($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método HTTP não permitido');
        }

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if(!$id || $id <= 0) {
            $_SESSION['flash_mensagem'] = 'ID de chamado inválido';
            $this->redirecionar('?url=chamado/index');
        }

        $chamadoModel = new Chamado();
        $chamadoAtual = $chamadoModel->buscarPorId($id);
        if($chamadoAtual === null || $chamadoAtual['status'] === 'Concluido') {
            $_SESSION['flash_mensagem'] = 'Não é possivel excluir um chamado inexistente ou com status concluido';
            $this->redirecionar('?url=chamado/index');
        }

        $chamadoModel->excluir($id);
        $_SESSION['flash_mensagem'] = "Chamado #{$id} removido com sucesso";
        $this->redirecionar('?url=chamado/index');
    }


    //atualizar
        public function atualizar(): void {
        if($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método HTTP não permitido');
        }

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if(!$id || $id <= 0) {
            $_SESSION['flash_mensagem'] = 'ID de chamado inválido';
            $this->redirecionar('?url=chamado/index');
        }

        $titulo = trim((string) ($_POST['titulo'] ?? ''));
        $descricao = trim((string) ($_POST['descricao'] ?? ''));
        $prioridade = trim((string) ($_POST['prioridade'] ?? 'Media'));
        $status = trim((string) ($_POST['status'] ?? 'Aberto'));

        
        
        $erros = $this->validarDadosChamado($titulo, $descricao, $prioridade);

                  $chamadoModel = new Chamado();

            $chamadoAtual = $chamadoModel->buscarPorId($id);

            if($chamadoAtual === null) {
                $this->redirecionar('?url=chamado/index');
            }

            if($chamadoAtual['status'] === 'Concluido' && $chamadoAtual['prioridade'] !== $prioridade) {
                $erros[] = 'Chamados concluídos não podem ter sua prioridade alterada';
            }
        

        if(!empty($erros)) {
            $_SESSION['flash_erros'] = $erros;
            $this->redirecionar("?url=chamado/editar/{$id}");
        } else {

            $chamadoModel->atualizar($id, $titulo, $descricao, $prioridade, $status);

            $_SESSION['flash_mensagem'] = "Chamado #{$id} atualizado com sucesso";
            $this->redirecionar('?url=chamado/index');
        }
        
    }

    public function editar(string $id): void {
        $chamadoModel = new Chamado();
        $chamado = $chamadoModel -> buscarPorId((int) $id);
         if ($chamado === null) {
            $_SESSION['flash_mensagem'] = "Chamado #{$id} não encontrado";
            
            $this->redirecionar('?url=chamado/index');
         }

            $erros = $_SESSION['flash_erros'] ?? [];
            unset($_SESSION['flash_erros']);

         require __DIR__ . '/../views/chamados/editar.php';
    }


}


?>