CREATE DATABASE IF NOT EXISTS stockcontrol;

USE stockcontrol;

-- Tabela de produtos
CREATE TABLE IF NOT EXISTS produtos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(150) NOT NULL,
    descricao TEXT NOT NULL,
    preco DECIMAL(10,2) NOT NULL,
    quantidade INT NOT NULL DEFAULT 0,
    categoria VARCHAR(100) NOT NULL
);

-- Tabela de usuários
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Produtos iniciais
INSERT INTO produtos (nome, descricao, preco, quantidade, categoria)
SELECT 'Mouse', 'Mouse USB', 35.00, 10, 'Periféricos'
WHERE NOT EXISTS (
    SELECT 1 FROM produtos WHERE nome = 'Mouse'
);

INSERT INTO produtos (nome, descricao, preco, quantidade, categoria)
SELECT 'Teclado', 'Teclado USB', 50.00, 10, 'Periféricos'
WHERE NOT EXISTS (
    SELECT 1 FROM produtos WHERE nome = 'Teclado'
);

INSERT INTO produtos (nome, descricao, preco, quantidade, categoria)
SELECT 'Caderno', 'Caderno Universitário', 50.00, 15, 'Papelaria'
WHERE NOT EXISTS (
    SELECT 1 FROM produtos WHERE nome = 'Caderno'
);

INSERT INTO produtos (nome, descricao, preco, quantidade, categoria)
SELECT 'Caneta', 'Caneta Fofa', 7.00, 20, 'Papelaria'
WHERE NOT EXISTS (
    SELECT 1 FROM produtos WHERE nome = 'Caneta'
);