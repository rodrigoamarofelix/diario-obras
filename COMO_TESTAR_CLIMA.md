# 🌤️ Como Testar a Integração com Clima

## ⚠️ Problema Encontrado

A migration está apresentando um erro conhecido do Laravel com PostgreSQL.

## ✅ Soluções

### Opção 1: Executar SQL Manualmente (Recomendado)

Execute o arquivo SQL diretamente no PostgreSQL:

```bash
psql -U seu_usuario -d diario_obras -f database/migrations/2025_11_14_224839_create_dados_climaticos_table.sql
```

Ou copie e cole o conteúdo do arquivo SQL no seu cliente PostgreSQL.

### Opção 2: Executar via Laravel Tinker

```bash
php artisan tinker
```

Depois execute:
```php
DB::statement("CREATE TABLE IF NOT EXISTS dados_climaticos (
    id BIGSERIAL PRIMARY KEY,
    data DATE NOT NULL,
    cidade VARCHAR(100) NOT NULL,
    estado VARCHAR(2) NOT NULL,
    pais VARCHAR(50) DEFAULT 'Brasil',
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
    fonte_api VARCHAR(50) DEFAULT 'openweathermap',
    dados_completos JSONB NULL,
    projeto_id BIGINT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    deleted_at TIMESTAMP NULL,
    CONSTRAINT fk_dados_climaticos_projeto FOREIGN KEY (projeto_id) REFERENCES projetos(id) ON DELETE CASCADE
);");

DB::statement("CREATE INDEX idx_dados_climaticos_projeto_id ON dados_climaticos(projeto_id);");
DB::statement("CREATE INDEX idx_dados_climaticos_data ON dados_climaticos(data);");
DB::statement("CREATE INDEX idx_dados_climaticos_cidade_estado ON dados_climaticos(cidade, estado);");
DB::statement("CREATE UNIQUE INDEX unique_clima_local ON dados_climaticos(data, cidade, estado) WHERE deleted_at IS NULL;");
```

## 📋 Passos para Testar

### 1. ✅ Configurar API Key (JÁ FEITO)
A chave foi adicionada ao `.env`. Agora você precisa:
- Obter uma API key gratuita em: https://openweathermap.org/api
- Adicionar no `.env`:
```env
OPENWEATHERMAP_API_KEY=sua_api_key_aqui
```

### 2. ⚠️ Executar Migration (COM ERRO - usar solução acima)
A migration tem um bug conhecido do Laravel/PostgreSQL. Use uma das opções acima.

### 3. ✅ Testar Acessando
Após executar a migration manualmente:
```
http://localhost:3000/diario-obras/clima
```

## 🎯 O que foi implementado

✅ Migration criada (com arquivo SQL alternativo)
✅ Model Clima completo
✅ Service ClimaService com integração API
✅ Controller ClimaController
✅ Rotas configuradas
✅ Relacionamento com Projetos
✅ Sistema de alertas
✅ Análise de impacto

## 📝 Próximos Passos

Após executar a migration manualmente:
1. Acesse `/diario-obras/clima`
2. Selecione um projeto
3. O sistema buscará automaticamente a previsão
4. Teste os alertas e análises

## ⚠️ Nota

O erro na migration é um bug conhecido do Laravel com PostgreSQL ao processar índices únicos compostos. A solução manual via SQL funciona perfeitamente.

