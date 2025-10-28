-- Migration: Adicionar campos de controle de estoque à tabela material_obras
-- Data: 28/10/2025

-- Adicionar campos de controle de estoque
ALTER TABLE material_obras
ADD COLUMN estoque_atual DECIMAL(10,3) DEFAULT 0,
ADD COLUMN estoque_minimo DECIMAL(10,3) DEFAULT 0,
ADD COLUMN estoque_maximo DECIMAL(10,3) DEFAULT 0,
ADD COLUMN alertar_baixo_estoque BOOLEAN DEFAULT true;

-- Adicionar campos para análise
ALTER TABLE material_obras
ADD COLUMN fornecedor_preferido VARCHAR(255) NULL,
ADD COLUMN custo_medio DECIMAL(10,2) NULL,
ADD COLUMN dias_para_reposicao INTEGER NULL;

-- Adicionar campos de tracking de movimentação
ALTER TABLE material_obras
ADD COLUMN numero_lote VARCHAR(255) NULL,
ADD COLUMN data_validade DATE NULL;

-- Adicionar campo de prioridade (usando enum se suportado, senão VARCHAR)
ALTER TABLE material_obras
ADD COLUMN prioridade VARCHAR(10) DEFAULT 'media'
    CHECK (prioridade IN ('baixa', 'media', 'alta'));

-- Criar índice para otimizar consultas de alertas
CREATE INDEX idx_material_obras_alertar_estoque
ON material_obras(alertar_baixo_estoque, estoque_atual);

-- Comentário sobre as colunas
COMMENT ON COLUMN material_obras.estoque_atual IS 'Estoque atual do material';
COMMENT ON COLUMN material_obras.estoque_minimo IS 'Estoque mínimo que dispara alerta';
COMMENT ON COLUMN material_obras.estoque_maximo IS 'Estoque máximo recomendado';
COMMENT ON COLUMN material_obras.alertar_baixo_estoque IS 'Se true, dispara alertas de baixo estoque';
COMMENT ON COLUMN material_obras.fornecedor_preferido IS 'Fornecedor preferido para compra';
COMMENT ON COLUMN material_obras.custo_medio IS 'Custo médio do material';
COMMENT ON COLUMN material_obras.dias_para_reposicao IS 'Dias necessários para reposição do estoque';
COMMENT ON COLUMN material_obras.numero_lote IS 'Número do lote do material';
COMMENT ON COLUMN material_obras.data_validade IS 'Data de validade do material';
COMMENT ON COLUMN material_obras.prioridade IS 'Prioridade do material (baixa, media, alta)';

