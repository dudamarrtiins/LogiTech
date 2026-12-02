<?php 
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Chamado; // caminho, ta mapeado pelo composer

class ChamadoController{
    public function index(): void{
        echo "<h2> LogiTech Sistemas - Linguagem de chamados</h2>";
        echo "<p> Rota padrão adicionada com sucesso!</p>";
        
    }

    // cria uma nova rota para uma nova pag
    public function criar(): void{
        echo "<h2> Fórmulario para novo chamado</h2>";
    }

    public function exibir(): void{
        $chamadoModel = new Chamado(); // instancia a classe chamado dentro do chamado
        $lista = $chamadoModel->listarTodos();

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($lista, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

        
        
    }

    // exercicio:
    
}
?>