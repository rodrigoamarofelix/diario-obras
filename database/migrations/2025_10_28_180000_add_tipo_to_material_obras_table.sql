-- Adicionar campo tipo na tabela material_obras
ALTER TABLE material_obras 
ADD COLUMN IF NOT EXISTS tipo VARCHAR(255) DEFAULT 'construcao' 
CHECK (tipo IN ('construcao', 'demolicao', 'reforma', 'manutencao', 'limpeza', 'seguranca', 'pintura', 'hidraulica', 'eletrica', 'acabamento', 'outros'));

COMMENT ON COLUMN material_obras.tipo IS 'Tipo/categoria do material (construcao, demolicao, reforma, etc.)';

