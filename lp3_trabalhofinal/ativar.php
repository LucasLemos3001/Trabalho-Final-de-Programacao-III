<?php
require_once __DIR__ . '/config/Database.php';

$db = Database::getConnection();
$senhaHash = password_hash('123', PASSWORD_DEFAULT);

$stmt = $db->prepare("UPDATE usuarios SET senha = :senha WHERE email = :email");
$stmt->execute([
    ':senha' => $senhaHash,
    ':email' => 'admin@hogwarts.com'
]);

echo "Senha atualizada com sucesso! Agora apague este arquivo e faça login.";
