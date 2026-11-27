CREATE DATABASE IF NOT EXISTS livraria_savana
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE livraria_savana;

CREATE TABLE IF NOT EXISTS livros (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(180) NOT NULL,
    autor VARCHAR(120) NOT NULL,
    editora VARCHAR(120) NULL,
    isbn VARCHAR(20) NULL UNIQUE,
    categoria VARCHAR(80) NULL,
    ano_publicacao SMALLINT UNSIGNED NULL,
    quantidade INT UNSIGNED NOT NULL DEFAULT 0,
    preco DECIMAL(10,2) UNSIGNED NOT NULL DEFAULT 0.00,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_livros_titulo (titulo)
) ENGINE=InnoDB;

-- Dados de exemplo para testar (opcional).
INSERT INTO livros (titulo, autor, editora, isbn, categoria, ano_publicacao, quantidade, preco) VALUES
('O Pequeno Príncipe', 'Antoine de Saint-Exupéry', 'HarperCollins', '9788522031435', 'Literatura', 1943, 12, 29.90),
('Dom Casmurro', 'Machado de Assis', 'Principis', '9786550971234', 'Romance', 1899, 8, 24.50),
('A Revolução dos Bichos', 'George Orwell', 'Companhia das Letras', '9788535909555', 'Ficção', 1945, 6, 32.00);
