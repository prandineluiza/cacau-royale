CREATE DATABASE cacau_royale;

USE cacau_royale;

-- Para bancos já existentes, execute uma vez:
-- ALTER TABLE usuarios ADD COLUMN data_nascimento DATE NOT NULL DEFAULT '1900-01-01',
--     ADD COLUMN telefone VARCHAR(20) NOT NULL DEFAULT '';
-- Para atualizar o catálogo existente e criar pedidos/vendas, execute no terminal:
-- php data/migrar-admin.php

-- =====================================
-- 1. TABELA USUARIOS
-- =====================================

CREATE TABLE usuarios (
    id_usuario INT PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    data_nascimento DATE NOT NULL,
    telefone VARCHAR(20) NOT NULL,
    tipo_usuario ENUM('administrador', 'usuario')
    NOT NULL DEFAULT 'usuario',
    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =====================================
-- 2. TABELA PRODUTOS
-- =====================================

CREATE TABLE produtos (
    id_produto INT PRIMARY KEY AUTO_INCREMENT,
    codigo VARCHAR(20) NOT NULL,
    nome_produto VARCHAR(150) NOT NULL,
    descricao TEXT,
    preco DECIMAL(10,2) NOT NULL,
    imagem VARCHAR(255),
    data_validade DATE NOT NULL,
    ativo TINYINT(1) NOT NULL DEFAULT 1,
    UNIQUE KEY uq_produtos_codigo (codigo)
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

-- =====================================
-- 4. TABELA PEDIDOS
-- Itens guardam o retrato do produto/preço no momento do pedido.
-- =====================================

CREATE TABLE pedidos (
    id_pedido INT PRIMARY KEY AUTO_INCREMENT,
    nome_cliente VARCHAR(150) NOT NULL,
    email_cliente VARCHAR(150) NOT NULL,
    forma_pagamento VARCHAR(50) NOT NULL,
    canal ENUM('online', 'fisica') NOT NULL DEFAULT 'online',
    status ENUM('pendente', 'pago', 'cancelado') NOT NULL DEFAULT 'pendente',
    total DECIMAL(10,2) NOT NULL,
    itens_json LONGTEXT NOT NULL,
    criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_pedidos_status_data (status, criado_em)
);

-- =====================================
-- 5. TABELA VENDAS
-- Uma venda é criada quando um pedido é marcado como pago.
-- =====================================

CREATE TABLE vendas (
    id_venda INT PRIMARY KEY AUTO_INCREMENT,
    id_pedido INT NOT NULL UNIQUE,
    total DECIMAL(10,2) NOT NULL,
    forma_pagamento VARCHAR(50) NOT NULL,
    canal ENUM('online', 'fisica') NOT NULL DEFAULT 'online',
    status ENUM('confirmada', 'estornada') NOT NULL DEFAULT 'confirmada',
    vendido_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_vendas_pedido FOREIGN KEY (id_pedido)
        REFERENCES pedidos(id_pedido)
);
