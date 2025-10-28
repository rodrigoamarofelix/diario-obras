-- Adicionar novos tipos ao enum de atividade_obras
-- Renomear enum antigo
ALTER TYPE atividade_obras_tipo RENAME TO atividade_obras_tipo_old;

-- Criar novo enum com todos os tipos
CREATE TYPE atividade_obras_tipo AS ENUM (
    'construcao', 
    'demolicao', 
    'reforma', 
    'manutencao', 
    'limpeza', 
    'seguranca',
    'pintura',
    'hidraulica',
    'eletrica',
    'acabamento',
    'outros'
);

-- Alterar coluna da tabela para usar novo enum
ALTER TABLE atividade_obras ALTER COLUMN tipo TYPE atividade_obras_tipo USING tipo::text::atividade_obras_tipo;

-- Remover enum antigo
DROP TYPE atividade_obras_tipo_old;

