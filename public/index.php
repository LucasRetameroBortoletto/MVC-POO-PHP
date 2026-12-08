<?php 
declare(strict_types=1);

session_start();

$autoLoadPath = __DIR__ . '/../vendor/autoload.php';

if (!file_exists($autoLoadPath)) {
    http_response_code(500);
    exit('Erro: execute "composer dump-autoload" para gerar o autoload.php');
}

require_once $autoLoadPath; 

// Priorizar $_GET url senão, vamos pegar o URI
if(isset($_GET['url'])){
    $url = $_GET['url'];
} else{
    $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $url = trim($uri, '/');
    if($url === ''){
        $url = 'chamado/index';
    }
}

$segmentos = explode('/', trim($url, '/'));

$controllerNome = ucfirst($segmentos[0]) . 'Controller';

$metodo = $segmentos[1] ?? 'index';

$parametros = array_splice($segmentos, 2);

$caminhoArquivo = "App\\Controller\\{$controllerNome}";


    if(class_exists($caminhoArquivo)){
        $controller = new $caminhoArquivo();
        if(method_exists($controller, $metodo)){
            call_user_func_array([$controller, $metodo], $parametros);
        } else {
            http_response_code(404);
            echo "<h1>Erro 404</h1><p>Ação {$metodo} não encontrada no controller</p>";
        }
    } else {
        http_response_code(500);
        echo "<h1>Erro 500</h1><p>Classe {$controllerNome} mal configurada</p>";
    }

?>