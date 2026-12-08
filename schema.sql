CREATE DATABASE IF NOT EXISTS white_violin
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE white_violin;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    ativo TINYINT(1) NOT NULL DEFAULT 1,
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE falecidos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(80) NOT NULL,
    descricao VARCHAR(255),
    ordem INT NOT NULL DEFAULT 0,
    imagem VARCHAR(255)
);

CREATE TABLE planos(
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    descricao_curta VARCHAR(160) NOT NULL,
    descricao TEXT NOT NULL,
    preco DECIMAL(10,2) NOT NULL,
    duracao VARCHAR(50),
    capacidade INT,
    itens_inclusos TEXT,
    local_cerimonia VARCHAR(100),
    musica VARCHAR(100),
    falecido_id INT NOT NULL,
    tipo_plano VARCHAR(255),
    destaque TINYINT(1) NOT NULL DEFAULT 0,
    disponivel TINYINT(1) NOT NULL DEFAULT 1,
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (falecido_id) REFERENCES falecidos(id)
);