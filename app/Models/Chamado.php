<?php 
declare(strict_types=1);

namespace App\Models;
// usse o arquivo que ta no app\moldels, é tipo um require_once

// usando o audspace e o namespace:
use Config\Database;
use PDO;

class Chamado{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConexao();
    }


    //          
    public function listarTodos(): array{
        $sql = "SELECT * FROM chamado ORDER BY id DESC";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }

    public function buscarPorId(int $id): ?array{
        $sql = "SELECT * FROM chamado WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':id',$id,PDO::PARAM_INT);
        $stmt->execute();
        $resultado = $stmt->fetch();
        return $resultado ?: null;
    }

    public function criar(string $titulo, string $descricao, string $prioridade = 'Media'): bool{
        $sql = "INSERT INTO chamado (titulo, descricao, prioridade) VALUES (:titulo,:descricao,:prioridade)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':titulo',$titulo,PDO::PARAM_STR);

       // $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':descricao',$descricao,PDO::PARAM_STR);

       // $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':prioridade',$prioridade,PDO::PARAM_STR);

        return $stmt->execute();
    }

     public function atualizar(int $id, string $titulo, string $descricao, string $prioridade, string $status): bool{
        $sql = "UPDATE chamado SET titulo = :titulo, descricao = :descricao, prioridade = :prioridade, status = :status WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);

        
        $stmt->bindParam(':id',$id,PDO::PARAM_INT);

        $stmt->bindParam(':titulo',$titulo,PDO::PARAM_INT);

        $stmt->bindParam(':descricao',$descricao,PDO::PARAM_INT);

        $stmt->bindParam(':prioridade',$prioridade,PDO::PARAM_INT);

        $stmt->bindParam(':status',$status,PDO::PARAM_INT);

        return $stmt->execute();
    }

    public function excluir(int $id): bool{
        $sql = "DELETE FROM chamado WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }


    // exercicio:

        public function buscarPorStatus(int $id): ?array{
        $sql = "SELECT * FROM chamado WHERE status = status";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':id',$id,PDO::PARAM_INT);
        $stmt->execute();
        $resultadoId = $stmt->fetch();
        return $resultadoId ?: null;
    }
}
?>