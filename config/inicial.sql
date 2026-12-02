CREATE TYPE prioridades_chamado AS ENUM('Baixa', 'Media', 'Alta');
CREATE TYPE status_chamado AS ENUM('Aberto', 'Andamento', 'Concluido'); -- aqui cria um novo tipo

CREATE TABLE IF NOT EXISTS chamado(
    id SERIAL PRIMARY KEY,
    titulo VARCHAR(120) NOT NULL,
    descricao TEXT NOT NULL,
    prioridade prioridades_chamado NOT NULL DEFAULT 'Media',
    status status_chamado NOT NULL DEFAULT 'Aberto',
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO chamado (titulo, descricao, prioridade, status) VALUES(
    'servidor de arquivos offline',
    'Não acessa \\SRV01',
    'Alta',
    'Aberto'
),
(
'Troca de teclado',
'Teclado númerico do financeiro não funciona',
'Baixa',
'Concluido');

SELECT * FROM  chamado