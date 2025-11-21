-- Criar tabela de histórico de status de projetos
-- Execute este script manualmente no banco de dados PostgreSQL

-- Verificar se a tabela já existe antes de criar
DO $$
BEGIN
    IF NOT EXISTS (
        SELECT 1
        FROM information_schema.tables
        WHERE table_name = 'projeto_status_historico'
    ) THEN
        -- Criar tabela
        CREATE TABLE projeto_status_historico (
            id BIGSERIAL PRIMARY KEY,
            projeto_id BIGINT NOT NULL,
            status_anterior VARCHAR(50) NULL,
            status_novo VARCHAR(50) NOT NULL,
            data_fim_real_anterior DATE NULL,
            data_fim_real_nova DATE NULL,
            observacoes TEXT NULL,
            usuario_id BIGINT NOT NULL,
            created_at TIMESTAMP NULL,
            updated_at TIMESTAMP NULL,
            CONSTRAINT fk_projeto_status_historico_projeto FOREIGN KEY (projeto_id) REFERENCES projetos(id) ON DELETE CASCADE,
            CONSTRAINT fk_projeto_status_historico_usuario FOREIGN KEY (usuario_id) REFERENCES users(id) ON DELETE CASCADE
        );

        -- Criar índices
        CREATE INDEX idx_projeto_status_historico_projeto_id ON projeto_status_historico(projeto_id);
        CREATE INDEX idx_projeto_status_historico_usuario_id ON projeto_status_historico(usuario_id);
        CREATE INDEX idx_projeto_status_historico_created_at ON projeto_status_historico(created_at);

        RAISE NOTICE 'Tabela projeto_status_historico criada com sucesso!';
    ELSE
        RAISE NOTICE 'Tabela projeto_status_historico já existe.';
    END IF;
END $$;

