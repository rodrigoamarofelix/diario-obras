-- Adicionar coluna valor_total_projeto na tabela projetos
-- Execute este script manualmente no banco de dados se a migration não funcionar

-- Verificar se a coluna já existe antes de adicionar
DO $$
BEGIN
    IF NOT EXISTS (
        SELECT 1
        FROM information_schema.columns
        WHERE table_name = 'projetos'
        AND column_name = 'valor_total_projeto'
    ) THEN
        ALTER TABLE projetos
        ADD COLUMN valor_total_projeto DECIMAL(15, 2) NULL;

        RAISE NOTICE 'Coluna valor_total_projeto adicionada com sucesso!';
    ELSE
        RAISE NOTICE 'Coluna valor_total_projeto já existe.';
    END IF;
END $$;

-- Marcar migration como executada (opcional, apenas se a tabela migrations existir)
DO $$
BEGIN
    IF EXISTS (SELECT 1 FROM information_schema.tables WHERE table_name = 'migrations') THEN
        INSERT INTO migrations (migration, batch)
        SELECT '2025_11_21_131818_add_valor_total_projeto_to_projetos_table',
               COALESCE(MAX(batch), 0) + 1
        FROM migrations
        ON CONFLICT (migration) DO NOTHING;

        RAISE NOTICE 'Migration marcada como executada!';
    END IF;
END $$;

