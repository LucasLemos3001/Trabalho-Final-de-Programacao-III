<?php
require_once __DIR__ . '/../config/Database.php';

class Produto 
{
    private $db;
    private $tabela = 'produtos';

    public function __construct() 
    {
        $this->db = Database::getConnection();
    }

    public function listar() 
    {
        $sql = "SELECT p.*, c.nome AS categoria 
                FROM {$this->tabela} p 
                LEFT JOIN categorias c ON p.categoria_id = c.id 
                ORDER BY p.id DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    public function listarPorCategoria(int $categoriaId) 
    {
        $sql = "SELECT p.*, c.nome AS categoria 
                FROM {$this->tabela} p 
                LEFT JOIN categorias c ON p.categoria_id = c.id 
                WHERE p.categoria_id = :categoria_id 
                ORDER BY p.id DESC";
        $stmt = $this->db->prepare($sql);
        $values = [':categoria_id' => $categoriaId];
        $stmt->execute($values);
        return $stmt->fetchAll();
    }

    public function salvar(string $nomeProduto, float $valor, string $descricao, int $categoriaId, ?string $imagem = null) 
    {
        $sql = "INSERT INTO {$this->tabela} (produto, valor, descricao, categoria_id, imagem) 
                VALUES (:produto, :valor, :descricao, :categoria_id, :imagem)";
        $stmt = $this->db->prepare($sql);
        $values = [
            ':produto'      => $nomeProduto,
            ':valor'        => $valor,
            ':descricao'    => $descricao,
            ':categoria_id' => $categoriaId,
            ':imagem'       => $imagem
        ];
        return $stmt->execute($values);
    }

    public function atualizar(int $id, string $nomeProduto, float $valor, string $descricao, int $categoriaId, ?string $imagem = null) 
    {
        $sql = "UPDATE {$this->tabela} 
                SET produto = :produto, valor = :valor, descricao = :descricao, categoria_id = :categoria_id, imagem = :imagem 
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $values = [
            ':produto'      => $nomeProduto,
            ':valor'        => $valor,
            ':descricao'    => $descricao,
            ':categoria_id' => $categoriaId,
            ':imagem'       => $imagem,
            ':id'           => $id,
        ];
        return $stmt->execute($values);
    }

    public function buscarPorId(int $id) 
    {
        $sql = "SELECT p.*, c.nome AS categoria 
                FROM {$this->tabela} p 
                LEFT JOIN categorias c ON p.categoria_id = c.id 
                WHERE p.id = :id";
        $stmt = $this->db->prepare($sql);
        $values = [':id' => $id];
        $stmt->execute($values);
        return $stmt->fetch();
    }

    public function excluir(int $id) 
    {
        $sql = "DELETE FROM {$this->tabela} WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $values = [':id' => $id];
        return $stmt->execute($values);
    }
}