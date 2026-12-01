CREATE TYPE prioridade_chamado AS ENUM ('Baixa', 'Media', 'Alta');
CREATE TYPE status_chamado AS ENUM ('Aberto', 'Em andamento', 'Concluido');

CREATE TABLE IF NOT EXISTS chamados (
    id SERIAL PRIMARY KEY,
    titulo VARCHAR(120) NOT NULL,
    descrição VARCHAR(120) NOT NULL,
    prioridade prioridade_chamado NOT NULL DEFAULT 'Media',
    status status_chamado NOT NULL DEFAULT 'Aberto',
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO chamados (titulo, descrição, prioridade, status) VALUES (
    'Servidor de arquivos offline',
    'Compartilhamento SRV01 não responde na rede interna',
    'Alta',
    'Aberto'
),
(
    'Troca de teclado',
    'Tecla enter do financeiro com problema',
    'Baixa',
    'Concluido'
);

SELECT * FROM chamados ; 