# 📦 Executar Migration de Controle de Estoque

## Comando para Executar a Migration

Quando o ambiente estiver configurado e rodando, execute:

```bash
php artisan migrate
```

## Ou Execute o SQL Manualmente

Se houver problemas com o comando migrate, execute o SQL diretamente no banco:

```bash
psql -h postgresql -U laravel_user -d diarioobras_pg -f database/migrations/2025_10_28_000000_add_estoque_to_material_obras_table.sql
```

## Arquivo SQL Separado

O arquivo SQL está disponível em:
- `database/migrations/2025_10_28_000000_add_estoque_to_material_obras_table.sql`

## O Que Esta Migration Faz

Adiciona campos à tabela `material_obras` para controle de estoque:

### Campos Adicionados:
- `estoque_atual` - Estoque atual do material
- `estoque_minimo` - Nível mínimo que dispara alertas
- `estoque_maximo` - Nível máximo recomendado
- `alertar_baixo_estoque` - Se deve disparar alertas
- `fornecedor_preferido` - Fornecedor preferido
- `custo_medio` - Custo médio do material
- `dias_para_reposicao` - Dias necessários para reposição
- `numero_lote` - Número do lote
- `data_validade` - Data de validade
- `prioridade` - Prioridade (baixa, media, alta)

### Índices Criados:
- `idx_material_obras_alertar_estoque` - Otimiza consultas de alertas

## Verificar se Aplicou

```sql
SELECT column_name, data_type
FROM information_schema.columns
WHERE table_name = 'material_obras'
AND column_name IN ('estoque_atual', 'estoque_minimo', 'alertar_baixo_estoque');
```

## Próximos Passos

Após executar a migration:

1. Testar o AlertaEstoqueService
2. Verificar métricas no Dashboard
3. Cadastrar materiais com controle de estoque

## Reverter Migration (se necessário)

```sql
ALTER TABLE material_obras DROP COLUMN IF EXISTS estoque_atual;
ALTER TABLE material_obras DROP COLUMN IF EXISTS estoque_minimo;
ALTER TABLE material_obras DROP COLUMN IF EXISTS estoque_maximo;
ALTER TABLE material_obras DROP COLUMN IF EXISTS alertar_baixo_estoque;
ALTER TABLE material_obras DROP COLUMN IF EXISTS fornecedor_preferido;
ALTER TABLE material_obras DROP COLUMN IF EXISTS custo_medio;
ALTER TABLE material_obras DROP COLUMN IF EXISTS dias_para_reposicao;
ALTER TABLE material_obras DROP COLUMN IF EXISTS numero_lote;
ALTER TABLE material_obras DROP COLUMN IF EXISTS data_validade;
ALTER TABLE material_obras DROP COLUMN IF EXISTS prioridade;
DROP INDEX IF EXISTS idx_material_obras_alertar_estoque;
```

