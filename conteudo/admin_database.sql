-- Script SQL para implementar sistema de administração TechBridge

USE test;

-- Criar tabela para cursos pendentes de aprovação
CREATE TABLE IF NOT EXISTS curso_pendentes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(100) NOT NULL,
    descricao TEXT NOT NULL,
    categoria VARCHAR(50) NOT NULL,
    url_imagem VARCHAR(255),
    instructor VARCHAR(100) NOT NULL,
    url_conteudo VARCHAR(255),
    usuario_id INT NOT NULL,
    data_envio DATETIME DEFAULT CURRENT_TIMESTAMP,
    status ENUM('pendente', 'aprovado', 'rejeitado') DEFAULT 'pendente',
    comentario_admin TEXT,
    FOREIGN KEY (usuario_id) REFERENCES usuario(ID)
);

-- Adicionar colunas na tabela cursos para rastreamento
ALTER TABLE cursos 
ADD COLUMN IF NOT EXISTS aprovado_por INT,
ADD COLUMN IF NOT EXISTS data_aprovacao DATETIME DEFAULT CURRENT_TIMESTAMP;

-- Criar tabela para logs de auditoria
CREATE TABLE IF NOT EXISTS admin_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    admin_id INT NOT NULL,
    acao VARCHAR(50) NOT NULL,
    detalhes TEXT,
    data_acao DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (admin_id) REFERENCES usuario(ID)
);

-- Inserir dados de exemplo (opcional)
-- INSERT INTO curso_pendentes (titulo, descricao, categoria, url_imagem, instructor, url_conteudo, usuario_id) 
-- VALUES ('Curso de Teste', 'Descrição do curso de teste', '1', 'https://example.com/image.jpg', 'Instrutor Teste', 'https://example.com/curso', 1);

