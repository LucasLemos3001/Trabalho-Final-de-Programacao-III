CREATE DATABASE IF NOT EXISTS harry_potter_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE harry_potter_db;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL
);

CREATE TABLE categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL
);

CREATE TABLE produtos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    produto VARCHAR(150) NOT NULL,
    valor DECIMAL(10, 2) NOT NULL,
    descricao TEXT,
    imagem VARCHAR(255) DEFAULT NULL,
    categoria_id INT NOT NULL,
    FOREIGN KEY (categoria_id) REFERENCES categorias(id)
);

-- Usuário Admin Inicial: admin@hogwarts.com | Senha: 123
INSERT INTO usuarios (nome, email, senha) VALUES 
('Alvo Dumbledore', 'admin@hogwarts.com', '$2y$10$wK8.Z7wE1/c2pG3y5h9B4e6Z8x0c2v4b6n8m0q2w4e6r8t0y2u4i6');

-- Categorias de Exemplo
INSERT INTO categorias (nome) VALUES 
('Varinhas'),
('Poções'),
('Quadribol'),
('Livros de Feitiços');

-- Produtos de Exemplo
INSERT INTO produtos (produto, valor, descricao, imagem, categoria_id) VALUES
('Varinha de Azevinho e Pena de Fênix', 150.00, '28 cm, maleável. Fabricada por Olivaras.', NULL, 1),
('Poção Felix Felicis', 320.00, 'Conhecida como Sorte Líquida. Garante 12 horas de sucesso.', NULL, 2),
('Vassoura Firebolt', 1200.00, 'Vassoura oficial de corrida internacional.', NULL, 3),
('Livro Monstruoso dos Monstros', 85.00, 'Livro didático de Trato das Criaturas Mágicas.', NULL, 4);