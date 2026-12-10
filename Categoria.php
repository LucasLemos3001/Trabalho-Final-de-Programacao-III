<?php
require_once __DIR__ . '/../config/Database.php';

class Categoria 
{
    private $db;
    private $tabela = 'categorias';

    public function __construct() 
    {
        $this->db = Database::getConnection();
    }

    public function listar() 
    {
        $stmt = $this->db->query("SELECT * FROM {$this->tabela} ORDER BY nome ASC");
        return $stmt->fetchAll();
    }

    public function salvar(string $nome) 
    {
        $sql = "INSERT INTO {$this->tabela} (nome) VALUES (:nome)";
        $stmt = $this->db->prepare($sql);
        $values = [':nome' => $nome];
        return $stmt->execute($values);
    }

    public function atualizar(int $id, string $nome) 
    {
        $sql = "UPDATE {$this->tabela} SET nome = :nome WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $values = [':nome' => $nome, ':id' => $id];
        return $stmt->execute($values);
    }

    public function buscarPorId(int $id) 
    {
        $sql = "SELECT * FROM {$this->tabela} WHERE id = :id";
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