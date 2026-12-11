<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Chamado; // caminho, ta mapeado pelo composer

class ChamadoController extends BaseController
{
    private Chamado $chamadoModel;

    public function __construct()
    {
        $this->chamadoModel = new Chamado();
    }

    public function index(): void
    {
        echo "<h2> LogiTech Sistemas - Linguagem de chamados</h2>";
        echo "<p> Rota padrão adicionada com sucesso!</p>";
    }

    // cria uma nova rota para uma nova pag
    public function criar(): void
    {
        echo "<h2> Fórmulario para novo chamado</h2>";
    }

    public function exibir(): void
    {
        $lista = $this->chamadoModel->listarTodos();

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($lista, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }

    // exercicio:

    public function editar(string $id = '0'): void
    {
        $idP = (int) $id;
        $chamado = $this->chamadoModel->buscarPorId($idP);

        if (!$chamado) {
            $_SESSION['flash_mensagem'] = 'Chamado não encontrado';
            $this->redirecionar('?url=chamado/index');
        }
    }

    public function atualizar(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método HTTP não permitido.');
        }

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $titulo = trim((string) ($_POST['titulo'] ?? ''));
        $descricao = trim((string) ($_POST['descricao'] ?? ''));
        $prioridade = trim((string) ($_POST['prioridade'] ?? 'Media'));
        $status = trim((string) ($_POST['status'] ?? 'Aberto'));

        if (!$id || $id <= 0) {
            $_SESSION['flash_mensagem'] = 'ID inválido para atualização.';
            $this->redirecionar('?url=chamado/index');
        }

        $erros = $this->validarDadosChamado($titulo, $descricao, $prioridade);
        $statusPermitidos = ['Aberto', 'Em Andamento', 'Concluido'];
        if (!in_array($status, $statusPermitidos, true)) {
            $erros[] = 'Status informado é inválido.';
        }

        if (!empty($erros)) {
            $_SESSION['flash_erros'] = $erros;
            $this->redirecionar("?url=chamado/editar/{$id}");
        }

        //nivel 2:
        $chamadoAtual = $this->chamadoModel->buscarPorId($id);
        if (
            $chamadoAtual &&
            $chamadoAtual['status'] === 'Concluido' &&
            $chamadoAtual['prioridade'] !== $prioridade
        ) {
            $_SESSION['flash_erros'] = ['Não é permitido alterar a prioridade de um chamado já concluído.'];
            $this->redirecionar("?url=chamado/editar/{$id}");
        }

        $this->chamadoModel->atualizar($id, $titulo, $descricao, $prioridade, $status);
        $_SESSION['flash_mensagem'] = "Chamado #{$id} atualizado com sucesso!";
        $this->redirecionar('?url=chamado/index');
    }

    public function excluir(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método HTTP não permitido.');
        }

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if (!$id || $id <= 0) {
            $_SESSION['flash_mensagem'] = 'ID de chamado inválido para exclusão.';
            $this->redirecionar('?url=chamado/index');
        }

        $chamadoAtual = $this->chamadoModel->buscarPorId($id);
        if (!$chamadoAtual) {
            $_SESSION['flash_mensagem'] = 'Chamado não encontrado.';
            $this->redirecionar('?url=chamado/index');
        }

        if ($chamadoAtual['status'] === 'Concluido') {
            $_SESSION['flash_mensagem'] = 'Operação bloqueada: Chamados concluídos não podem ser excluídos.';
            $this->redirecionar('?url=chamado/index');
        }

        $this->chamadoModel->excluir($id);
        $_SESSION['flash_mensagem'] = "Chamado #{$id} removido com sucesso.";
        $this->redirecionar('?url=chamado/index');
    }

    // nivel 3:
    public function apiListar(): void
    {
        $chamados = $this->chamadoModel->listarTodos();
        $this->jsonResponse([
            'sucesso' => true,
            'total' => count($chamados),
            'dados' => $chamados
        ], 200);
    }

    // ta dando erro no validarDadosChamado(metodo indefinnido), tentativa de resolver:
    private function validarDadosChamado(string $titulo, string $descricao, string $prioridade): array
    {
        $erros = []; //caixinha
        $prioridadesPermitidas = ['Baixa', 'Media', 'Alta'];

        if (mb_strlen($titulo) < 5 || mb_strlen($titulo) > 120) {
            $erros[] = 'O titulo deve conter entre 5 e 120 caracteres';
            // || ou
        }

        if (mb_strlen($descricao) < 10) {
            $erros[] = 'A descrição detalhada deve ter pelo menos 10 caracteres.';
        }

        if (!in_array($prioridade, $prioridadesPermitidas, true)) {
            $erros[] = 'a prioridade selecionada é invalida';
            // ve se esta dentro da propriedades
        }

        return $erros;
    }

    // o redirecionar esta igual o de cima aquii:
    private function redirecionar(string $destino): void
    {
        header("Location: {$destino}");
        exit;
    }
}
?>