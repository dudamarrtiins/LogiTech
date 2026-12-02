<?php 

// front controller
declare(strict_types=1);

$autoloadPath = __DIR__ . '/../vendor/autoload.php';

if(!file_exists($autoloadPath)) {
    http_response_code(500);
    exit('Erro: Execulte: "composer dump-autoload" para gerar o autoload');
}

require_once $autoloadPath;

// fazendo assim eu não preciso passar o get (?url=)
if (isset($_GET['url'])) {
    $url = $_GET['url'];
} else {
    $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/';
    $url = trim($uri, '/');
    if ($url === '') {
        $url = 'chamado/index';
    }
}

$segmentos = explode('/', trim($url, '/'));

// encontrar o nome do controller:
$controllerNome = ucfirst($segmentos[0]) . 'Controller';
// o ucfirst deixa o 1 em maiusculo, pega o controller 

// encontra o método:
$metodo = $segmentos[1] ?? 'index.php';
/* ?? - diferente
[localização] */

// encontra os parãmetros:
$parametros = array_slice($segmentos, 2);
/* pega o seguimento,quebra e só guarda o 2, 
que seria os parametros, essa é outra forma de fazer sem ser com o estilo que fizemos antes (metodo) */

// Encontra o arquivo do controller:
$caminhoArquivo = "App\\Controllers\\{$controllerNome}";
/* se eu colocar um caminho fixo ele só consegue acessar esse caminho,
por isso tem o $controllerNome que tem o segmento 0 (controller) ai eu coloco uma variavel no meio do caminho,
assim toda vez que vai buscar o caminho ele puxa o que veio da url, é dinamico */

// validações de Controller, Metodo e Classe:

    if(class_exists($caminhoArquivo)){
        $controller = new $caminhoArquivo();
        if(method_exists($controller, $metodo)){
            // chama o método passando parametros
            call_user_func_array([$controller, $metodo], $parametros);
        } else {
            http_response_code(404);
            echo "<h1> Erro 404</h1><p>Ação {$metodo} não encontrado no controller</p>";
        }

    } else {
        http_response_code(500);
        echo "<h1> Erro 500</h1> <p> Classe {$controllerNome} mal configurado!</p>";
    }

    /* testes:
    tecnico/exibir/12 
    chamado/listar/12 
    */
?>