CREATE DATABASE cacau_royale;

USE cacau_royale;

-- =====================================
-- 1. TABELA USUARIOS
-- =====================================

CREATE TABLE usuarios (
    id_usuario INT PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    tipo_usuario ENUM('administrador', 'usuario')
    NOT NULL DEFAULT 'usuario',
    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =====================================
-- 2. TABELA PRODUTOS
-- =====================================

CREATE TABLE produtos (
    id_produto INT PRIMARY KEY AUTO_INCREMENT,
    nome_produto VARCHAR(150) NOT NULL,
    descricao TEXT,
    preco DECIMAL(10,2) NOT NULL,
    imagem VARCHAR(255),
    data_validade DATE NOT NULL
);

-- =====================================
-- 3. TABELA ESTOQUE
-- =====================================

CREATE TABLE estoque (
    id_estoque INT PRIMARY KEY AUTO_INCREMENT,
    id_produto INT NOT NULL UNIQUE,
    quantidade INT NOT NULL DEFAULT 0,
    quantidade_minima INT NOT NULL DEFAULT 5,

    FOREIGN KEY (id_produto)
    REFERENCES produtos(id_produto)
);