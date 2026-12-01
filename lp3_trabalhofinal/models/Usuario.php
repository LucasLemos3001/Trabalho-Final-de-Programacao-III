<?php
require_once __DIR__ . '/../config/Database.php';

class Usuario 
{
    private $db;
    private $tabela = 'usuarios';

    public function __construct() 
    {
        $this->db = Database::getConnection();
    }

    public function listar() 
    {
        $stmt = $this->db->query("SELECT id, nome, email FROM {$this->tabela} ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    public function salvar(string $nome, string $email, string $senhaHash) 
    {
        $sql = "INSERT INTO {$this->tabela} (nome, email, senha) VALUES (:nome, :email, :senha)";
        $stmt = $this->db->prepare($sql);
        $values = [
            ':nome'  => $nome,
            ':email' => $email,
            ':senha' => $senhaHash
        ];
        return $stmt->execute($values);
    }

    public function atualizar(int $id, string $nome, string $email, ?string $senhaHash = null) 
    {
        if ($senhaHash) {
            $sql = "UPDATE {$this->tabela} SET nome = :nome, email = :email, senha = :senha WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $values = [':nome' => $nome, ':email' => $email, ':senha' => $senhaHash, ':id' => $id];
            return $stmt->execute($values);
        }

        $sql = "UPDATE {$this->tabela} SET nome = :nome, email = :email WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $values = [':nome' => $nome, ':email' => $email, ':id' => $id];
        return $stmt->execute($values);
    }

    public function buscarPorId(int $id) 
    {
        $sql = "SELECT id, nome, email FROM {$this->tabela} WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $values = [':id' => $id];
        $stmt->execute($values);
        return $stmt->fetch();
    }

    public function buscarPorEmail(string $email) 
    {
        $sql = "SELECT * FROM {$this->tabela} WHERE email = :email";
        $stmt = $this->db->prepare($sql);
        $values = [':email' => $email];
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