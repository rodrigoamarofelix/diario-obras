-- Migration SQL alternativa para criar tabela dados_climaticos
-- Execute este arquivo diretamente no PostgreSQL se a migration do Laravel falhar

CREATE TABLE IF NOT EXISTS dados_climaticos (
    id BIGSERIAL PRIMARY KEY,
    data DATE NOT NULL,
    cidade VARCHAR(100) NOT NULL,
    estado VARCHAR(2) NOT NULL,
    pais VARCHAR(50) DEFAULT 'Brasil',

    -- Dados climáticos principais
    temperatura_max DECIMAL(5,2) NULL,
    temperatura_min DECIMAL(5,2) NULL,
    temperatura_media DECIMAL(5,2) NULL,
    umidade DECIMAL(5,2) NULL,
    precipitacao DECIMAL(8,2) NULL,
    velocidade_vento DECIMAL(6,2) NULL,
    direcao_vento VARCHAR(10) NULL,
    pressao_atmosferica DECIMAL(7,2) NULL,
    indice_uv DECIMAL(4,2) NULL,
    condicao VARCHAR(50) NULL,
    descricao TEXT NULL,
    icone VARCHAR(50) NULL,

    -- Dados da API
    fonte_api VARCHAR(50) DEFAULT 'openweathermap',
    dados_completos JSONB NULL,

    -- Relacionamento com projetos
    projeto_id BIGINT NULL,

    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    deleted_at TIMESTAMP NULL,

    CONSTRAINT fk_dados_climaticos_projeto FOREIGN KEY (projeto_id) REFERENCES projetos(id) ON DELETE CASCADE
);

-- Índices
CREATE INDEX idx_dados_climaticos_projeto_id ON dados_climaticos(projeto_id);
CREATE INDEX idx_dados_climaticos_data ON dados_climaticos(data);
CREATE INDEX idx_dados_climaticos_cidade_estado ON dados_climaticos(cidade, estado);

-- Índice único para evitar duplicatas
CREATE UNIQUE INDEX unique_clima_local ON dados_climaticos(data, cidade, estado) WHERE deleted_at IS NULL;

